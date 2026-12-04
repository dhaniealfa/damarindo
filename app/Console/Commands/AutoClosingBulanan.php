<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use App\Models\bahans;
use App\Models\StokHistoryBulanan;

class AutoClosingBulanan extends Command
{
    // Nama command yang akan dipanggil sistem
    protected $signature = 'stok:auto-closing';
    protected $description = 'Otomatis melakukan closing stok bahan baku di akhir bulan jika staff lupa';

    public function handle()
    {
        $bulanSekarang = date('Y-m');

        // Cek apakah staff sudah melakukan closing manual bulan ini?
        $sudahClosing = StokHistoryBulanan::where('bulan_tahun', $bulanSekarang)->exists();
        
        // Jika sudah diclose manual, batalkan auto-closing agar tidak double
        if ($sudahClosing) {
            $this->info('Bulan ini sudah diclose manual oleh staff.');
            return 0;
        }

        $startOfMonth = now()->startOfMonth()->toDateString();
        $endOfMonth = now()->endOfMonth()->toDateString();

        $bahans = bahans::with(['stok'])->get();

        foreach ($bahans as $bahan) {
            $stokAwal = $bahan->stok->stok_awal_bulan ?? 0;

            // Hitung akumulasi masuk & pakai (Sama seperti rumus controller lu)
            $totalMasuk = DB::table('pengadaans_details')
                ->join('barang_masuks', 'pengadaans_details.pengadaan_id', '=', 'barang_masuks.id_pengadaan')
                ->where('pengadaans_details.bahan_id', $bahan->id)
                ->where('pengadaans_details.is_approved', 1)
                ->whereBetween('barang_masuks.tanggal_terima', [$startOfMonth, $endOfMonth])
                ->sum(DB::raw('COALESCE(pengadaans_details.qty_konfirmasi, pengadaans_details.qty_permintaan, 0)'));

            $totalProduksi = DB::table('produksi_details')
                ->join('produksis', 'produksi_details.produksi_id', '=', 'produksis.id_produksi')
                ->where('produksi_details.bahan_id', $bahan->id)
                ->whereBetween('produksis.tanggal_produksi', [$startOfMonth, $endOfMonth])
                ->sum('produksi_details.qty_dipakai');

            $stokSistem = ($stokAwal + $totalMasuk) - $totalProduksi;

            // Karena AUTO-CLOSE, kita asumsikan stok fisik sama dengan stok sistem
            $stokFisikOtomatis = $stokSistem; 
            $selisih = 0;

            // 1. Simpan ke History Record
            StokHistoryBulanan::create([
                'bahan_id'          => $bahan->id,
                'bulan_tahun'       => $bulanSekarang,
                'stok_awal'         => $stokAwal,
                'total_masuk'       => $totalMasuk,
                'total_produksi'    => $totalProduksi,
                'stok_akhir_sistem' => $stokSistem,
                'stok_akhir_fisik'  => $stokFisikOtomatis,
                'selisih_opname'    => $selisih,
                'closed_at'         => now()
            ]);

            // 2. Estafet perbarui stok_baku untuk menyambut bulan baru
            DB::table('stok_baku')->updateOrInsert(
                ['bahan_id' => $bahan->id],
                [
                    'stok_awal_bulan'           => $stokFisikOtomatis,
                    'total_masuk_bulan_ini'     => 0,
                    'total_produksi_bulan_ini'  => 0,
                    'updated_at'                => now()
                ]
            );
        }

        $this->info('Auto closing bulanan berhasil dijalankan!');
        return 0;
    }
}