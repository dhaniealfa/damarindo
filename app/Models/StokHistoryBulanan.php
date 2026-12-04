<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StokHistoryBulanan extends Model
{
    use HasFactory;

    // Mendefinisikan nama tabel secara eksplisit
    protected $table = 'stok_history_bulanan';

    protected $primaryKey = 'id_history';

    protected $fillable = [
        'bulan_tahun', // Menyimpan periode seperti '2026-07'
        'bahan_id',
        'stok_awal',
        'total_masuk',
        'total_produksi',
        'stok_akhir_sistem',
        'stok_akhir_fisik', // Kunci baru hasil input stock opname gudang
        'selisih_opname',   // Kunci baru hasil hitungan fisik - sistem
        'closed_at',
        'file_pdf_path'     // Kunci baru untuk menyimpan path arsip PDF
    ];

    /**
     * Relasi ke model bahans
     */
    public function bahan()
    {
        return $this->belongsTo(bahans::class, 'bahan_id', 'id');
    }
}