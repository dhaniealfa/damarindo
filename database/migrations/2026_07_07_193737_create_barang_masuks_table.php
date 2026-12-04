<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
    {
        Schema::create('barang_masuks', function (Blueprint $table) {
            $table->id('id_barang_masuk');
            // Foreign key ke tabel pengadaans (id_pengadaan)
            $table->unsignedBigInteger('id_pengadaan'); 
            $table->date('tanggal_terima');
            $table->string('invoice')->nullable(); // PDF/JPG/PNG
            $table->string('bukti_barang')->nullable(); // JPG/PNG
            $table->string('penerima', 100);
            $table->text('catatan')->nullable();
            $table->timestamps();

            // Constraint Foreign Key
            $table->foreign('id_pengadaan')->references('id_pengadaan')->on('pengadaans')->onDelete('cascade');
        });
    }
    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('barang_masuks');
    }
};
