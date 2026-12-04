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
        Schema::create('pengadaans', function (Blueprint $table) {
            $table->id('id_pengadaan');
            $table->string('kode_pengadaan', 50)->unique(); // Contoh: PGD-202607-0001
            
            // Relasi ke tabel suppliers (Gunakan tipe data & nama kolom yang sama dengan primary key suppliers lu)
            // Asumsi nama tabelnya 'suppliers'. Jika nama tabel lu berbeda, sesuaikan di constrained()
            $table->foreignId('supplier_id')->constrained('suppliers', 'id_supplier')->onDelete('cascade');
            
            // Relasi ke tabel users (Siapa staff yang membuat pengadaan ini)
            $table->foreignId('user_id')->constrained('users', 'id')->onDelete('cascade');

            $table->date('tanggal_pengajuan');
            
            // Kolom Status Siklus Pengadaan
            // Menggunakan enum agar pilihan statusnya konsisten dan aman
            $table->enum('status_pengadaan', ['Draft', 'PR Generated', 'Sent', 'Confirmed', 'Review Manajer', 'Selesai', 'Dibatalkan'])
                  ->default('Draft');
            
            // Kolom Status Persetujuan Manajer
            $table->enum('status_manajer', ['Menunggu', 'Disetujui', 'Ditolak'])->default('Menunggu');
            
            // Catatan dari manajer jika sewaktu-waktu pengadaan ditolak/direview
            $table->text('catatan_manajer')->nullable();
            $table->string('file_pr')->nullable();
            $table->string('file_po')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pengadaans');
    }
};