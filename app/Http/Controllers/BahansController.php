<?php

namespace App\Http\Controllers;

use App\Models\bahans;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

class BahansController extends Controller
{
    /**
     * 1. Menampilkan Semua Data Bahan (Mendukung Search & Dynamic Pagination)
     */
    public function index(Request $request)
    {
        \Illuminate\Support\Facades\Gate::authorize('view-bahan');
        $perPage = $request->input('per_page', 10);

        $bahans = $this->getFilteredBahansQuery($request)
            ->paginate($perPage)
            ->withQueryString();

        return view('bahans.index', compact('bahans'));
    }

    /**
     * Cetak Rekap Master Data Bahan Baku ke PDF
     */
    public function cetakData(Request $request)
    {
        \Illuminate\Support\Facades\Gate::authorize('view-bahan');

        $bahans = $this->getFilteredBahansQuery($request)->get();

        \Carbon\Carbon::setLocale('id');
        $filterInfo = [];
        if ($request->filled('status_bahan')) {
            $filterInfo[] = 'Status: ' . ($request->status_bahan == '1' ? 'Aktif' : 'Non-Aktif');
        }
        if ($request->filled('search')) {
            $filterInfo[] = 'Kata Kunci: "' . $request->search . '"';
        }

        $pdf = Pdf::loadView('bahans.cetak_table_pdf', [
            'bahans' => $bahans,
            'filterInfo' => $filterInfo,
            'tanggalCetak' => now()->translatedFormat('d F Y H:i') . ' WIB',
            'petugas' => auth()->user()->name ?? 'Petugas Gudang'
        ])->setPaper('a4', 'portrait');

        return $pdf->stream('Rekap-Master-Bahan-Baku-' . date('YmdHis') . '.pdf');
    }

    /**
     * Query Helper Bahan dengan Filter
     */
    private function getFilteredBahansQuery(Request $request)
    {
        $search = $request->input('search');
        $statusBahan = $request->input('status_bahan');

        return bahans::query()
            ->when($search, function ($query, $search) {
                return $query->where(function($q) use ($search) {
                    $q->where('kode_bahan', 'like', "%{$search}%")
                      ->orWhere('nama_bahan', 'like', "%{$search}%")
                      ->orWhere('satuan_bahan', 'like', "%{$search}%");
                });
            })
            ->when($statusBahan !== null && $statusBahan !== '', function ($query) use ($statusBahan) {
                return $query->where('status_bahan', $statusBahan);
            })
            ->latest();
    }

    public function create()
    {
        \Illuminate\Support\Facades\Gate::authorize('manage-bahan');
    }

    /**
     * 2. Menyimpan Data Bahan Baru (Proses Tambah)
     */
    public function store(Request $request)
    {
        \Illuminate\Support\Facades\Gate::authorize('manage-bahan');
        $request->validate([
            'nama_bahan'    => 'required|string|max:50',
            'satuan_bahan'  => 'required|string|max:50',
            'stokmin_bahan' => 'required|numeric|min:0', // Validasi diubah ke numeric agar sesuai fungsi angka
            'status_bahan'  => 'required|in:0,1',
        ], [
            'required' => 'Kolom :attribute wajib diisi, tidak boleh kosong!'
        ]);

        // 1. Generate Kode Bahan Otomatis (Format: BHN-001)
        $kodeOtomatis = bahans::generateKodeBahan();

        bahans::create([
            'kode_bahan'    => $kodeOtomatis,
            'nama_bahan'    => $request->nama_bahan,
            'satuan_bahan'  => $request->satuan_bahan,
            'stokmin_bahan' => $request->stokmin_bahan,
            'status_bahan'  => $request->status_bahan, 
        ]);

        return redirect()->route('bahans.index')->with('success', 'Bahan baru berhasil ditambahkan dengan kode: ' . $kodeOtomatis);
    }

    public function show(bahans $bahan)
    {
        //
    }

    public function edit(bahans $bahan)
    {
        \Illuminate\Support\Facades\Gate::authorize('manage-bahan');
    }

    /**
     * 3. Memperbarui Data Bahan (Proses Edit)
     */
    public function update(Request $request, bahans $bahan)
    {
        \Illuminate\Support\Facades\Gate::authorize('manage-bahan');
        $request->validate([
            'nama_bahan'    => 'required|string|max:50',
            'satuan_bahan'  => 'required|string|max:50',
            'stokmin_bahan' => 'required|numeric|min:0', // Disinkronkan dengan store
            'status_bahan'  => 'required|in:0,1',
        ], [
            'required' => 'Kolom :attribute wajib diisi!'
        ]);

        // Nilai kode_bahan tidak diubah saat proses update
        $bahan->update([
            'nama_bahan'    => $request->nama_bahan,
            'satuan_bahan'  => $request->satuan_bahan,
            'stokmin_bahan' => $request->stokmin_bahan,
            'status_bahan'  => $request->status_bahan,
        ]);

        return redirect()->route('bahans.index')->with('success', 'Data bahan berhasil diperbarui!');
    }

    /**
     * 4. Menghapus Data Bahan dari Database
     */
    public function destroy(bahans $bahan)
    {
        \Illuminate\Support\Facades\Gate::authorize('manage-bahan');
        $bahan->delete();
        return redirect()->route('bahans.index')->with('success', 'Bahan berhasil dihapus dari sistem!');
    }
}