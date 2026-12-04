<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProdukJadi extends Model
{
    use HasFactory;

    protected $fillable = ['nama_produk', 'stok', 'satuan', 'harga_satuan', 'konversi_kg'];

    public function pengeluaran()
    {
        return $this->hasMany(PengeluaranBarangJadi::class, 'produk_jadi_id');
    }

    public function resep()
    {
        return $this->belongsToMany(bahans::class, 'resep_produk', 'produk_jadi_id', 'bahan_baku_id')
                    ->withPivot('id', 'qty_standar')
                    ->withTimestamps();
    }

    /**
     * Helper static untuk formatting angka bersih tanpa trailing zero (misal 200.00 -> 200, 200.50 -> 200,5)
     */
    public static function formatCleanNumber($value)
    {
        if ($value === null || $value === '') return '0';
        $val = (float) $value;
        $formatted = number_format($val, 2, ',', '.');
        if (strpos($formatted, ',') !== false) {
            $formatted = rtrim(rtrim($formatted, '0'), ',');
        }
        return $formatted;
    }

    /**
     * Helper terpusat untuk kalkulasi stok real-time murni:
     * Total Produksi (Disetujui Gudang / Terverifikasi) - Total Pengeluaran (Faktur / Terkirim)
     */
    public function getStokRealtime(): float
    {
        $totalMasuk = (float) \Illuminate\Support\Facades\DB::table('produksis')
            ->where('produk_jadi_id', $this->id)
            ->whereIn('status', ['Disetujui Gudang', 'Terverifikasi', 'Disetujui'])
            ->sum('hasil_produksi');

        $totalKeluar = (float) \Illuminate\Support\Facades\DB::table('pengeluaran_barang_jadis')
            ->where('produk_jadi_id', $this->id)
            ->whereIn('status', ['Disetujui / Faktur Diterbitkan', 'Selesai / Barang Terkirim'])
            ->sum('qty_keluar');

        return max(0, $totalMasuk - $totalKeluar);
    }

    /**
     * Accessor stok real-time
     */
    public function getStokRealtimeAttribute(): float
    {
        return $this->getStokRealtime();
    }

    /**
     * Accessor untuk menghitung total stok dalam Kg (stok kemasan * konversi_kg)
     */
    public function getStokKgAttribute()
    {
        return round($this->stok * ($this->konversi_kg ?? 1), 2);
    }

    /**
     * Accessor untuk format stok ganda hasil produksi masuk: 5 Drum (1.000 Kg)
     */
    public function getFormattedStokMasukAttribute()
    {
        if (isset($this->attributes['formatted_stok_masuk'])) {
            return $this->attributes['formatted_stok_masuk'];
        }

        $konversi = ($this->konversi_kg && $this->konversi_kg > 0) ? (float) $this->konversi_kg : 1.0;
        $totalMasukKemasan = (float) \Illuminate\Support\Facades\DB::table('produksis')
            ->where('produk_jadi_id', $this->id)
            ->whereIn('status', ['Disetujui Gudang', 'Terverifikasi', 'Disetujui'])
            ->sum('hasil_produksi');
        $totalMasukKg = $totalMasukKemasan * $konversi;

        $stokKemasan = self::formatCleanNumber($totalMasukKemasan);
        $stokKg = self::formatCleanNumber($totalMasukKg);
        return "{$stokKemasan} {$this->satuan} ({$stokKg} Kg)";
    }

    /**
     * Accessor untuk format stok ganda: 2 Drum (400 Kg)
     */
    public function getFormattedStokAkhirAttribute()
    {
        $stokKemasan = self::formatCleanNumber($this->stok);
        $stokKg = self::formatCleanNumber($this->stok_kg);
        return "{$stokKemasan} {$this->satuan} ({$stokKg} Kg)";
    }
}