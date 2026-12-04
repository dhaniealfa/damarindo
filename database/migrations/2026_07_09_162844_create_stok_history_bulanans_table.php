<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('stok_history_bulanan', function (Blueprint $table) {
            $table->id('id_history');
            $table->string('bulan_tahun', 7); // Format: YYYY-MM (Contoh: "2026-07")
            $table->unsignedBigInteger('bahan_id');
            $table->integer('stok_awal');
            $table->integer('total_masuk');
            $table->integer('total_produksi');
            $table->integer('stok_akhir_sistem');
            $table->integer('stok_akhir_fisik')->nullable(); // Diisi saat opname
            $table->integer('selisih_opname')->default(0);
            $table->string('file_pdf_path')->nullable();
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('stok_history_bulanan');
    }
};