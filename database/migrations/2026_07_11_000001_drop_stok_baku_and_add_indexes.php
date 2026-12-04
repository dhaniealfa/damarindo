<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Drop the deprecated stok_baku table if it exists
        if (Schema::hasTable('stok_baku')) {
            Schema::drop('stok_baku');
        }

        // Add indexes to stok_history_bulanan for faster lookups
        Schema::table('stok_history_bulanan', function (Blueprint $table) {
            $table->index(['bulan_tahun', 'bahan_id'], 'idx_stok_history_bulanan_bulan_bahan');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Recreate stok_baku table (basic structure) for rollback purposes
        Schema::create('stok_baku', function (Blueprint $table) {
            $table->bigIncrements('id_stok');
            $table->unsignedBigInteger('bahan_id');
            $table->integer('stok_awal_bulan')->default(0);
            $table->integer('total_masuk_bulan_ini')->default(0);
            $table->integer('total_produksi_bulan_ini')->default(0);
            $table->integer('stok_akhir')->default(0);
            $table->timestamps();
        });

        // Remove the index added in up()
        Schema::table('stok_history_bulanan', function (Blueprint $table) {
            $table->dropIndex('idx_stok_history_bulanan_bulan_bahan');
        });
    }
};
