<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PengadaanDetail extends Model
{
    use HasFactory;

    protected $table = 'pengadaans_details';
    protected $primaryKey = 'id_pengadaan_detail';

    protected $fillable = [
        'pengadaan_id', // Sesuaikan jika lu pakai 'pengadaan_id' saat migrasi ulang tadi
        'bahan_id',     // Sesuaikan jika lu pakai 'bahan_id'
        'qty_permintaan',
        'harga_satuan_pengadaan',
        'qty_konfirmasi',
        'status_item', // Menunggu, Tersedia, Sebagian, Kosong
        'is_approved', // 1 atau 0
        'keterangan'
    ];

    /**
     * RELASI: Detail Item -> BelongsTo -> Pengadaan (Header)
     */
    public function pengadaan()
    {
        return $this->belongsTo(Pengadaan::class, 'pengadaan_id', 'id_pengadaan');
    }

    /**
     * RELASI: Detail Item -> BelongsTo -> Bahan
     * Mengetahui nama bahan baku spesifik dari baris detail ini
     */
    public function bahan()
    {
        // Asumsi model Bahan Baku lu namanya 'Bahan'. Sesuaikan nama foreign key-nya.
        return $this->belongsTo(bahans::class, 'bahan_id', 'id');
    }
}