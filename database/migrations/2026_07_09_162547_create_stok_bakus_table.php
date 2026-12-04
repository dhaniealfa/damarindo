<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('stok_baku', function (Blueprint $table) {
            $table->id('id_stok');
            $table->unsignedBigInteger('bahan_id')->unique(); 
            $table->integer('stok_awal_bulan')->default(0);
            $table->integer('total_masuk_bulan_ini')->default(0);
            $table->integer('total_produksi_bulan_ini')->default(0);
            $table->integer('stok_akhir')->default(0); // Nilai riil/live saat ini
            $table->timestamps();

            // Foreign key mengikat ke tabel bahans
            $table->foreign('bahan_id')->references('id')->on('bahans')->onDelete('cascade');
        });
    }

    public function down()
    {
        Schema::dropIfExists('stok_baku');
    }
};