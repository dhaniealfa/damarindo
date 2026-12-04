<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SupplierBahan extends Model
{
    use HasFactory;

    protected $table = 'supplier_bahans';
    protected $primaryKey = 'id_detail';
    protected $fillable = ['supplier_id', 'bahan_id', 'harga_supplier'];

    // Relasi balik ke data Bahan
    public function bahan()
    {
        // PERBAIKAN AMAN: Panggil 'bahans::class' (sesuai model lu) dan tembak kolom 'id'
        return $this->belongsTo(bahans::class, 'bahan_id', 'id');
    }

    // Relasi balik ke data Supplier
    public function supplier()
    {
        return $this->belongsTo(Supplier::class, 'supplier_id', 'id_supplier');
    }
}