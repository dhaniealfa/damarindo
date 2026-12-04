<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\StokHistoryBulanan; 
use App\Models\bahans; 
use Illuminate\Support\Facades\DB; 
use Carbon\Carbon;
use Barryvdh\DomPDF\Facade\Pdf; 

class RealtimeStokController extends Controller
{
    /**
     * Menampilkan Halaman Utama Real-time Stok
     */
    public function index(Request $request)
    {
        \Illuminate\Support\Facades\Gate::authorize('view-stok-bahan');
        $perPage = $request->get('per_page', 10);
        $search = $request->get('search');
        
        $bulanSekarang = date('Y-m');

        // LOGIKA CUT-OFF JIKA SUDAH CLOSING DI TENGAH BULAN:
        $historyClosing = DB::table('stok_history_bulanan')
                            ->where('bulan_tahun', $bulanSekarang)
                            ->first();

        if ($historyClosing && $historyClosing->closed_at) {
            $startOfMonth = Carbon::parse($historyClosing->closed_at)->addDay()->toDateString();
        } else {
            $startOfMonth = now()->startOfMonth()->toDateString();
        }
        
        $endOfMonth = now()->endOfMonth()->toDateString();

        Carbon::setLocale('id');
        $bulanAktifStr = now()->translatedFormat('F Y'); 
        $bulanAktifValue = now()->format('Y-m'); 

        // Ambil query utama dari model bahans
        $query = \App\Models\bahans::query();

        if ($search) {
            $query->where('nama_bahan', 'like', '%' . $search . '%');
        }

        $allBahans = $query->get();

        $transformed = $allBahans->map(function ($bahan) use ($startOfMonth, $endOfMonth) {
            
            // 1. Hitung total masuk berjalan (Cut-off aware)
            $totalMasukBulanIni = DB::table('pengadaans_details')
                ->join('barang_masuks', 'pengadaans_details.pengadaan_id', '=', 'barang_masuks.id_pengadaan')
                ->where('pengadaans_details.bahan_id', $bahan->id)
                ->where('pengadaans_details.is_approved', 1)
                ->whereBetween('barang_masuks.tanggal_terima', [$startOfMonth, $endOfMonth])
                ->sum(DB::raw('COALESCE(pengadaans_details.qty_konfirmasi, pengadaans_details.qty_permintaan, 0)'));

            // 2. Ambil modal awal dari sisa fisik history bulan lalu (stok_akhir_fisik)
            $bulanLalu = Carbon::now()->subMonth()->format('Y-m');
            $stokAwal = StokHistoryBulanan::where('bahan_id', $bahan->id)
                        ->where('bulan_tahun', $bulanLalu)
                        ->value('stok_akhir_fisik') ?? 0;

            // 3. Hitung total produksi berjalan (Cut-off aware)
            $totalProduksiLive = DB::table('produksi_details')
                ->join('produksis', 'produksi_details.produksi_id', '=', 'produksis.id_produksi')
                ->where('produksi_details.bahan_id', $bahan->id)
                ->whereIn('produksis.status', ['Disetujui Gudang', 'Terverifikasi', 'Disetujui'])
                ->whereBetween('produksis.tanggal_produksi', [$startOfMonth, $endOfMonth])
                ->sum('produksi_details.qty_dipakai');

            // 4. Kalkulasi live stok akhir
            $stokAkhirLive = ($stokAwal + $totalMasukBulanIni) - $totalProduksiLive;

            // 5. LOGIK STATUS STOK DINAMIS
            $minStok = $bahan->stokmin_bahan ?? 0;
            if ($stokAkhirLive <= 0) {
                $status = 'Habis';
                $badgeColor = 'bg-danger';
            } elseif ($stokAkhirLive <= $minStok) {
                $status = 'Menipis';
                $badgeColor = 'bg-warning text-dark';
            } else {
                $status = 'Tersedia';
                $badgeColor = 'bg-success';
            }

            $bahan->calculated_stok_awal = $stokAwal;
            $bahan->calculated_total_masuk = $totalMasukBulanIni;
            $bahan->calculated_total_produksi = $totalProduksiLive;
            $bahan->calculated_stok_akhir = $stokAkhirLive;
            $bahan->status_stok_live = $status;
            $bahan->badge_status_live = $badgeColor;

            return $bahan;
        });

        // Filter status stok jika ada
        $statusStokFilter = $request->input('status_stok');
        if ($statusStokFilter) {
            $transformed = $transformed->where('status_stok_live', $statusStokFilter)->values();
        }

        // Manual Pagination for transformed collection
        $page = $request->input('page', 1);
        $total = $transformed->count();
        $pagedData = $transformed->slice(($page - 1) * $perPage, $perPage)->values();

        $bahans = new \Illuminate\Pagination\LengthAwarePaginator(
            $pagedData,
            $total,
            $perPage,
            $page,
            ['path' => $request->url(), 'query' => $request->query()]
        );

        $listHistoryBulan = StokHistoryBulanan::select('bulan_tahun')
            ->groupBy('bulan_tahun')
            ->orderBy('bulan_tahun', 'desc')
            ->get();

        // Kumpulkan data semua bahan untuk form Modal Stock Opname
        $startOfMonthReal = now()->startOfMonth()->toDateString();
        $allBahansForOpname = \App\Models\bahans::all()->map(function($bahan) use ($startOfMonthReal, $endOfMonth) {
            
            $bulanLalu = Carbon::now()->subMonth()->format('Y-m');
            $stokAwal = StokHistoryBulanan::where('bahan_id', $bahan->id)
                        ->where('bulan_tahun', $bulanLalu)
                        ->value('stok_akhir_fisik') ?? 0;

            $totalMasuk = DB::table('pengadaans_details')
                ->join('barang_masuks', 'pengadaans_details.pengadaan_id', '=', 'barang_masuks.id_pengadaan')
                ->where('pengadaans_details.bahan_id', $bahan->id)
                ->where('pengadaans_details.is_approved', 1)
                ->whereBetween('barang_masuks.tanggal_terima', [$startOfMonthReal, $endOfMonth])
                ->sum(DB::raw('COALESCE(pengadaans_details.qty_konfirmasi, pengadaans_details.qty_permintaan, 0)'));

            $totalProduksi = DB::table('produksi_details')
                ->join('produksis', 'produksi_details.produksi_id', '=', 'produksis.id_produksi')
                ->where('produksi_details.bahan_id', $bahan->id)
                ->whereIn('produksis.status', ['Disetujui Gudang', 'Terverifikasi', 'Disetujui'])
                ->whereBetween('produksis.tanggal_produksi', [$startOfMonthReal, $endOfMonth])
                ->sum('produksi_details.qty_dipakai');

            $bahan->stok_sistem = ($stokAwal + $totalMasuk) - $totalProduksi;

            return $bahan;
        });

        return view('stok.realtime', compact('bahans', 'listHistoryBulan', 'bulanAktifStr', 'bulanAktifValue', 'allBahansForOpname'));
    }

