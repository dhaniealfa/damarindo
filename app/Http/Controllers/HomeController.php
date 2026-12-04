<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\bahans; 
use App\Models\BarangMasuks;
use App\Models\Pengadaan;
use App\Models\Produksi;
use App\Models\ProduksiDetail;
use App\Models\StokHistoryBulanan;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class HomeController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function index()
    {
        \Illuminate\Support\Facades\Gate::authorize('view-dashboard');

        // ==========================================
        // 1. DATA UNTUK TOP STATS CARDS
        // ==========================================
        $prButuhApproval = Pengadaan::where('status_manajer', 'menunggu')->count();
        $pengadaanSelesai = Pengadaan::where('status_manajer', 'disetujui')->count();
        $belumDiterimaLogistik = Pengadaan::where('status_manajer', 'disetujui')
            ->whereNotIn('id_pengadaan', function($query) {
                $query->select('id_pengadaan')->from('barang_masuks');
            })
            ->count();

       // ==========================================
        // 2. DATA UNTUK AKTIVITAS PENGADAAN TERBARU
        // ==========================================
        $aktivitasTerbaru = Pengadaan::orderBy('created_at', 'desc')
            ->take(5)
            ->get()
            ->map(function ($item) {
                // Set default deskripsi dan badge class
                $deskripsi = 'Pengajuan dokumen logistik terdaftar di sistem internal.';
                $badgeColor = 'bg-secondary';
                $statusText = $item->status_pengadaan;

                // Logika Penentuan Deskripsi Berdasarkan Status Flowchart
                if ($item->status_pengadaan === 'Draft') {
                    $deskripsi = 'Staff sedang menyusun draf rincian pengadaan bahan baku.';
                    $badgeColor = 'bg-dark';
                } elseif ($item->status_pengadaan === 'PR Generated') {
                    $deskripsi = 'Dokumen Purchase Requisition (PR) telah dikunci dan berhasil dibuat menjadi PDF.';
                    $badgeColor = 'bg-info text-dark';
                } elseif ($item->status_pengadaan === 'Sent') {
                    $deskripsi = 'Dokumen PR berhasil dikirimkan ke pihak Supplier via WA/Email.';
                    $badgeColor = 'bg-primary';
                } elseif ($item->status_pengadaan === 'Confirmed') {
                    $deskripsi = 'Supplier telah mengonfirmasi kesediaan bahan baku. Menunggu proses review kuantitas fisik.';
                    $badgeColor = 'bg-warning text-dark';
                } elseif ($item->status_pengadaan === 'Review Manajer') {
                    if ($item->status_manajer === 'Menunggu') {
                        $deskripsi = 'Menunggu persetujuan (approval) Manajer untuk penerbitan dokumen PO.';
                        $badgeColor = 'bg-warning text-dark';
                        $statusText = 'Review (Pending)';
                    }
                } elseif ($item->status_pengadaan === 'Selesai') {
                    $deskripsi = 'Manajer menyetujui pengajuan! Dokumen Purchase Order (PO) resmi terbit dan siap masuk Logistik.';
                    $badgeColor = 'bg-success';
                } elseif ($item->status_pengadaan === 'Dibatalkan') {
                    $deskripsi = 'Pengajuan ditolak oleh Manajer' . ($item->catatan_tolak ? ': "' . $item->catatan_tolak . '"' : '.');
                    $badgeColor = 'bg-danger';
                }

                // Tambahkan property dinamis ke objek item
                $item->deskripsi_kustom = $deskripsi;
                $item->badge_color_kustom = $badgeColor;
                $item->status_text_kustom = $statusText;

                return $item;
            });

      // ==========================================
        // 3. LOGIKA BARU: DATA BAHAN BAKU DI BAWAH BATAS MINIMUM (LIVE STOK AWARE)
        // ==========================================
        $startOfMonth = now()->startOfMonth()->toDateString();
        $endOfMonth = now()->endOfMonth()->toDateString();
        $bulanLalu = Carbon::now()->subMonth()->format('Y-m');

        // Ambil semua bahan baku lalu kalkulasi stok live-nya mirip RealtimeStokController
        $allBahans = bahans::all()->map(function ($bahan) use ($startOfMonth, $endOfMonth, $bulanLalu) {
            // A. Ambil saldo awal bulan lalu
            $stokAwal = StokHistoryBulanan::where('bahan_id', $bahan->id)
                ->where('bulan_tahun', $bulanLalu)
                ->value('stok_akhir_fisik') ?? 0;

            // B. Hitung total barang masuk bulan ini
            $totalMasuk = DB::table('pengadaans_details')
                ->join('barang_masuks', 'pengadaans_details.pengadaan_id', '=', 'barang_masuks.id_pengadaan')
                ->where('pengadaans_details.bahan_id', $bahan->id)
                ->where('pengadaans_details.is_approved', 1)
                ->whereBetween('barang_masuks.tanggal_terima', [$startOfMonth, $endOfMonth])
                ->sum(DB::raw('COALESCE(pengadaans_details.qty_konfirmasi, pengadaans_details.qty_permintaan, 0)'));

            // C. Hitung total pemakaian produksi bulan ini
            $totalProduksi = DB::table('produksi_details')
                ->join('produksis', 'produksi_details.produksi_id', '=', 'produksis.id_produksi')
                ->where('produksi_details.bahan_id', $bahan->id)
                ->whereBetween('produksis.tanggal_produksi', [$startOfMonth, $endOfMonth])
                ->sum('produksi_details.qty_dipakai');

           // D. Kalkulasi rumus inventory
            $bahan->stok_realtime = ($stokAwal + $totalMasuk) - $totalProduksi;
            
            // Cukup sisakan dua baris mapping ini saja, baris nama_bahan hapus!
            $bahan->satuan = $bahan->satuan_bahan; 
            $bahan->batas_minimum = $bahan->stokmin_bahan ?? 0;

            return $bahan;
        });

        // Filter hanya yang stok real-time nya di bawah atau sama dengan stokmin_bahan
        $bahanBakuKritis = $allBahans->filter(function ($bahan) {
            return $bahan->stok_realtime <= $bahan->batas_minimum;
        })->sortBy('stok_realtime')->take(5);

       // ==========================================
        // 4. DATA KOMODITAS BAHAN BAKU UTAMA (VOLUME TERTINGGI)
        // ==========================================
        $komoditasTerpopuler = ProduksiDetail::join('bahans', 'produksi_details.bahan_id', '=', 'bahans.id') 
            ->select(
                'bahans.nama_bahan', 
                'bahans.satuan_bahan as satuan', 
                DB::raw('SUM(produksi_details.qty_dipakai) as total_terpakai')
            )
            ->groupBy('bahans.nama_bahan', 'bahans.satuan_bahan', 'bahans.id') 
            ->orderBy('total_terpakai', 'desc')
            ->take(2)
            ->get();

        // ==========================================
        // 5. DATA GRAFIK MONTHLY OVERVIEW (Bar Chart)
        // ==========================================
        $tahunSekarang = Carbon::now()->year;

        $logistikMasukBulanan = BarangMasuks::select(
                DB::raw('MONTH(tanggal_terima) as bulan'), 
                DB::raw('count(*) as total')
            )
            ->whereYear('tanggal_terima', $tahunSekarang)
            ->groupBy(DB::raw('MONTH(tanggal_terima)'))
            ->pluck('total', 'bulan')
            ->toArray();

        $produksiBulanan = Produksi::select(
                DB::raw('MONTH(tanggal_produksi) as bulan'), 
                DB::raw('count(*) as total')
            )
            ->whereYear('tanggal_produksi', $tahunSekarang)
            ->groupBy(DB::raw('MONTH(tanggal_produksi)'))
            ->pluck('total', 'bulan')
            ->toArray();

        $chartMasuk = [];
        $chartProduksi = [];
        
        for ($i = 1; $i <= 12; $i++) {
            $chartMasuk[] = $logistikMasukBulanan[$i] ?? 0;
            $chartProduksi[] = $produksiBulanan[$i] ?? 0;
        }

        // Return langsung ke view bawaan laravel 'home'
        return view('home', compact(
            'prButuhApproval', 
            'pengadaanSelesai', 
            'belumDiterimaLogistik',
            'aktivitasTerbaru',
            'bahanBakuKritis',
            'komoditasTerpopuler',
            'chartMasuk',
            'chartProduksi'
        ));
    }
}