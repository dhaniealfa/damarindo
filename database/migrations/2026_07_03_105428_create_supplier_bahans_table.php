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
    Schema::create('supplier_bahans', function (Blueprint $table) {
        $table->id('id_detail');
        
        // Mengunci relasi ke id_supplier di tabel suppliers
        $table->foreignId('supplier_id')->constrained('suppliers', 'id_supplier')->onDelete('cascade');
        
        // Mengunci relasi ke id_bahan di tabel bahans
        $table->foreignId('bahan_id')->constrained('bahans', 'id')->onDelete('cascade');
        
        $table->decimal('harga_supplier', 12, 2);
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('supplier_bahans');
    }
};
