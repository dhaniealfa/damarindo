<?php

namespace App\Http\Controllers;

use App\Models\ProdukJadi;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

class ProdukJadiController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        \Illuminate\Support\Facades\Gate::authorize('view-stok-barang-jadi');
        $perPage = $request->input('per_page', 10);
        $search = $request->input('search');

        $query = ProdukJadi::withCount('resep')
            ->when($search, function($q) use ($search) {
                $q->where('nama_produk', 'like', "%{$search}%");
            })
            ->latest();

        $produk = $query->paginate($perPage)->withQueryString();

        $produk->getCollection()->transform(function ($item) {
            $konversi = ($item->konversi_kg && $item->konversi_kg > 0) ? (float)$item->konversi_kg : 1.0;

            // 1. Total Stok Masuk (Hasil Produksi yang Disetujui Gudang / Terverifikasi)
            $totalMasukKemasan = (float)\DB::table('produksis')
                ->where('produk_jadi_id', $item->id)
                ->whereIn('status', ['Disetujui Gudang', 'Terverifikasi', 'Disetujui'])
                ->sum('hasil_produksi');
            $totalMasukKg = $totalMasukKemasan * $konversi;

            // 2. Total Stok Keluar (Pengeluaran Barang Jadi Disetujui / Terkirim)
            $totalKeluarKemasan = (float)\DB::table('pengeluaran_barang_jadis')
                ->where('produk_jadi_id', $item->id)
                ->whereIn('status', ['Disetujui / Faktur Diterbitkan', 'Selesai / Barang Terkirim'])
                ->sum('qty_keluar');

            $totalKeluarKg = $totalKeluarKemasan * $konversi;

            // 3. RUMUS STOK AKHIR MURNI: Stok Akhir = Total Masuk - Total Keluar
            $stokAkhirKemasan = $totalMasukKemasan - $totalKeluarKemasan;
            $stokAkhirKg = $totalMasukKg - $totalKeluarKg;

            $item->stok_masuk_kg = $totalMasukKg;
            $item->stok_keluar_kemasan = $totalKeluarKemasan;
            $item->stok_keluar_kg = $totalKeluarKg;
            $item->stok_akhir_kemasan = $stokAkhirKemasan;
            $item->stok_akhir_kg = $stokAkhirKg;
            $item->stok = $stokAkhirKemasan;

            $formattedMasukKemasan = ProdukJadi::formatCleanNumber($totalMasukKemasan);
            $formattedMasukKg = ProdukJadi::formatCleanNumber($totalMasukKg);
            $formattedKeluarKemasan = ProdukJadi::formatCleanNumber($totalKeluarKemasan);
            $formattedKeluarKg = ProdukJadi::formatCleanNumber($totalKeluarKg);
            $formattedAkhirKemasan = ProdukJadi::formatCleanNumber($stokAkhirKemasan);
            $formattedAkhirKg = ProdukJadi::formatCleanNumber($stokAkhirKg);
            $formattedKonversi = ProdukJadi::formatCleanNumber($konversi);

            $item->formatted_stok_masuk = "{$formattedMasukKemasan} {$item->satuan} ({$formattedMasukKg} Kg)";
            $item->formatted_stok_masuk_kg = $formattedMasukKg;
            $item->formatted_konversi_kg = $formattedKonversi;
            $item->formatted_stok_keluar = "{$formattedKeluarKemasan} {$item->satuan} ({$formattedKeluarKg} Kg)";
            $item->formatted_stok_akhir = "{$formattedAkhirKemasan} {$item->satuan} ({$formattedAkhirKg} Kg)";

            return $item;
        });

        return view('produk_jadi.stok', compact('produk'));
    }

    /**
     * Cetak Rekap Stok Produk Jadi ke PDF
     */
    public function cetakData(Request $request)
    {
        \Illuminate\Support\Facades\Gate::authorize('view-stok-barang-jadi');
        $search = $request->input('search');

        $query = ProdukJadi::withCount('resep')
            ->when($search, function($q) use ($search) {
                $q->where('nama_produk', 'like', "%{$search}%");
            })
            ->latest();

        $produk = $query->get()->map(function ($item) {
            $konversi = ($item->konversi_kg && $item->konversi_kg > 0) ? (float)$item->konversi_kg : 1.0;

            $totalMasukKemasan = (float)\DB::table('produksis')
                ->where('produk_jadi_id', $item->id)
                ->whereIn('status', ['Disetujui Gudang', 'Terverifikasi', 'Disetujui'])
                ->sum('hasil_produksi');
            $totalMasukKg = $totalMasukKemasan * $konversi;

            $totalKeluarKemasan = (float)\DB::table('pengeluaran_barang_jadis')
                ->where('produk_jadi_id', $item->id)
                ->whereIn('status', ['Disetujui / Faktur Diterbitkan', 'Selesai / Barang Terkirim'])
                ->sum('qty_keluar');
            $totalKeluarKg = $totalKeluarKemasan * $konversi;

            $stokAkhirKemasan = $totalMasukKemasan - $totalKeluarKemasan;
            $stokAkhirKg = $totalMasukKg - $totalKeluarKg;

            $item->stok_masuk_kemasan = $totalMasukKemasan;
            $item->stok_masuk_kg = $totalMasukKg;
            $item->stok_keluar_kemasan = $totalKeluarKemasan;
            $item->stok_keluar_kg = $totalKeluarKg;
            $item->stok_akhir_kemasan = $stokAkhirKemasan;
            $item->stok_akhir_kg = $stokAkhirKg;

            return $item;
        });

        \Carbon\Carbon::setLocale('id');
        $filterInfo = [];
        if ($request->filled('search')) {
            $filterInfo[] = 'Kata Kunci: "' . $request->search . '"';
        }

        $pdf = Pdf::loadView('produk_jadi.cetak_table_pdf', [
            'produk' => $produk,
            'filterInfo' => $filterInfo,
            'tanggalCetak' => now()->translatedFormat('d F Y H:i') . ' WIB',
            'petugas' => auth()->user()->name ?? 'Petugas Gudang'
        ])->setPaper('a4', 'landscape');

        return $pdf->stream('Rekap-Stok-Barang-Jadi-' . date('YmdHis') . '.pdf');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        \Illuminate\Support\Facades\Gate::authorize('manage-master-produk');
        $request->validate([
            'nama_produk' => 'required|string|max:255',
            'satuan'      => 'required|string',
            'harga_satuan' => 'nullable|numeric|min:0',
            'konversi_kg' => 'required|numeric|min:0.01',
        ]);

        $data = $request->only(['nama_produk', 'satuan', 'harga_satuan', 'konversi_kg']);
        $data['stok'] = 0; // Stok awal otomatis 0, stok bertambah dari modul Produksi

        ProdukJadi::create($data);

        return redirect()->route('produk-jadi.index')
            ->with('success', 'Master Produk Jadi berhasil ditambah');
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, ProdukJadi $produkJadi)
    {
        \Illuminate\Support\Facades\Gate::authorize('manage-master-produk');
        $request->validate([
            'nama_produk' => 'required|string|max:255',
            'satuan'      => 'required|string',
            'harga_satuan' => 'nullable|numeric|min:0',
            'konversi_kg' => 'required|numeric|min:0.01',
        ]);

        $produkJadi->update($request->only(['nama_produk', 'satuan', 'harga_satuan', 'konversi_kg']));

        return redirect()->route('produk-jadi.index')
            ->with('success', 'Master Produk Jadi berhasil diperbarui');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(ProdukJadi $produkJadi)
    {
        \Illuminate\Support\Facades\Gate::authorize('manage-master-produk');
        // Proses Hapus Data
        $produkJadi->delete();

        return redirect()->route('produk-jadi.index')
            ->with('success', 'Master Produk Jadi berhasil dihapus');
    }

    /**
     * API untuk fetch resep barang jadi
     */
    public function getResepApi($id)
    {
        \Illuminate\Support\Facades\Gate::authorize('view-stok-barang-jadi');
        $produk = ProdukJadi::with('resep')->findOrFail($id);
        
        $resep = $produk->resep->map(function($bahan) {
            return [
                'bahan_id' => $bahan->id,
                'nama_bahan' => $bahan->nama_bahan,
                'satuan_bahan' => $bahan->satuan_bahan,
                'qty_standar' => $bahan->pivot->qty_standar,
                'sisa_stok_live' => $this->getSisaStokLive($bahan->id)
            ];
        });
        
        return response()->json($resep);
    }

    private function getSisaStokLive($bahanId)
    {
        $startOfMonth = now()->startOfMonth()->toDateString();
        $endOfMonth = now()->endOfMonth()->toDateString();
        
        $totalMasuk = \DB::table('pengadaans_details')
            ->join('barang_masuks', 'pengadaans_details.pengadaan_id', '=', 'barang_masuks.id_pengadaan')
            ->where('pengadaans_details.bahan_id', $bahanId)
            ->where('pengadaans_details.is_approved', 1)
            ->whereBetween('barang_masuks.tanggal_terima', [$startOfMonth, $endOfMonth])
            ->sum(\DB::raw('COALESCE(pengadaans_details.qty_konfirmasi, pengadaans_details.qty_permintaan, 0)'));

        $bulanLalu = \Carbon\Carbon::now()->subMonth()->format('Y-m');
        $stokAwal = \App\Models\StokHistoryBulanan::where('bahan_id', $bahanId)
                    ->where('bulan_tahun', $bulanLalu)
                    ->value('stok_akhir_fisik') ?? 0;

        $totalProduksiDisetujui = \DB::table('produksi_details')
            ->join('produksis', 'produksi_details.produksi_id', '=', 'produksis.id_produksi')
            ->where('produksi_details.bahan_id', $bahanId)
            ->whereIn('produksis.status', ['Disetujui Gudang', 'Terverifikasi', 'Disetujui'])
            ->whereBetween('produksis.tanggal_produksi', [$startOfMonth, $endOfMonth])
            ->sum('produksi_details.qty_dipakai');

        return ($stokAwal + $totalMasuk) - $totalProduksiDisetujui;
    }

    /**
     * Resep CRUD API methods
     */
    public function getResep($id)
    {
        \Illuminate\Support\Facades\Gate::authorize('view-stok-barang-jadi');
        $produk = ProdukJadi::findOrFail($id);
        $resep = $produk->resep()->select('bahans.id', 'bahans.nama_bahan', 'bahans.satuan_bahan', 'resep_produk.qty_standar')->get();
        $allBahans = \App\Models\bahans::where('status_bahan', 1)->select('id', 'nama_bahan', 'satuan_bahan')->get();
        return response()->json([
            'produk' => $produk,
            'resep' => $resep,
            'all_bahans' => $allBahans
        ]);
    }

    public function storeResep(Request $request, $id)
    {
        \Illuminate\Support\Facades\Gate::authorize('manage-resep-produk');
        $request->validate([
            'bahan_baku_id' => 'required|exists:bahans,id',
            'qty_standar' => 'required|numeric|min:0.01'
        ]);
        
        $produk = ProdukJadi::findOrFail($id);
        
        if ($produk->resep()->where('bahan_baku_id', $request->bahan_baku_id)->exists()) {
            $produk->resep()->updateExistingPivot($request->bahan_baku_id, [
                'qty_standar' => $request->qty_standar
            ]);
        } else {
            $produk->resep()->attach($request->bahan_baku_id, [
                'qty_standar' => $request->qty_standar
            ]);
        }
        
        return response()->json(['success' => true, 'message' => 'Bahan berhasil ditambahkan ke komposisi!']);
    }

    public function updateResep(Request $request, $id, $bahanId)
    {
        \Illuminate\Support\Facades\Gate::authorize('manage-resep-produk');
        $request->validate([
            'qty_standar' => 'required|numeric|min:0.01'
        ]);
        
        $produk = ProdukJadi::findOrFail($id);
        $produk->resep()->updateExistingPivot($bahanId, [
            'qty_standar' => $request->qty_standar
        ]);
        
        return response()->json(['success' => true, 'message' => 'Quantity komposisi berhasil diperbarui!']);
    }

    public function destroyResep($id, $bahanId)
    {
        \Illuminate\Support\Facades\Gate::authorize('manage-resep-produk');
        $produk = ProdukJadi::findOrFail($id);
        $produk->resep()->detach($bahanId);
        
        return response()->json(['success' => true, 'message' => 'Bahan berhasil dihapus dari komposisi!']);
    }
}