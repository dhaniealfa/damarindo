<?php

namespace App\Http\Controllers;

use App\Models\Produksi;
use App\Models\ProduksiDetail;
use App\Models\bahans;
use App\Models\ProdukJadi;
use App\Models\StokHistoryBulanan;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Carbon\Carbon;

class ProduksiController extends Controller
{
    public function index(Request $request)
    {
        Gate::authorize('view-produksi');
        $perPage = $request->input('per_page', 10);

        $produksis = $this->getFilteredProduksiQuery($request)
            ->paginate($perPage)
            ->withQueryString();

        $listProdukJadi = ProdukJadi::orderBy('nama_produk', 'asc')->get();

        // Ambil rentang tanggal dan format bulan berjalan
        $startOfMonth = now()->startOfMonth()->toDateString();
        $endOfMonth = now()->endOfMonth()->toDateString();
        $bulanTahunSekarang = now()->format('Y-m');

        $bahans = bahans::all();

        // Hitung sisa stok live bahan baku (hanya menghitung produksi yang disetujui gudang / terverifikasi)
        $bahans->transform(function ($bahan) use ($startOfMonth, $endOfMonth, $bulanTahunSekarang) {
            $totalMasuk = DB::table('pengadaans_details')
                ->join('barang_masuks', 'pengadaans_details.pengadaan_id', '=', 'barang_masuks.id_pengadaan')
                ->where('pengadaans_details.bahan_id', $bahan->id)
                ->where('pengadaans_details.is_approved', 1)
                ->whereBetween('barang_masuks.tanggal_terima', [$startOfMonth, $endOfMonth])
                ->sum(DB::raw('COALESCE(pengadaans_details.qty_konfirmasi, pengadaans_details.qty_permintaan, 0)'));

            $bulanLalu = Carbon::now()->subMonth()->format('Y-m');
            $stokAwal = StokHistoryBulanan::where('bahan_id', $bahan->id)
                        ->where('bulan_tahun', $bulanLalu)
                        ->value('stok_akhir_fisik') ?? 0;

            $totalProduksiDisetujui = DB::table('produksi_details')
                ->join('produksis', 'produksi_details.produksi_id', '=', 'produksis.id_produksi')
                ->where('produksi_details.bahan_id', $bahan->id)
                ->whereIn('produksis.status', ['Disetujui Gudang', 'Terverifikasi', 'Disetujui'])
                ->whereBetween('produksis.tanggal_produksi', [$startOfMonth, $endOfMonth])
                ->sum('produksi_details.qty_dipakai');

            $sisaStokLive = ($stokAwal + $totalMasuk) - $totalProduksiDisetujui;
            $bahan->sisa_stok_live = $sisaStokLive;

            return $bahan;
        });

        $produkMaster = ProdukJadi::all()->transform(function ($item) {
            $totalMasukKemasan = (float)DB::table('produksis')
                ->where('produk_jadi_id', $item->id)
                ->whereIn('status', ['Disetujui Gudang', 'Terverifikasi', 'Disetujui'])
                ->sum('hasil_produksi');

            $totalKeluarKemasan = (float)DB::table('pengeluaran_barang_jadis')
                ->where('produk_jadi_id', $item->id)
                ->whereIn('status', ['Disetujui / Faktur Diterbitkan', 'Selesai / Barang Terkirim'])
                ->sum('qty_keluar');

            $stokAkhirKemasan = max(0, $totalMasukKemasan - $totalKeluarKemasan);
            $item->stok = $stokAkhirKemasan;

            // Sinkronkan saldo kolom stok di DB jika terjadi selisih / angka negatif
            if ($item->getOriginal('stok') != $stokAkhirKemasan) {
                DB::table('produk_jadis')->where('id', $item->id)->update(['stok' => $stokAkhirKemasan]);
            }

            return $item;
        });

        return view('produksi.index', compact('produksis', 'bahans', 'listProdukJadi', 'produkMaster'));
    }

