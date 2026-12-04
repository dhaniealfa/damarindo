<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory; 
use Illuminate\Database\Eloquent\Model;

class Supplier extends Model
{
    use HasFactory; 

    protected $primaryKey = 'id_supplier';
    protected $fillable = [
        'kode_supplier', 
        'nama_supplier', 
        'no_hp', 
        'email_supplier',
        'alamat', 
        'keterangan'];

    // Relasi ke detail bahan supplier
    public function detailBahan()
    {
        return $this->hasMany(SupplierBahan::class, 'supplier_id', 'id_supplier');
    }

    /**
     * Auto-generate Kode Supplier (Format: SUP-{3 digit urutan}, contoh: SUP-001)
     */
    public static function generateKodeSupplier(): string
    {
        $latest = self::where('kode_supplier', 'LIKE', 'SUP-%')
            ->orderByRaw('CAST(SUBSTRING(kode_supplier, 5) AS UNSIGNED) DESC')
            ->first();

        $nextNumber = 1;
        if ($latest && preg_match('/^SUP-(\d+)$/', $latest->kode_supplier, $matches)) {
            $nextNumber = intval($matches[1]) + 1;
        } else {
            $nextNumber = self::count() + 1;
        }

        do {
            $kode = 'SUP-' . str_pad($nextNumber, 3, '0', STR_PAD_LEFT);
            $exists = self::where('kode_supplier', $kode)->exists();
            if ($exists) {
                $nextNumber++;
            }
        } while ($exists);

        return $kode;
    }
}