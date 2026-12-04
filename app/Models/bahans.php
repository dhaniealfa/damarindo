<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class bahans extends Model
{
    use HasFactory;

    // Menentukan nama tabel secara spesifik di database
    protected $table = 'bahans';

    // Kolom yang diizinkan untuk diisi secara massal (Mass Assignment)
    protected $fillable = [
        'kode_bahan',
        'nama_bahan',
        'satuan_bahan',
        'stokmin_bahan',
        'status_bahan',
    ];

    // Mengubah tipe data kolom saat diakses di Laravel
    protected $casts = [
        'status_bahan' => 'boolean', // Otomatis konversi 1/0 jadi true/false
    ];

    /**
     * Auto-generate Kode Bahan Baku (Format: BHN-{3 digit urutan}, contoh: BHN-001)
     */
    public static function generateKodeBahan(): string
    {
        $latest = self::where('kode_bahan', 'LIKE', 'BHN-%')
            ->orderByRaw('CAST(SUBSTRING(kode_bahan, 5) AS UNSIGNED) DESC')
            ->first();

        $nextNumber = 1;
        if ($latest && preg_match('/^BHN-(\d+)$/', $latest->kode_bahan, $matches)) {
            $nextNumber = intval($matches[1]) + 1;
        } else {
            $nextNumber = self::count() + 1;
        }

        do {
            $kode = 'BHN-' . str_pad($nextNumber, 3, '0', STR_PAD_LEFT);
            $exists = self::where('kode_bahan', $kode)->exists();
            if ($exists) {
                $nextNumber++;
            }
        } while ($exists);

        return $kode;
    }



    public function pengadaanDetails()
    {
        return $this->hasMany(PengadaanDetail::class, 'bahan_id', 'id');
    }

    public function historyBulanan()
    {
        return $this->hasMany(StokHistoryBulanan::class, 'bahan_id', 'id');
    }
}