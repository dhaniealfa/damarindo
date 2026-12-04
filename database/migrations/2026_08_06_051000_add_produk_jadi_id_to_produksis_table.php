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
        Schema::table('produksis', function (Blueprint $table) {
            $table->foreignId('produk_jadi_id')
                  ->nullable()
                  ->after('id_produksi')
                  ->constrained('produk_jadis')
                  ->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('produksis', function (Blueprint $table) {
            $table->dropForeign(['produk_jadi_id']);
            $table->dropColumn('produk_jadi_id');
        });
    }
};
