<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\bahans;
use App\Models\ProdukJadi;
use App\Models\StokHistoryBulanan;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class LaporanController extends Controller
{
    public function index(Request $request)
    {
        \Illuminate\Support\Facades\Gate::authorize('access-laporan');

        $jenisLaporan = $request->get('jenis_laporan');
        $dariTanggal = $request->get('dari_tanggal');
        $sampaiTanggal = $request->get('sampai_tanggal');

        $data = [];

        if ($jenisLaporan && $dariTanggal && $sampaiTanggal) {
            $data = $this->getLaporanData($jenisLaporan, $dariTanggal, $sampaiTanggal);
        }

        return view('laporan.index', compact('data', 'jenisLaporan', 'dariTanggal', 'sampaiTanggal'));
    }

    public function cetakPdf(Request $request)
    {
        \Illuminate\Support\Facades\Gate::authorize('access-laporan');

        $request->validate([
            'jenis' => 'required|in:pengadaan,barang_masuk,produksi,stok,pengeluaran,stok_barang_jadi',
            'dari_tanggal' => 'required|date',
            'sampai_tanggal' => 'required|date',
        ]);

        $jenis = $request->get('jenis');

        $dari = $request->dari_tanggal;
        $sampai = $request->sampai_tanggal;
        
        $data = $this->getLaporanData($jenis, $dari, $sampai);

        Carbon::setLocale('id');
        $periodeStr = Carbon::parse($dari)->translatedFormat('d F Y') . ' s/d ' . Carbon::parse($sampai)->translatedFormat('d F Y');

        $pdf = Pdf::loadView('laporan.pdf', [
            'data' => $data,
            'jenis' => $jenis,
            'dariTanggal' => $dari,
            'sampaiTanggal' => $sampai,
            'periodeStr' => $periodeStr
        ])->setPaper('a4', 'landscape');

        return $pdf->stream('Laporan_'.$jenis.'_'.date('Ymd').'.pdf');
    }

    /**
     * Core Logic: Pemrosesan data berdasarkan jenis laporan & rentang tanggal
     */
    private function getLaporanData($jenisLaporan, $dariTanggal, $sampaiTanggal)
    {
        switch ($jenisLaporan) {
            case 'pengadaan':
                return DB::table('pengadaans')
                    ->join('pengadaans_details', 'pengadaans.id_pengadaan', '=', 'pengadaans_details.pengadaan_id')
                    ->join('bahans', 'pengadaans_details.bahan_id', '=', 'bahans.id')
                    ->leftJoin('suppliers', 'pengadaans.supplier_id', '=', 'suppliers.id_supplier') 
                    ->select(
                        'pengadaans.kode_pengadaan',
                        'pengadaans.tanggal_pengajuan',
                        'pengadaans.status_pengadaan',
                        'bahans.nama_bahan',
                        'bahans.satuan_bahan',
                        'suppliers.nama_supplier',
                        'pengadaans_details.qty_permintaan',
                        'pengadaans_details.qty_konfirmasi',
                        'pengadaans_details.harga_satuan_pengadaan'
                    )
                    ->whereBetween('pengadaans.tanggal_pengajuan', [$dariTanggal, $sampaiTanggal])
                    ->orderBy('pengadaans.tanggal_pengajuan', 'asc')
                    ->get();

            case 'barang_masuk':
                return DB::table('barang_masuks')
                    ->join('pengadaans', 'barang_masuks.id_pengadaan', '=', 'pengadaans.id_pengadaan')
                    ->join('pengadaans_details', 'pengadaans.id_pengadaan', '=', 'pengadaans_details.pengadaan_id')
                    ->join('bahans', 'pengadaans_details.bahan_id', '=', 'bahans.id')
                    ->select(
                        'barang_masuks.invoice',
                        'barang_masuks.tanggal_terima',
                        'barang_masuks.penerima',
                        'pengadaans.kode_pengadaan',
                        'bahans.nama_bahan',
                        'pengadaans_details.qty_konfirmasi',
                        'barang_masuks.bukti_barang'
                    )
                    ->whereBetween('barang_masuks.tanggal_terima', [$dariTanggal, $sampaiTanggal])
                    ->orderBy('barang_masuks.tanggal_terima', 'asc')
                    ->get();

            case 'produksi':
                return DB::table('produksis')
                    ->join('produksi_details', 'produksis.id_produksi', '=', 'produksi_details.produksi_id')
                    ->join('bahans', 'produksi_details.bahan_id', '=', 'bahans.id')
                    ->leftJoin('produk_jadis', 'produksis.produk_jadi_id', '=', 'produk_jadis.id')
                    ->select(
                        'produksis.kode_produksi',
                        'produksis.tanggal_produksi',
                        'produksis.hasil_produksi',
                        'produk_jadis.satuan as satuan_produk',
                        'bahans.nama_bahan',
                        'bahans.satuan_bahan',
                        'produksi_details.qty_dipakai',
                        'produksis.catatan'
                    )
                    ->where('produksis.status', 'Terverifikasi')
                    ->whereBetween('produksis.tanggal_produksi', [$dariTanggal, $sampaiTanggal])
                    ->orderBy('produksis.tanggal_produksi', 'asc')
                    ->get();

            case 'stok':
                $bahans = \App\Models\bahans::all();
                $laporanStok = [];

                $bulanAwalFilter = Carbon::parse($dariTanggal)->format('Y-m');

                foreach ($bahans as $bahan) {
                    $bulanLalu = Carbon::parse($dariTanggal)->subMonth()->format('Y-m');
                    $stokAwalBulan = StokHistoryBulanan::where('bahan_id', $bahan->id)
                        ->where('bulan_tahun', $bulanLalu)
                        ->value('stok_akhir_fisik') ?? 0;

                    $masukSebelumnya = DB::table('pengadaans_details')
                        ->join('barang_masuks', 'pengadaans_details.pengadaan_id', '=', 'barang_masuks.id_pengadaan')
                        ->where('pengadaans_details.bahan_id', $bahan->id)
                        ->where('pengadaans_details.is_approved', 1)
                        ->whereBetween('barang_masuks.tanggal_terima', [
                            Carbon::parse($dariTanggal)->startOfMonth()->toDateString(), 
                            Carbon::parse($dariTanggal)->subDay()->toDateString()
                        ])
                        ->sum(DB::raw('COALESCE(pengadaans_details.qty_konfirmasi, pengadaans_details.qty_permintaan, 0)'));

                    $keluarSebelumnya = DB::table('produksi_details')
                        ->join('produksis', 'produksi_details.produksi_id', '=', 'produksis.id_produksi')
                        ->where('produksi_details.bahan_id', $bahan->id)
                        ->whereIn('produksis.status', ['Disetujui Gudang', 'Terverifikasi', 'Disetujui'])
                        ->whereBetween('produksis.tanggal_produksi', [
                            Carbon::parse($dariTanggal)->startOfMonth()->toDateString(), 
                            Carbon::parse($dariTanggal)->subDay()->toDateString()
                        ])
                        ->sum('produksi_details.qty_dipakai');

                    $realStokAwal = ($stokAwalBulan + $masukSebelumnya) - $keluarSebelumnya;

                    $masukPeriode = DB::table('pengadaans_details')
                        ->join('barang_masuks', 'pengadaans_details.pengadaan_id', '=', 'barang_masuks.id_pengadaan')
                        ->where('pengadaans_details.bahan_id', $bahan->id)
                        ->where('pengadaans_details.is_approved', 1)
                        ->whereBetween('barang_masuks.tanggal_terima', [$dariTanggal, $sampaiTanggal])
                        ->sum(DB::raw('COALESCE(pengadaans_details.qty_konfirmasi, pengadaans_details.qty_permintaan, 0)'));

                    $keluarPeriode = DB::table('produksi_details')
                        ->join('produksis', 'produksi_details.produksi_id', '=', 'produksis.id_produksi')
                        ->where('produksi_details.bahan_id', $bahan->id)
                        ->whereIn('produksis.status', ['Disetujui Gudang', 'Terverifikasi', 'Disetujui'])
                        ->whereBetween('produksis.tanggal_produksi', [$dariTanggal, $sampaiTanggal])
                        ->sum('produksi_details.qty_dipakai');

                    $realStokAkhir = ($realStokAwal + $masukPeriode) - $keluarPeriode;

                    $laporanStok[] = (object)[
                        'nama_bahan'   => $bahan->nama_bahan,
                        'satuan_bahan' => $bahan->satuan_bahan,
                        'stok_awal'    => $realStokAwal,
                        'barang_masuk' => $masukPeriode,
                        'produksi'     => $keluarPeriode,
                        'stok_akhir'   => $realStokAkhir
                    ];
                }

                return collect($laporanStok);

            case 'stok_barang_jadi':
                $produkList = ProdukJadi::all();
                $laporanStokBarangJadi = [];

                foreach ($produkList as $produk) {
                    $konversi = ($produk->konversi_kg && $produk->konversi_kg > 0) ? (float)$produk->konversi_kg : 1.0;

                    $produksiAwal = DB::table('produksis')
                        ->where('produk_jadi_id', $produk->id)
                        ->whereIn('status', ['Disetujui Gudang', 'Terverifikasi', 'Disetujui'])
                        ->where('tanggal_produksi', '<', $dariTanggal)
                        ->sum('hasil_produksi');

                    $pengeluaranAwal = DB::table('pengeluaran_barang_jadis')
                        ->where('produk_jadi_id', $produk->id)
                        ->whereIn('status', ['Disetujui / Faktur Diterbitkan', 'Selesai / Barang Terkirim'])
                        ->where('tanggal_keluar', '<', $dariTanggal)
                        ->sum('qty_keluar');

                    $stokAwal = $produksiAwal - $pengeluaranAwal;

                    $produksiPeriode = DB::table('produksis')
                        ->where('produk_jadi_id', $produk->id)
                        ->whereIn('status', ['Disetujui Gudang', 'Terverifikasi', 'Disetujui'])
                        ->whereBetween('tanggal_produksi', [$dariTanggal, $sampaiTanggal])
                        ->sum('hasil_produksi');

                    $pengeluaranPeriode = DB::table('pengeluaran_barang_jadis')
                        ->where('produk_jadi_id', $produk->id)
                        ->whereIn('status', ['Disetujui / Faktur Diterbitkan', 'Selesai / Barang Terkirim'])
                        ->whereBetween('tanggal_keluar', [$dariTanggal, $sampaiTanggal])
                        ->sum('qty_keluar');

                    $stokAkhir = ($stokAwal + $produksiPeriode) - $pengeluaranPeriode;

                    $laporanStokBarangJadi[] = (object)[
                        'nama_produk'    => $produk->nama_produk,
                        'satuan'         => $produk->satuan,
                        'konversi_kg'    => $konversi,
                        'produksi'       => $produksiPeriode,
                        'produksi_kg'    => $produksiPeriode * $konversi,
                        'pengeluaran'    => $pengeluaranPeriode,
                        'pengeluaran_kg' => $pengeluaranPeriode * $konversi,
                        'stok_akhir'     => $stokAkhir,
                        'stok_akhir_kg'  => $stokAkhir * $konversi,
                    ];
                }

                return collect($laporanStokBarangJadi);

            case 'pengeluaran':
                return DB::table('pengeluaran_barang_jadis')
                    ->join('produk_jadis', 'pengeluaran_barang_jadis.produk_jadi_id', '=', 'produk_jadis.id')
                    ->select(
                        'pengeluaran_barang_jadis.no_faktur_penjualan',
                        'pengeluaran_barang_jadis.tanggal_keluar',
                        'pengeluaran_barang_jadis.nama_client',
                        'produk_jadis.nama_produk as nama_produk_jadi',
                        'produk_jadis.harga_satuan as produk_harga_satuan',
                        'pengeluaran_barang_jadis.harga_satuan',
                        'pengeluaran_barang_jadis.total_harga',
                        'pengeluaran_barang_jadis.qty_keluar',
                        'pengeluaran_barang_jadis.satuan',
                        'pengeluaran_barang_jadis.status as status_transaksi',
                        'pengeluaran_barang_jadis.petugas'
                    )
                    ->whereBetween('pengeluaran_barang_jadis.tanggal_keluar', [$dariTanggal, $sampaiTanggal])
                    ->orderBy('pengeluaran_barang_jadis.tanggal_keluar', 'asc')
                    ->get();

            default:
                return collect([]);
        }
    }
}