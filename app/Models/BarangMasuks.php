<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BarangMasuks extends Model
{
    use HasFactory;

    protected $table = 'barang_masuks';
    protected $primaryKey = 'id_barang_masuk';

    protected $fillable = [
        'id_pengadaan', 
        'tanggal_terima',     
        'invoice',
        'bukti_barang',
        'penerima',
        'catatan'
    ];

    /**
     * RELASI: BarangMasuk ini dimiliki oleh (Belongs To) satu Pengadaan.
     * Menggunakan foreign key 'id_pengadaan' dan owner key 'id_pengadaan'.
     */
    public function pengadaan()
    {
        return $this->belongsTo(Pengadaan::class, 'id_pengadaan', 'id_pengadaan');
    }

}