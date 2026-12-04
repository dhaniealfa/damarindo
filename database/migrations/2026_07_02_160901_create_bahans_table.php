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
        Schema::create('bahans', function (Blueprint $table) {
            $table->id(); // Ini pengganti id_bahan (Auto Increment Primary Key bawaan Laravel)
            $table->string('kode_bahan', 50)->unique();
            $table->string('nama_bahan', 50);
            $table->string('satuan_bahan', 50);
            $table->string('stokmin_bahan', 255);
            $table->boolean('status_bahan')->default(1); // 1 = Aktif, 0 = Non-Aktif
            $table->timestamps(); // Mengotomatiskan created_at dan updated_at
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('bahans');
    }
};