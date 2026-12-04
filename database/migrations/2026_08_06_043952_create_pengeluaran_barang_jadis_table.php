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
        Schema::create('pengeluaran_barang_jadis', function (Blueprint $table) {
            $table->id();
            $table->string('no_faktur_penjualan')->unique();
            $table->date('tanggal_keluar');
            $table->string('nama_client');
            $table->foreignId('produk_jadi_id')->constrained('produk_jadis')->onDelete('cascade');
            $table->integer('qty_keluar');
            $table->string('satuan');
            $table->enum('status_transaksi', ['Menunggu Pengecekan', 'Proses Pengiriman', 'Selesai / Terkirim', 'Dibatalkan'])->default('Menunggu Pengecekan');
            $table->string('petugas')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pengeluaran_barang_jadis');
    }
};
