<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('pengadaans_details', function (Blueprint $table) {
            $table->id('id_pengadaan_detail');
            
            // Relasi ke tabel pengadaans (Header)
            $table->foreignId('pengadaan_id')->constrained('pengadaans' , 'id_pengadaan')->onDelete('cascade');
            
            // Relasi ke tabel bahans (Mengetahui bahan apa yang dipesan)
            // Asumsi nama tabel bahan baku lu di database adalah 'bahans'
            $table->foreignId('bahan_id')->constrained('bahans', 'id')->onDelete('cascade');
            
            // Manajemen Qty & Status Item Pengadaan
            $table->decimal('qty_permintaan', 12, 2); // Qty awal yang di-input Staff (contoh: 1000.00)
            $table->decimal('qty_konfirmasi', 12, 2)->nullable(); // Qty realita hasil tektokan supplier
            
            // Kolom Status per-item bahan baku (Menunggu, Tersedia, Sebagian, Kosong)
            $table->enum('status_item', ['Menunggu', 'Tersedia', 'Sebagian', 'Kosong'])->default('Menunggu');
            
            // Kolom Checklist Persetujuan Manajer (1 = Disetujui untuk lanjut PO, 0 = Ditolak/Dicoret)
            $table->boolean('is_approved')->default(0);
            
            // Kolom Keterangan tambahan opsional per-bahan
            $table->string('keterangan')->nullable();
            
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pengadaan_details');
    }
};