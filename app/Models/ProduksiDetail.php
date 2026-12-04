<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProduksiDetail extends Model
{
    use HasFactory;

    protected $primaryKey = 'id_produksi_detail';

    protected $fillable = [
        'produksi_id',
        'bahan_id',
        'qty_dipakai',
    ];

    /**
     * Relasi balik ke table produksis
     */
    public function produksi()
    {
        return $this->belongsTo(Produksi::class, 'produksi_id', 'id_produksi');
    }

    /**
     * Relasi ke table bahans untuk mengambil nama_bahan, satuan_bahan, dll
     */
    public function bahan()
    {
        // Sesuaikan 'id_bahan' jika primary key di table bahan lu berbeda
        return $this->belongsTo(bahans::class, 'bahan_id', 'id');
    }
}