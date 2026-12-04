<?php

namespace App\Http\Controllers;

use App\Models\PengeluaranBarangJadi;
use App\Models\ProdukJadi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;
use Barryvdh\DomPDF\Facade\Pdf;

class PengeluaranBarangJadiController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        Gate::authorize('view-pengeluaran');
        $perPage = $request->input('per_page', 10);

        $pengeluaran = $this->getFilteredPengeluaranQuery($request)
            ->paginate($perPage)
            ->withQueryString();

        $listProdukJadi = ProdukJadi::orderBy('nama_produk', 'asc')->get();

        $produkMaster = ProdukJadi::all()->transform(function ($item) {
            $stokAkhirKemasan = $item->getStokRealtime();
            $item->stok = $stokAkhirKemasan;

            // Sinkronkan saldo kolom stok di DB jika terjadi selisih
            if ($item->getOriginal('stok') != $stokAkhirKemasan) {
                DB::table('produk_jadis')->where('id', $item->id)->update(['stok' => $stokAkhirKemasan]);
            }

            return $item;
        });

        return view('pengeluaran_barang_jadi.index', compact('pengeluaran', 'produkMaster', 'listProdukJadi'));
    }

    /**
     * Store Pesanan Client
     */
    public function store(Request $request)
    {
        Gate::authorize('create-pengeluaran');

        $request->validate([
            'tanggal_keluar'    => 'required|date',
            'nama_client'       => 'required|string|max:255',
            'produk_jadi_id'    => 'required|exists:produk_jadis,id',
            'qty_keluar'        => 'required|numeric|min:0.01',
            'metode_pengiriman' => 'nullable|string',
        ]);

        $produk = ProdukJadi::findOrFail($request->produk_jadi_id);
        $stokTersedia = $produk->getStokRealtime();

        if ($request->qty_keluar > $stokTersedia) {
            $stokTersediaFormatted = ProdukJadi::formatCleanNumber($stokTersedia);
            $qtyKeluarFormatted    = ProdukJadi::formatCleanNumber($request->qty_keluar);
            return redirect()->back()->with('error', "Stok barang jadi [{$produk->nama_produk}] tidak mencukupi! Stok tersedia: {$stokTersediaFormatted} {$produk->satuan}, Permintaan: {$qtyKeluarFormatted} {$produk->satuan}");
        }

        $hargaSatuan = (float) $produk->harga_satuan;
        $totalHarga  = (float) $request->qty_keluar * $hargaSatuan;
        $noFaktur    = PengeluaranBarangJadi::generateNoFaktur($request->tanggal_keluar);

        PengeluaranBarangJadi::create([
            'no_faktur_penjualan' => $noFaktur,
            'tanggal_keluar'      => $request->tanggal_keluar,
            'nama_client'         => $request->nama_client,
            'produk_jadi_id'      => $request->produk_jadi_id,
            'qty_keluar'          => $request->qty_keluar,
            'satuan'              => $produk->satuan ?? 'Drum',
            'harga_satuan'        => $hargaSatuan,
            'total_harga'         => $totalHarga,
            'metode_pengiriman'   => $request->metode_pengiriman ?? 'Pengiriman Internal (Tim Logistik Damarindo)',
            'status'              => 'Menunggu Pengecekan Stok',
            'petugas'             => auth()->user()->name ?? 'Petugas Gudang',
        ]);

        return redirect()->back()->with('success', 'Pesanan pengeluaran berhasil disimpan dengan No. Faktur: ' . $noFaktur);
    }

    /**
     * Konfirmasi & Buat Faktur
     */
    public function konfirmasiFaktur($id)
    {
        Gate::authorize('manage-faktur-pengeluaran');
        $pengeluaran = PengeluaranBarangJadi::with('produkJadi')->findOrFail($id);

        if ($pengeluaran->status !== 'Menunggu Pengecekan Stok') {
            return redirect()->back()->with('error', 'Status transaksi ini sudah diproses!');
        }

        $produk = ProdukJadi::findOrFail($pengeluaran->produk_jadi_id);

        // 1. Total Stok Masuk (Produksi Valid: Disetujui Gudang / Terverifikasi)
        $totalMasukKemasan = (float) DB::table('produksis')
            ->where('produk_jadi_id', $produk->id)
            ->whereIn('status', ['Disetujui Gudang', 'Terverifikasi', 'Disetujui'])
            ->sum('hasil_produksi');

        // 2. Total Stok Keluar (Hanya transaksi yang sudah Faktur / Terkirim DILUAR pesanan ID ini)
        $totalKeluarKemasan = (float) DB::table('pengeluaran_barang_jadis')
            ->where('produk_jadi_id', $produk->id)
            ->where('id', '!=', $pengeluaran->id)
            ->whereIn('status', ['Disetujui / Faktur Diterbitkan', 'Selesai / Barang Terkirim'])
            ->sum('qty_keluar');

        $stokTersedia = max(0, $totalMasukKemasan - $totalKeluarKemasan);

        if ($pengeluaran->qty_keluar > $stokTersedia) {
            $stokTersediaFormatted = ProdukJadi::formatCleanNumber($stokTersedia);
            $qtyKeluarFormatted    = ProdukJadi::formatCleanNumber($pengeluaran->qty_keluar);
            return redirect()->back()->with('error', "Stok barang jadi [{$produk->nama_produk}] tidak mencukupi! Stok tersedia: {$stokTersediaFormatted} {$produk->satuan}, Permintaan: {$qtyKeluarFormatted} {$produk->satuan}");
        }

        DB::beginTransaction();
        try {
            $stokAkhir = max(0, $stokTersedia - $pengeluaran->qty_keluar);
            $produk->update(['stok' => $stokAkhir]);

            $namaFilePdf  = 'faktur_' . $pengeluaran->id . '_' . time() . '.pdf';
            $relativePath = 'faktur/' . $namaFilePdf;

            if (!Storage::disk('public')->exists('faktur')) {
                Storage::disk('public')->makeDirectory('faktur');
            }

            $pdf = Pdf::loadView('pengeluaran_barang_jadi.faktur_pdf', [
                'pengeluaran' => $pengeluaran,
                'produk'      => $produk,
            ]);

            Storage::disk('public')->put($relativePath, $pdf->output());

            $pengeluaran->update([
                'status'          => 'Disetujui / Faktur Diterbitkan',
                'file_faktur_pdf' => $relativePath,
                'petugas'         => auth()->user()->name ?? 'Petugas Gudang'
            ]);

            DB::commit();
            return redirect()->back()->with('success', 'Faktur Penjualan berhasil diterbitkan dan stok barang jadi telah dipotong!');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'Gagal memproses konfirmasi faktur: ' . $e->getMessage());
        }
    }

    /**
     * Konfirmasi Pengiriman
     */
    public function konfirmasiPengiriman($id)
    {
        Gate::authorize('manage-faktur-pengeluaran');
        $pengeluaran = PengeluaranBarangJadi::findOrFail($id);

        if ($pengeluaran->status !== 'Disetujui / Faktur Diterbitkan') {
            return redirect()->back()->with('error', 'Hanya pengeluaran dengan Faktur Diterbitkan yang dapat dikonfirmasi pengiriman!');
        }

        $pengeluaran->update([
            'status' => 'Selesai / Barang Terkirim'
        ]);

        return redirect()->back()->with('success', 'Pengiriman barang berhasil dikonfirmasi sebagai Selesai / Terkirim!');
    }

    /**
     * Reject / Batalkan Pesanan
     */
    public function reject($id)
    {
        Gate::authorize('manage-faktur-pengeluaran');
        $pengeluaran = PengeluaranBarangJadi::findOrFail($id);

        if ($pengeluaran->status === 'Ditolak') {
            return redirect()->back()->with('error', 'Status pesanan ini sudah Ditolak!');
        }

        DB::beginTransaction();
        try {
            if (in_array($pengeluaran->status, ['Disetujui / Faktur Diterbitkan', 'Selesai / Barang Terkirim'])) {
                $produk = ProdukJadi::find($pengeluaran->produk_jadi_id);
                if ($produk) {
                    $produk->increment('stok', $pengeluaran->qty_keluar);
                }
            }

            $pengeluaran->update([
                'status' => 'Ditolak'
            ]);

            DB::commit();
            return redirect()->back()->with('success', 'Pesanan pengeluaran barang jadi berhasil ditolak!');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'Gagal memproses penolakan pesanan: ' . $e->getMessage());
        }
    }

    /**
     * Download / Cetak PDF Faktur
     */
    public function downloadFaktur($id)
    {
        Gate::authorize('view-pengeluaran');
        $pengeluaran = PengeluaranBarangJadi::with('produkJadi')->findOrFail($id);

        $pdf = Pdf::loadView('pengeluaran_barang_jadi.faktur_pdf', [
            'pengeluaran' => $pengeluaran,
            'produk'      => $pengeluaran->produkJadi
        ]);
        return $pdf->stream("Faktur_{$pengeluaran->no_faktur_penjualan}.pdf");
    }

    /**
     * Update specified resource
     */
    public function update(Request $request, $id)
    {
        Gate::authorize('edit-pengeluaran');
        $pengeluaran = PengeluaranBarangJadi::findOrFail($id);

        if ($pengeluaran->status !== 'Menunggu Pengecekan Stok') {
            return redirect()->back()->with('error', 'Pengeluaran yang sudah diproses faktur/dikirim tidak dapat diubah!');
        }

        $request->validate([
            'tanggal_keluar'    => 'required|date',
            'nama_client'       => 'required|string|max:255',
            'produk_jadi_id'    => 'required|exists:produk_jadis,id',
            'qty_keluar'        => 'required|numeric|min:0.01',
            'metode_pengiriman' => 'nullable|string|max:255',
        ]);

        $produk = ProdukJadi::findOrFail($request->produk_jadi_id);
        $stokTersedia = $produk->getStokRealtime();

        if ($request->qty_keluar > $stokTersedia) {
            $stokTersediaFormatted = ProdukJadi::formatCleanNumber($stokTersedia);
            $qtyKeluarFormatted    = ProdukJadi::formatCleanNumber($request->qty_keluar);
            return redirect()->back()->with('error', "Stok barang jadi [{$produk->nama_produk}] tidak mencukupi! Stok tersedia: {$stokTersediaFormatted} {$produk->satuan}, Permintaan: {$qtyKeluarFormatted} {$produk->satuan}");
        }

        $hargaSatuan = (float) $produk->harga_satuan;
        $totalHarga  = (float) $request->qty_keluar * $hargaSatuan;

        $pengeluaran->update([
            'tanggal_keluar'    => $request->tanggal_keluar,
            'nama_client'       => $request->nama_client,
            'produk_jadi_id'    => $request->produk_jadi_id,
            'qty_keluar'        => $request->qty_keluar,
            'satuan'            => $produk->satuan ?? 'Drum',
            'harga_satuan'      => $hargaSatuan,
            'total_harga'       => $totalHarga,
            'metode_pengiriman' => $request->metode_pengiriman ?: 'Pengiriman Internal (Tim Logistik Damarindo)',
        ]);

        return redirect()->route('pengeluaran-barang-jadi.index')
            ->with('success', 'Data pesanan pengeluaran berhasil diperbarui');
    }

    /**
     * Remove specified resource
     */
    public function destroy($id)
    {
        Gate::authorize('edit-pengeluaran');
        $pengeluaran = PengeluaranBarangJadi::findOrFail($id);

        DB::transaction(function () use ($pengeluaran) {
            if (in_array($pengeluaran->status, ['Disetujui / Faktur Diterbitkan', 'Selesai / Barang Terkirim'])) {
                $produk = ProdukJadi::find($pengeluaran->produk_jadi_id);
                if ($produk) {
                    $produk->increment('stok', $pengeluaran->qty_keluar);
                }
            }

            if ($pengeluaran->file_faktur_pdf) {
                $relativePath = str_replace('storage/', 'public/', $pengeluaran->file_faktur_pdf);
                if (Storage::exists($relativePath)) {
                    Storage::delete($relativePath);
                }
            }

            $pengeluaran->delete();
        });

        return redirect()->route('pengeluaran-barang-jadi.index')
            ->with('success', 'Data pengeluaran berhasil dihapus');
    }

    /**
     * Cetak Rekap Data Pengeluaran Barang Jadi Berdasarkan Filter Aktif
     */
    public function cetakData(Request $request)
    {
        Gate::authorize('view-pengeluaran');

        $pengeluarans = $this->getFilteredPengeluaranQuery($request)->get();

        \Carbon\Carbon::setLocale('id');
        $filterInfo = [];
        if ($request->filled('date_filter')) {
            $labels = [
                'today' => '1 Hari Terakhir (Hari Ini)',
                '7days' => '7 Hari Terakhir',
                '14days' => '14 Hari Terakhir',
                '30days' => '30 Hari Terakhir'
            ];
            $filterInfo[] = 'Tanggal Keluar: ' . ($labels[$request->date_filter] ?? $request->date_filter);
        }
        if ($request->filled('produk_jadi_id')) {
            $p = ProdukJadi::find($request->produk_jadi_id);
            if ($p) $filterInfo[] = 'Produk: ' . $p->nama_produk;
        }
        if ($request->filled('status')) {
            $filterInfo[] = 'Status: ' . $request->status;
        }
        if ($request->filled('search')) {
            $filterInfo[] = 'Kata Kunci: "' . $request->search . '"';
        }

        $pdf = Pdf::loadView('pengeluaran_barang_jadi.cetak_table_pdf', [
            'pengeluarans' => $pengeluarans,
            'filterInfo' => $filterInfo,
            'tanggalCetak' => now()->translatedFormat('d F Y H:i') . ' WIB',
            'petugas' => auth()->user()->name ?? 'Petugas Logistik / Gudang'
        ])->setPaper('a4', 'landscape');

        return $pdf->stream('Rekap-Pengeluaran-Barang-Jadi-' . date('YmdHis') . '.pdf');
    }

    /**
     * Query Helper Pengeluaran dengan Filter Aktif
     */
    private function getFilteredPengeluaranQuery(Request $request)
    {
        $search = $request->input('search');
        $dateFilter = $request->input('date_filter');
        $produkJadiId = $request->input('produk_jadi_id');
        $status = $request->input('status');

        return PengeluaranBarangJadi::with('produkJadi')
            ->when($search, function ($query, $search) {
                return $query->where(function($q) use ($search) {
                    $q->where('no_faktur_penjualan', 'like', "%{$search}%")
                      ->orWhere('nama_client', 'like', "%{$search}%")
                      ->orWhereHas('produkJadi', function($pq) use ($search) {
                          $pq->where('nama_produk', 'like', "%{$search}%");
                      });
                });
            })
            ->when($dateFilter, function ($query, $dateFilter) {
                if ($dateFilter === 'today') {
                    return $query->whereDate('tanggal_keluar', \Carbon\Carbon::today());
                } elseif ($dateFilter === '7days') {
                    return $query->where('tanggal_keluar', '>=', \Carbon\Carbon::now()->subDays(7)->toDateString());
                } elseif ($dateFilter === '14days') {
                    return $query->where('tanggal_keluar', '>=', \Carbon\Carbon::now()->subDays(14)->toDateString());
                } elseif ($dateFilter === '30days') {
                    return $query->where('tanggal_keluar', '>=', \Carbon\Carbon::now()->subDays(30)->toDateString());
                }
            })
            ->when($produkJadiId, function ($query, $produkJadiId) {
                return $query->where('produk_jadi_id', $produkJadiId);
            })
            ->when($status, function ($query, $status) {
                return $query->where('status', $status);
            })
            ->latest('tanggal_keluar');
    }
}