    /**
     * Fitur Kunci & Geser Saldo Akhir Bulan (Closing Period dengan Stock Opname Fisik)
     */
    public function closingBulanan(Request $request)
    {
        \Illuminate\Support\Facades\Gate::authorize('closing-stok-bulanan');
        $bulanSekarang = date('Y-m'); 
        
        $bahans = \App\Models\bahans::all();

        if ($bahans->isEmpty()) {
            return redirect()->back()->with('error', 'Tidak ada data bahan baku yang bisa dikunci saat ini!');
        }

        $sudahClosing = StokHistoryBulanan::where('bulan_tahun', $bulanSekarang)->exists();
        if ($sudahClosing) {
            return redirect()->back()->with('error_closing', 'Periode bulan ini sudah pernah di-closing sebelumnya!');
        }

        $stokFisikInput = $request->input('stok_fisik', []);
        $pdfPath = 'exports/stok-report-' . $bulanSekarang . '.pdf';

        DB::beginTransaction();
        try {
            foreach ($bahans as $bahan) {
                $startOfMonth = now()->startOfMonth()->toDateString();
                $endOfMonth = now()->endOfMonth()->toDateString();

                $totalMasuk = DB::table('pengadaans_details')
                    ->join('barang_masuks', 'pengadaans_details.pengadaan_id', '=', 'barang_masuks.id_pengadaan')
                    ->where('pengadaans_details.bahan_id', $bahan->id)
                    ->where('pengadaans_details.is_approved', 1)
                    ->whereBetween('barang_masuks.tanggal_terima', [$startOfMonth, $endOfMonth])
                    ->sum(DB::raw('COALESCE(pengadaans_details.qty_konfirmasi, pengadaans_details.qty_permintaan, 0)'));

                $totalProduksi = DB::table('produksi_details')
                    ->join('produksis', 'produksi_details.produksi_id', '=', 'produksis.id_produksi')
                    ->where('produksi_details.bahan_id', $bahan->id)
                    ->whereIn('produksis.status', ['Disetujui Gudang', 'Terverifikasi', 'Disetujui'])
                    ->whereBetween('produksis.tanggal_produksi', [$startOfMonth, $endOfMonth])
                    ->sum('produksi_details.qty_dipakai');

                $bulanLalu = Carbon::now()->subMonth()->format('Y-m');
                $stokAwal = StokHistoryBulanan::where('bahan_id', $bahan->id)
                            ->where('bulan_tahun', $bulanLalu)
                            ->value('stok_akhir_fisik') ?? 0;

                $stokAkhirSistem = ($stokAwal + $totalMasuk) - $totalProduksi;
                
                $stokFisikRiil = (isset($stokFisikInput[$bahan->id]) && $stokFisikInput[$bahan->id] !== '') 
                    ? (int)$stokFisikInput[$bahan->id] 
                    : $stokAkhirSistem;
                
                $selisihOpname = $stokFisikRiil - $stokAkhirSistem;

                // Simpan snapshot murni langsung ke tabel history
                StokHistoryBulanan::create([
                    'bulan_tahun'       => $bulanSekarang,
                    'bahan_id'          => $bahan->id,
                    'stok_awal'         => $stokAwal,
                    'total_masuk'       => $totalMasuk,
                    'total_produksi'    => $totalProduksi,
                    'stok_akhir_sistem' => $stokAkhirSistem,
                    'stok_akhir_fisik'  => $stokFisikRiil,
                    'selisih_opname'    => $selisihOpname,
                    'closed_at'         => now()->toDateString(), 
                    'file_pdf_path'     => $pdfPath
                ]);
            }
            DB::commit();
            return redirect()->back()->with('success_closing', 'Mantap! Closing periode berhasil dikunci berdasarkan hasil stock opname fisik gudang.');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'Gagal memproses closing periode: ' . $e->getMessage());
        }
    }

    /**
     * Fitur Cetak/Download PDF dengan Filter Periode Bulan
     */
    public function downloadPdf(Request $request)
    {
        \Illuminate\Support\Facades\Gate::authorize('view-stok-bahan');
        $periodeSelected = $request->get('periode'); 
        $bulanSekarang = date('Y-m');

        Carbon::setLocale('id');

        $historyClosing = StokHistoryBulanan::where('bulan_tahun', $periodeSelected)->first();

        if ($historyClosing && $historyClosing->closed_at) {
            $tglClose = Carbon::parse($historyClosing->closed_at);
            $namaBulanIndo = "01 s/d " . $tglClose->translatedFormat('d F Y');
        } else {
            $namaBulanIndo = Carbon::parse($periodeSelected . '-01')->translatedFormat('F Y');
        }

        if ($periodeSelected == $bulanSekarang && !$historyClosing) {
            $startOfMonth = now()->startOfMonth()->toDateString();
            $endOfMonth = now()->endOfMonth()->toDateString();

            $dataReport = \App\Models\bahans::all()->map(function($bahan) use ($startOfMonth, $endOfMonth) {
                
                $bulanLalu = Carbon::now()->subMonth()->format('Y-m');
                $stokAwal = StokHistoryBulanan::where('bahan_id', $bahan->id)
                            ->where('bulan_tahun', $bulanLalu)
                            ->value('stok_akhir_fisik') ?? 0;
                
                $totalMasuk = DB::table('pengadaans_details')
                    ->join('barang_masuks', 'pengadaans_details.pengadaan_id', '=', 'barang_masuks.id_pengadaan')
                    ->where('pengadaans_details.bahan_id', $bahan->id)
                    ->where('pengadaans_details.is_approved', 1)
                    ->whereBetween('barang_masuks.tanggal_terima', [$startOfMonth, $endOfMonth])
                    ->sum(DB::raw('COALESCE(pengadaans_details.qty_konfirmasi, pengadaans_details.qty_permintaan, 0)'));

                $totalProduksi = DB::table('produksi_details')
                    ->join('produksis', 'produksi_details.produksi_id', '=', 'produksis.id_produksi')
                    ->where('produksi_details.bahan_id', $bahan->id)
                    ->whereIn('produksis.status', ['Disetujui Gudang', 'Terverifikasi', 'Disetujui'])
                    ->whereBetween('produksis.tanggal_produksi', [$startOfMonth, $endOfMonth])
                    ->sum('produksi_details.qty_dipakai');

                $stokSistem = ($stokAwal + $totalMasuk) - $totalProduksi;

                return (object)[
                    'nama_bahan' => $bahan->nama_bahan,
                    'satuan_bahan' => $bahan->satuan_bahan,
                    'stok_awal' => $stokAwal,
                    'total_masuk' => $totalMasuk,
                    'total_produksi' => $totalProduksi,
                    'stok_akhir_sistem' => $stokSistem,
                    'stok_akhir_fisik' => null, 
                    'selisih_opname' => null
                ];
            });
            $statusData = "LIVE (BELUM CLOSING)";
        } else {
            $dataHistory = StokHistoryBulanan::with(['bahan'])
                ->where('bulan_tahun', $periodeSelected)
                ->get();

            $dataReport = $dataHistory->map(function($hist) {
                return (object)[
                    'nama_bahan' => $hist->bahan->nama_bahan ?? 'Bahan Terhapus',
                    'satuan_bahan' => $hist->bahan->satuan_bahan ?? '',
                    'stok_awal' => $hist->stok_awal,
                    'total_masuk' => $hist->total_masuk,
                    'total_produksi' => $hist->total_produksi,
                    'stok_akhir_sistem' => $hist->stok_akhir_sistem,
                    'stok_akhir_fisik' => $hist->stok_akhir_fisik,
                    'selisih_opname' => $hist->selisih_opname
                ];
            });
            $statusData = "ARSIP RESMI";
        }

        $pdf = Pdf::loadView('stok.laporan-stok', compact('dataReport', 'namaBulanIndo', 'statusData'));
        return $pdf->stream("Laporan_Stok_{$periodeSelected}.pdf");
    }

    /**
     * Fitur Cetak Data Rekap Real-time Stok Bahan Baku Berdasarkan Filter Status Aktif
     */
    public function cetakData(Request $request)
    {
        \Illuminate\Support\Facades\Gate::authorize('view-stok-bahan');

        $search = $request->input('search');
        $statusStokFilter = $request->input('status_stok');

        $bulanSekarang = date('Y-m');
        $historyClosing = DB::table('stok_history_bulanan')
                            ->where('bulan_tahun', $bulanSekarang)
                            ->first();

        if ($historyClosing && $historyClosing->closed_at) {
            $startOfMonth = Carbon::parse($historyClosing->closed_at)->addDay()->toDateString();
        } else {
            $startOfMonth = now()->startOfMonth()->toDateString();
        }
        $endOfMonth = now()->endOfMonth()->toDateString();

        $query = \App\Models\bahans::query();
        if ($search) {
            $query->where(function($q) use ($search) {
                $q->where('nama_bahan', 'like', '%' . $search . '%')
                  ->orWhere('kode_bahan', 'like', '%' . $search . '%');
            });
        }

        $allBahans = $query->get();

        $transformed = $allBahans->map(function ($bahan) use ($startOfMonth, $endOfMonth) {
            $totalMasukBulanIni = DB::table('pengadaans_details')
                ->join('barang_masuks', 'pengadaans_details.pengadaan_id', '=', 'barang_masuks.id_pengadaan')
                ->where('pengadaans_details.bahan_id', $bahan->id)
                ->where('pengadaans_details.is_approved', 1)
                ->whereBetween('barang_masuks.tanggal_terima', [$startOfMonth, $endOfMonth])
                ->sum(DB::raw('COALESCE(pengadaans_details.qty_konfirmasi, pengadaans_details.qty_permintaan, 0)'));

            $bulanLalu = Carbon::now()->subMonth()->format('Y-m');
            $stokAwal = StokHistoryBulanan::where('bahan_id', $bahan->id)
                        ->where('bulan_tahun', $bulanLalu)
                        ->value('stok_akhir_fisik') ?? 0;

            $totalProduksiLive = DB::table('produksi_details')
                ->join('produksis', 'produksi_details.produksi_id', '=', 'produksis.id_produksi')
                ->where('produksi_details.bahan_id', $bahan->id)
                ->whereIn('produksis.status', ['Disetujui Gudang', 'Terverifikasi', 'Disetujui'])
                ->whereBetween('produksis.tanggal_produksi', [$startOfMonth, $endOfMonth])
                ->sum('produksi_details.qty_dipakai');

            $stokAkhirLive = ($stokAwal + $totalMasukBulanIni) - $totalProduksiLive;

            $minStok = $bahan->stokmin_bahan ?? 0;
            if ($stokAkhirLive <= 0) {
                $status = 'Habis';
            } elseif ($stokAkhirLive <= $minStok) {
                $status = 'Menipis';
            } else {
                $status = 'Tersedia';
            }

            $bahan->calculated_stok_awal = $stokAwal;
            $bahan->calculated_total_masuk = $totalMasukBulanIni;
            $bahan->calculated_total_produksi = $totalProduksiLive;
            $bahan->calculated_stok_akhir = $stokAkhirLive;
            $bahan->status_stok_live = $status;

            return $bahan;
        });

        if ($statusStokFilter) {
            $transformed = $transformed->where('status_stok_live', $statusStokFilter)->values();
        }

        Carbon::setLocale('id');
        $filterInfo = [];
        if ($statusStokFilter) {
            $filterInfo[] = 'Status Stok: ' . $statusStokFilter;
        }
        if ($search) {
            $filterInfo[] = 'Kata Kunci: "' . $search . '"';
        }

        $pdf = Pdf::loadView('stok.cetak_table_pdf', [
            'bahans' => $transformed,
            'filterInfo' => $filterInfo,
            'tanggalCetak' => now()->translatedFormat('d F Y H:i') . ' WIB',
            'petugas' => auth()->user()->name ?? 'Petugas Gudang Bahan Baku',
            'periodeBulan' => now()->translatedFormat('F Y')
        ])->setPaper('a4', 'landscape');

        return $pdf->stream('Rekap-Stok-Bahan-Baku-' . date('YmdHis') . '.pdf');
    }
}