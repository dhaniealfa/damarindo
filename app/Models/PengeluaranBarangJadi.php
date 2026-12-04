<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PengeluaranBarangJadi extends Model
{
    use HasFactory;

    protected $fillable = [
        'no_faktur_penjualan',
        'tanggal_keluar',
        'nama_client',
        'produk_jadi_id',
        'qty_keluar',
        'satuan',
        'harga_satuan',
        'total_harga',
        'status',
        'petugas',
        'file_faktur_pdf',
        'metode_pengiriman'
    ];

    public function produkJadi()
    {
        return $this->belongsTo(ProdukJadi::class, 'produk_jadi_id');
    }

    /**
     * Auto-generate No Faktur Penjualan (Format: FK-{Tahun}{Bulan}{Tanggal}-{4 digit urutan}, contoh: FK-20260822-0002)
     * Urutan angka di-reset ke 0001 setiap pergantian TANGGAL.
     */
    public static function generateNoFaktur(?string $tanggal = null): string
    {
        $tgl = $tanggal ? date('Ymd', strtotime($tanggal)) : date('Ymd');
        $prefix = "FK-{$tgl}-";

        $latest = self::where('no_faktur_penjualan', 'LIKE', "{$prefix}%")
            ->orderByRaw("CAST(SUBSTRING(no_faktur_penjualan, 13) AS UNSIGNED) DESC")
            ->first();

        $nextNumber = 1;
        if ($latest && preg_match('/^FK-\d{8}-(\d+)$/', $latest->no_faktur_penjualan, $matches)) {
            $nextNumber = intval($matches[1]) + 1;
        } else {
            $nextNumber = self::where('no_faktur_penjualan', 'LIKE', "{$prefix}%")->count() + 1;
        }

        do {
            $kode = $prefix . str_pad($nextNumber, 4, '0', STR_PAD_LEFT);
            $exists = self::where('no_faktur_penjualan', $kode)->exists();
            if ($exists) {
                $nextNumber++;
            }
        } while ($exists);

        return $kode;
    }
}