    public function store(Request $request)
    {
        Gate::authorize('create-produksi');
        $request->validate([
            'tanggal_produksi' => 'required|date',
            'hasil_produksi' => 'required|numeric|min:0.01',
            'produk_jadi_id' => 'required|exists:produk_jadis,id',
            'bahan_id' => 'nullable|array',
            'bahan_id.*' => 'required|exists:bahans,id', 
            'qty_dipakai' => 'nullable|array',
            'catatan' => 'nullable|string',
        ]);

        DB::beginTransaction();
        try {
            // 1. Generate Kode Produksi Otomatis (Format: PRD-YYYYMM-001)
            $kodeOtomatis = Produksi::generateKodeProduksi($request->tanggal_produksi);

            // Status awal: 'Menunggu'
            $produksi = Produksi::create([
                'kode_produksi' => $kodeOtomatis,
                'tanggal_produksi' => $request->tanggal_produksi,
                'hasil_produksi' => $request->hasil_produksi,
                'produk_jadi_id' => $request->produk_jadi_id,
                'catatan' => $request->catatan,
                'status' => 'Menunggu',
            ]);

            // Ambil relasi resep dari produk jadi untuk memastikan kalkulasi selalu presisi dari DB
            $produk = ProdukJadi::with('resep')->findOrFail($request->produk_jadi_id);

            if ($produk->resep && $produk->resep->count() > 0) {
                // Generate otomatis berdasarkan resep standar * hasil produksi
                foreach ($produk->resep as $recipeItem) {
                    $qtyCalculated = (float)$recipeItem->pivot->qty_standar * (float)$request->hasil_produksi;
                    ProduksiDetail::create([
                        'produksi_id' => $produksi->id_produksi,
                        'bahan_id' => $recipeItem->id,
                        'qty_dipakai' => round($qtyCalculated, 2),
                    ]);
                }
            } elseif ($request->has('bahan_id') && is_array($request->bahan_id)) {
                // Fallback: Jika produk belum disetting resep di master, ambil dari input form
                foreach ($request->bahan_id as $index => $bahanId) {
                    $qtyInput = isset($request->qty_dipakai[$index]) ? (float)$request->qty_dipakai[$index] : 0;
                    if ($qtyInput > 0) {
                        ProduksiDetail::create([
                            'produksi_id' => $produksi->id_produksi,
                            'bahan_id' => $bahanId,
                            'qty_dipakai' => $qtyInput,
                        ]);
                    }
                }
            }

            DB::commit();
            return redirect()->back()->with('success', 'Pengajuan data produksi berhasil ditambahkan dengan kode ' . $kodeOtomatis . ' dan menunggu persetujuan Gudang!');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'Gagal menyimpan data: ' . $e->getMessage());
        }
    }

    /**
     * Persetujuan Tahap 1: Gudang (Role kepala_bagian_gudang, bagian_gudang, & direktur_utama)
     * Memotong stok bahan baku dan menambah stok barang jadi secara real-time.
     */
    public function approveGudang($id)
    {
        Gate::authorize('approve-produksi');
        $produksi = Produksi::with(['details.bahan', 'produkJadi'])->findOrFail($id);

        if ($produksi->status !== 'Menunggu') {
            return redirect()->back()->with('error', 'Status produksi ini sudah diproses dan tidak berstatus Menunggu!');
        }

        $startOfMonth = now()->startOfMonth()->toDateString();
        $endOfMonth = now()->endOfMonth()->toDateString();

        // Validasi real-time ketersediaan stok bahan baku
        foreach ($produksi->details as $detail) {
            $totalMasuk = DB::table('pengadaans_details')
                ->join('barang_masuks', 'pengadaans_details.pengadaan_id', '=', 'barang_masuks.id_pengadaan')
                ->where('pengadaans_details.bahan_id', $detail->bahan_id)
                ->where('pengadaans_details.is_approved', 1)
                ->whereBetween('barang_masuks.tanggal_terima', [$startOfMonth, $endOfMonth])
                ->sum(DB::raw('COALESCE(pengadaans_details.qty_konfirmasi, pengadaans_details.qty_permintaan, 0)'));

            $bulanLalu = Carbon::now()->subMonth()->format('Y-m');
            $stokAwal = StokHistoryBulanan::where('bahan_id', $detail->bahan_id)
                        ->where('bulan_tahun', $bulanLalu)
                        ->value('stok_akhir_fisik') ?? 0;

            $totalProduksiDisetujui = DB::table('produksi_details')
                ->join('produksis', 'produksi_details.produksi_id', '=', 'produksis.id_produksi')
                ->where('produksi_details.bahan_id', $detail->bahan_id)
                ->whereIn('produksis.status', ['Disetujui Gudang', 'Terverifikasi', 'Disetujui'])
                ->whereBetween('produksis.tanggal_produksi', [$startOfMonth, $endOfMonth])
                ->sum('produksi_details.qty_dipakai');

            $sisaStokLive = ($stokAwal + $totalMasuk) - $totalProduksiDisetujui;

            if ($detail->qty_dipakai > $sisaStokLive) {
                $namaBahan = $detail->bahan->nama_bahan ?? 'Bahan Baku';
                $satuanBahan = $detail->bahan->satuan_bahan ?? 'Kg';
                $stokTersediaStr = ProdukJadi::formatCleanNumber($sisaStokLive);
                $dibutuhkanStr = ProdukJadi::formatCleanNumber($detail->qty_dipakai);
                return redirect()->back()->with('error', "Stok bahan baku [{$namaBahan}] tidak mencukupi! Stok tersedia: {$stokTersediaStr} {$satuanBahan}, Dibutuhkan: {$dibutuhkanStr} {$satuanBahan}");
            }
        }

        DB::beginTransaction();
        try {
            // 1. Tambah stok barang jadi
            $produk = ProdukJadi::findOrFail($produksi->produk_jadi_id);
            $produk->increment('stok', $produksi->hasil_produksi);

            // 2. Update status = 'Disetujui Gudang'
            $produksi->update([
                'status' => 'Disetujui Gudang',
                'approved_by' => auth()->id(),
                'approved_at' => now(),
            ]);

            DB::commit();
            return redirect()->back()->with('success', 'Pengajuan produksi berhasil disetujui Gudang! Stok bahan baku dipotong dan stok barang jadi telah ditambahkan.');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'Gagal menyetujui produksi: ' . $e->getMessage());
        }
    }

    /**
     * Verifikasi Tahap 2 (Final): Manajer Produksi / Direktur Utama
     * Mengunci transaksi secara permanen & menjadikannya eligible masuk Laporan Produksi.
     */
    public function verifyManajer($id)
    {
        Gate::authorize('approve-produksi');
        $produksi = Produksi::with(['details.bahan', 'produkJadi'])->findOrFail($id);

        if ($produksi->status === 'Terverifikasi') {
            return redirect()->back()->with('error', 'Data produksi ini sudah terverifikasi final!');
        }

        DB::beginTransaction();
        try {
            // Jika sebelumnya masih Menunggu (Manajer memverifikasi langsung)
            if ($produksi->status === 'Menunggu') {
                $produk = ProdukJadi::findOrFail($produksi->produk_jadi_id);
                $produk->increment('stok', $produksi->hasil_produksi);
                if (!$produksi->approved_by) {
                    $produksi->approved_by = auth()->id();
                    $produksi->approved_at = now();
                }
            }

            $produksi->update([
                'status' => 'Terverifikasi',
                'verified_by' => auth()->id(),
                'verified_at' => now(),
            ]);

            DB::commit();
            return redirect()->back()->with('success', 'Data produksi berhasil diverifikasi final oleh Manajer Produksi dan dikunci secara permanen!');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'Gagal memverifikasi produksi: ' . $e->getMessage());
        }
    }

    /**
     * Reject Produksi (Gudang / Manajer / Direktur)
     */
    public function reject($id)
    {
        Gate::authorize('approve-produksi');
        $produksi = Produksi::findOrFail($id);

        if ($produksi->status === 'Terverifikasi') {
            return redirect()->back()->with('error', 'Data produksi yang sudah diverifikasi final tidak dapat ditolak!');
        }

        DB::beginTransaction();
        try {
            // Jika sebelumnya sudah disetujui gudang, kembalikan stok barang jadi
            if ($produksi->status === 'Disetujui Gudang' && $produksi->produk_jadi_id) {
                $produk = ProdukJadi::find($produksi->produk_jadi_id);
                if ($produk) {
                    $produk->decrement('stok', $produksi->hasil_produksi);
                }
            }

            $produksi->update([
                'status' => 'Ditolak',
                'approved_by' => auth()->id(),
                'approved_at' => now(),
            ]);

            DB::commit();
            return redirect()->back()->with('success', 'Pengajuan produksi telah ditolak!');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'Gagal menolak produksi: ' . $e->getMessage());
        }
    }

    public function show($id)
    {
        Gate::authorize('view-produksi');
        $produksi = Produksi::with(['details.bahan', 'produkJadi', 'approvedBy', 'verifiedBy'])->findOrFail($id);
        return response()->json($produksi);
    }

    public function update(Request $request, $id)
    {
        Gate::authorize('edit-produksi');
        $produksi = Produksi::findOrFail($id);

        if ($produksi->status === 'Terverifikasi') {
            return redirect()->back()->with('error', 'Data produksi yang sudah Terverifikasi (Final) dikunci permanen dan tidak dapat diubah!');
        }

        if ($produksi->status === 'Ditolak') {
            return redirect()->back()->with('error', 'Data produksi yang berstatus Ditolak tidak dapat diubah!');
        }

        $request->validate([
            'tanggal_produksi' => 'required|date',
            'hasil_produksi' => 'required|numeric|min:0.01',
            'produk_jadi_id' => 'required|exists:produk_jadis,id',
            'bahan_id' => 'nullable|array',
            'bahan_id.*' => 'required|exists:bahans,id', 
            'qty_dipakai' => 'nullable|array',
            'catatan' => 'nullable|string',
        ]);

        DB::beginTransaction();
        try {
            // Jika status Disetujui Gudang, sesuaikan penambahan saldo barang jadi
            if ($produksi->status === 'Disetujui Gudang') {
                if ($produksi->produk_jadi_id != $request->produk_jadi_id) {
                    $oldProduk = ProdukJadi::find($produksi->produk_jadi_id);
                    if ($oldProduk) $oldProduk->decrement('stok', $produksi->hasil_produksi);

                    $newProduk = ProdukJadi::findOrFail($request->produk_jadi_id);
                    $newProduk->increment('stok', $request->hasil_produksi);
                } else {
                    $selisih = (float)$request->hasil_produksi - (float)$produksi->hasil_produksi;
                    $produk = ProdukJadi::findOrFail($request->produk_jadi_id);
                    if ($selisih > 0) {
                        $produk->increment('stok', $selisih);
                    } elseif ($selisih < 0) {
                        $produk->decrement('stok', abs($selisih));
                    }
                }
            }

            $produksi->update([
                'tanggal_produksi' => $request->tanggal_produksi,
                'hasil_produksi' => $request->hasil_produksi,
                'produk_jadi_id' => $request->produk_jadi_id,
                'catatan' => $request->catatan,
            ]);

            // Hapus detail lama untuk diperbarui
            $produksi->details()->delete();

            // Ambil relasi resep dari produk jadi
            $produk = ProdukJadi::with('resep')->findOrFail($request->produk_jadi_id);

            if ($produk->resep && $produk->resep->count() > 0) {
                // Generate otomatis berdasarkan resep standar * hasil produksi
                foreach ($produk->resep as $recipeItem) {
                    $qtyCalculated = (float)$recipeItem->pivot->qty_standar * (float)$request->hasil_produksi;
                    ProduksiDetail::create([
                        'produksi_id' => $produksi->id_produksi,
                        'bahan_id' => $recipeItem->id,
                        'qty_dipakai' => round($qtyCalculated, 2),
                    ]);
                }
            } elseif ($request->has('bahan_id') && is_array($request->bahan_id)) {
                // Fallback: Jika produk belum disetting resep di master
                foreach ($request->bahan_id as $index => $bahanId) {
                    $qtyInput = isset($request->qty_dipakai[$index]) ? (float)$request->qty_dipakai[$index] : 0;
                    if ($qtyInput > 0) {
                        ProduksiDetail::create([
                            'produksi_id' => $produksi->id_produksi,
                            'bahan_id' => $bahanId,
                            'qty_dipakai' => $qtyInput,
                        ]);
                    }
                }
            }

            DB::commit();
            return redirect()->back()->with('success', 'Data Produksi berhasil diperbarui!');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'Gagal memperbarui data: ' . $e->getMessage());
        }
    }

    public function destroy($id)
    {
        Gate::authorize('edit-produksi');
        $produksi = Produksi::findOrFail($id);

        if ($produksi->status === 'Terverifikasi') {
            return redirect()->back()->with('error', "Data produksi yang sudah Terverifikasi (Final) dikunci permanen dan tidak dapat dihapus!");
        }

        DB::beginTransaction();
        try {
            // Jika status Disetujui Gudang, kembalikan stok barang jadi yang pernah ditambahkan
            if ($produksi->status === 'Disetujui Gudang' && $produksi->produk_jadi_id) {
                $produk = ProdukJadi::find($produksi->produk_jadi_id);
                if ($produk) {
                    $produk->decrement('stok', $produksi->hasil_produksi);
                }
            }

            $produksi->details()->delete();
            $produksi->delete();
            DB::commit();
            return redirect()->back()->with('success', 'Data Produksi berhasil dihapus / dibatalkan!');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'Gagal menghapus data: ' . $e->getMessage());
        }
    }

    /**
     * Cetak Rekap Data Produksi Berdasarkan Filter Aktif
     */
    public function cetakData(Request $request)
    {
        Gate::authorize('view-produksi');

        $produksis = $this->getFilteredProduksiQuery($request)->get();

        \Carbon\Carbon::setLocale('id');
        $filterInfo = [];
        if ($request->filled('date_filter')) {
            $labels = [
                'today' => '1 Hari Terakhir (Hari Ini)',
                '7days' => '7 Hari Terakhir',
                '14days' => '14 Hari Terakhir',
                '30days' => '30 Hari Terakhir'
            ];
            $filterInfo[] = 'Tanggal Produksi: ' . ($labels[$request->date_filter] ?? $request->date_filter);
        }
        if ($request->filled('produk_jadi_id')) {
            $p = ProdukJadi::find($request->produk_jadi_id);
            if ($p) $filterInfo[] = 'Produk Jadi: ' . $p->nama_produk;
        }
        if ($request->filled('status')) {
            $filterInfo[] = 'Status: ' . $request->status;
        }
        if ($request->filled('search')) {
            $filterInfo[] = 'Kata Kunci: "' . $request->search . '"';
        }

        $pdf = Pdf::loadView('produksi.cetak_table_pdf', [
            'produksis' => $produksis,
            'filterInfo' => $filterInfo,
            'tanggalCetak' => now()->translatedFormat('d F Y H:i') . ' WIB',
            'petugas' => auth()->user()->name ?? 'Petugas Produksi'
        ])->setPaper('a4', 'landscape');

        return $pdf->stream('Rekap-Produksi-' . date('YmdHis') . '.pdf');
    }

    /**
     * Query Helper Produksi dengan Filter Aktif
     */
    private function getFilteredProduksiQuery(Request $request)
    {
        $search = $request->input('search');
        $dateFilter = $request->input('date_filter');
        $produkJadiId = $request->input('produk_jadi_id');
        $status = $request->input('status');

        return Produksi::with(['details.bahan', 'produkJadi', 'approvedBy', 'verifiedBy'])
            ->when($search, function ($query, $search) {
                return $query->where(function($q) use ($search) {
                    $q->where('kode_produksi', 'like', "%{$search}%")
                      ->orWhere('catatan', 'like', "%{$search}%")
                      ->orWhereHas('produkJadi', function($pq) use ($search) {
                          $pq->where('nama_produk', 'like', "%{$search}%");
                      });
                });
            })
            ->when($dateFilter, function ($query, $dateFilter) {
                if ($dateFilter === 'today') {
                    return $query->whereDate('tanggal_produksi', \Carbon\Carbon::today());
                } elseif ($dateFilter === '7days') {
                    return $query->where('tanggal_produksi', '>=', \Carbon\Carbon::now()->subDays(7)->toDateString());
                } elseif ($dateFilter === '14days') {
                    return $query->where('tanggal_produksi', '>=', \Carbon\Carbon::now()->subDays(14)->toDateString());
                } elseif ($dateFilter === '30days') {
                    return $query->where('tanggal_produksi', '>=', \Carbon\Carbon::now()->subDays(30)->toDateString());
                }
            })
            ->when($produkJadiId, function ($query, $produkJadiId) {
                return $query->where('produk_jadi_id', $produkJadiId);
            })
            ->when($status, function ($query, $status) {
                return $query->where('status', $status);
            })
            ->orderBy('tanggal_produksi', 'desc');
    }
}