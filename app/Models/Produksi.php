<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Produksi extends Model
{
    use HasFactory;

    // Tentukan primary key yang custom
    protected $primaryKey = 'id_produksi';

    // Daftarkan kolom yang boleh diisi mass-assignment
    protected $fillable = [
        'kode_produksi',
        'tanggal_produksi',
        'hasil_produksi',
        'catatan',
        'produk_jadi_id',
        'status',
        'approved_by',
        'approved_at',
        'verified_by',
        'verified_at',
    ];

    /**
     * Relasi ke user gudang yang menyetujui (Belongs To)
     */
    public function approvedBy()
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    /**
     * Relasi ke user manajer yang memverifikasi final (Belongs To)
     */
    public function verifiedBy()
    {
        return $this->belongsTo(User::class, 'verified_by');
    }

    /**
     * Relasi ke table produk_jadis (Belongs To)
     */
    public function produkJadi()
    {
        return $this->belongsTo(ProdukJadi::class, 'produk_jadi_id');
    }

    /**
     * Relasi ke table produksi_details (One to Many)
     * Satu data produksi memiliki banyak detail bahan baku
     */
    public function details()
    {
        return $this->hasMany(ProduksiDetail::class, 'produksi_id', 'id_produksi');
    }

    /**
     * Auto-generate Kode Produksi (Format: PRD-{Tahun}{Bulan}-{3 digit urutan}, contoh: PRD-202607-001)
     * Urutan angka di-reset ke 001 setiap pergantian BULAN.
     */
    public static function generateKodeProduksi(?string $tanggal = null): string
    {
        $bulanTahun = $tanggal ? date('Ym', strtotime($tanggal)) : date('Ym');
        $prefix = "PRD-{$bulanTahun}-";

        $latest = self::where('kode_produksi', 'LIKE', "{$prefix}%")
            ->orderByRaw("CAST(SUBSTRING(kode_produksi, 12) AS UNSIGNED) DESC")
            ->first();

        $nextNumber = 1;
        if ($latest && preg_match('/^PRD-\d{6}-(\d+)$/', $latest->kode_produksi, $matches)) {
            $nextNumber = intval($matches[1]) + 1;
        } else {
            $nextNumber = self::where('kode_produksi', 'LIKE', "{$prefix}%")->count() + 1;
        }

        do {
            $kode = $prefix . str_pad($nextNumber, 3, '0', STR_PAD_LEFT);
            $exists = self::where('kode_produksi', $kode)->exists();
            if ($exists) {
                $nextNumber++;
            }
        } while ($exists);

        return $kode;
    }
}