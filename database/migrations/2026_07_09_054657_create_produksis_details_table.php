<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('produksi_details', function (Blueprint $table) {
            $table->id('id_produksi_detail');
            
            // Relasi ke table produksis
            $table->foreignId('produksi_id')
                  ->constrained('produksis', 'id_produksi')
                  ->onDelete('cascade');

            // Relasi ke table bahans (sesuaikan dengan nama table master bahan lu, misal: 'bahans' dan PK: 'id_bahan')
            $table->foreignId('bahan_id')
                  ->constrained('bahans', 'id')
                  ->onDelete('cascade');

            $table->decimal('qty_dipakai', 15, 2);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('produksi_details');
    }
};