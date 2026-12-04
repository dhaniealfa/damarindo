<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pengadaan extends Model
{
    use HasFactory;

    // Nama tabel di database sesuai gambar 
    protected $table = 'pengadaans';

    // Kolom primary key di database sesuai gambar 
    protected $primaryKey = 'id_pengadaan';

    // Daftarkan semua kolom termasuk kode_pengadaan agar bisa di-generate otomatis
    protected $fillable = [
        'kode_pengadaan',
        'supplier_id',
        'user_id',
        'tanggal_pengajuan',
        'status_pengadaan', // Draft, PR_Generated, Sent, Confirmed, dll.
        'status_manajer',   // Menunggu, Disetujui, Ditolak
        'catatan_manajer',
        'file_pr',
        'file_po'
    ];

    public function barangMasuk()
    {
        // Parameter ke-2 adalah foreign key di tabel dt_barang_masuk (id_pengadaan)
        // Parameter ke-3 adalah local key di tabel pengadaans (id_pengadaan)
        return $this->hasOne(BarangMasuks::class, 'id_pengadaan', 'id_pengadaan');
    }

    /**
     * RELASI: Pengadaan -> BelongsTo -> Supplier
     * Menghubungkan pengadaan dengan data supplier terkait
     */
    public function supplier()
    {
        // Parameter ke-2 adalah foreign key di tabel pengadaans (supplier_id)
        // Pastikan nama model Supplier lu adalah 'Supplier'
        return $this->belongsTo(Supplier::class, 'supplier_id', 'id_supplier');
    }

    /**
     * RELASI: Pengadaan -> BelongsTo -> User (Staff Pembuat)
     */
    public function user()
    {
        // Parameter ke-2 adalah foreign key di tabel pengadaans (user_id)
        return $this->belongsTo(User::class, 'user_id', 'id');
    }

    /**
     * RELASI: Pengadaan -> HasMany -> PengadaanDetail (Item Bahan Baku)
     * Satu nota pengadaan punya banyak item bahan baku yang dipesan
     */
    public function details()
    {
        // Menghubungkan ke model detail anak dengan foreign key 'pengadaan_id' 
        // dan local key 'id_pengadaan' milik tabel master ini
        return $this->hasMany(PengadaanDetail::class, 'pengadaan_id', 'id_pengadaan');
    }
}