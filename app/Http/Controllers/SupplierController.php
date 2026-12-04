<?php

namespace App\Http\Controllers;

use App\Models\Supplier;
use App\Models\SupplierBahan;
use App\Models\bahans;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SupplierController extends Controller
{
    public function index(Request $request)
    {
        \Illuminate\Support\Facades\Gate::authorize('view-supplier');
        $keyword = $request->input('search');
        $perPage = $request->input('per_page', 10);

        $suppliers = $this->getFilteredSuppliersQuery($request)
            ->paginate($perPage)
            ->withQueryString();

        $listBahan = bahans::where('status_bahan', 1)->get(); 

        return view('suppliers.index', compact('suppliers', 'listBahan'));
    }

    /**
     * Cetak Rekap Master Data Supplier ke PDF
     */
    public function cetakData(Request $request)
    {
        \Illuminate\Support\Facades\Gate::authorize('view-supplier');

        $suppliers = $this->getFilteredSuppliersQuery($request)->get();

        \Carbon\Carbon::setLocale('id');
        $filterInfo = [];
        if ($request->filled('search')) {
            $filterInfo[] = 'Kata Kunci: "' . $request->search . '"';
        }

        $pdf = Pdf::loadView('suppliers.cetak_table_pdf', [
            'suppliers' => $suppliers,
            'filterInfo' => $filterInfo,
            'tanggalCetak' => now()->translatedFormat('d F Y H:i') . ' WIB',
            'petugas' => auth()->user()->name ?? 'Petugas Pengadaan / Logistik'
        ])->setPaper('a4', 'landscape');

        return $pdf->stream('Rekap-Master-Supplier-' . date('YmdHis') . '.pdf');
    }

    /**
     * Query Helper Supplier
     */
    private function getFilteredSuppliersQuery(Request $request)
    {
        $keyword = $request->input('search');

        return Supplier::with('detailBahan.bahan')
            ->when($keyword, function ($query) use ($keyword) {
                $query->where('nama_supplier', 'LIKE', "%{$keyword}%")
                    ->orWhere('kode_supplier', 'LIKE', "%{$keyword}%")
                    ->orWhere('no_hp', 'LIKE', "%{$keyword}%")
                    ->orWhere('email_supplier', 'LIKE', "%{$keyword}%")
                    ->orWhere('alamat', 'LIKE', "%{$keyword}%")
                    ->orWhere('keterangan', 'LIKE', "%{$keyword}%");
            })
            ->latest();
    }

    public function store(Request $request)
    {
        \Illuminate\Support\Facades\Gate::authorize('manage-supplier');
        $request->validate([
            'nama_supplier'  => 'required',
            'no_hp'          => 'required',
            'email_supplier' => 'nullable|email', // <-- Tambah validasi email (nullable agar opsional)
            'alamat'         => 'required',
            'bahan_id'       => 'required|array|min:1',
            'harga_supplier' => 'required|array|min:1',
        ]);

        DB::beginTransaction();
        try {
            // 1. Generate Kode Supplier Otomatis (Format: SUP-001)
            $kodeOtomatis = Supplier::generateKodeSupplier();

            // 2. Simpan Master Supplier
            $supplier = Supplier::create([
                'kode_supplier'  => $kodeOtomatis,
                'nama_supplier'  => $request->nama_supplier,
                'no_hp'          => $request->no_hp,
                'email_supplier' => $request->email_supplier, // <-- Simpan ke database
                'alamat'         => $request->alamat,
                'keterangan'     => $request->keterangan,
            ]);

            // 3. Looping array inputan dinamis Bahan & Harga
            foreach ($request->bahan_id as $index => $bahanId) {
                SupplierBahan::create([
                    'supplier_id'    => $supplier->id_supplier,
                    'bahan_id'       => $bahanId,
                    'harga_supplier' => $request->harga_supplier[$index],
                ]);
            }

            DB::commit();
            return redirect()->back()->with('success', 'Supplier dan detail bahan berhasil disimpan dengan kode: ' . $kodeOtomatis);

        } catch (\Exception $e) {
            DB::rollback();
            return redirect()->back()->with('error', 'Terjadi kesalahan sistem: ' . $e->getMessage());
        }
    }

    public function update(Request $request, $id)
    {
        \Illuminate\Support\Facades\Gate::authorize('manage-supplier');
        $request->validate([
            'nama_supplier'  => 'required',
            'no_hp'          => 'required',
            'email_supplier' => 'nullable|email', 
            'alamat'         => 'required',
            'bahan_id'       => 'required|array|min:1',
            'harga_supplier' => 'required|array|min:1',
        ]);

        DB::beginTransaction();
        try {
            // 1. Update Master Supplier (Kode Supplier tidak diubah)
            $supplier = Supplier::findOrFail($id);
            $supplier->update([
                'nama_supplier'  => $request->nama_supplier,
                'no_hp'          => $request->no_hp,
                'email_supplier' => $request->email_supplier, 
                'alamat'         => $request->alamat,
                'keterangan'     => $request->keterangan,
            ]);

            // 2. Hapus detail lama, lalu masukkan yang baru (Sync manual)
            SupplierBahan::where('supplier_id', $id)->delete();

            foreach ($request->bahan_id as $index => $bahanId) {
                SupplierBahan::create([
                    'supplier_id'    => $id,
                    'bahan_id'       => $bahanId,
                    'harga_supplier' => $request->harga_supplier[$index],
                ]);
            }

            DB::commit();
            return redirect()->back()->with('success', 'Supplier dan detail bahan berhasil diperbarui!');

        } catch (\Exception $e) {
            DB::rollback();
            return redirect()->back()->with('error', 'Gagal memperbarui data: ' . $e->getMessage());
        }
    }

    public function destroy($id)
    {
        \Illuminate\Support\Facades\Gate::authorize('manage-supplier');
        DB::beginTransaction();
        try {
            // Hapus relasi detail bahan terlebih dahulu karena ada foreign keyConstraint
            SupplierBahan::where('supplier_id', $id)->delete();
            
            // Hapus data master supplier
            $supplier = Supplier::findOrFail($id);
            $supplier->delete();

            DB::commit();
            return redirect()->back()->with('success', 'Supplier berhasil dihapus!');

        } catch (\Exception $e) {
            DB::rollback();
            return redirect()->back()->with('error', 'Gagal menghapus data: ' . $e->getMessage());
        }
    }
}