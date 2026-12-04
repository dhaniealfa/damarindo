<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('produksis', function (Blueprint $table) {
            $table->id('id_produksi');
            $table->string('kode_produksi')->unique();
            $table->date('tanggal_produksi');
            $table->decimal('hasil_produksi', 15, 2); // Jumlah jadi produk (misal: 1000.00 Kg)
            $table->text('catatan')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('produksis');
    }
};