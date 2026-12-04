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
        Schema::table('pengeluaran_barang_jadis', function (Blueprint $table) {
            if (!Schema::hasColumn('pengeluaran_barang_jadis', 'metode_pengiriman')) {
                $table->string('metode_pengiriman')->default('Pengiriman Internal (Tim Logistik Damarindo)')->after('petugas');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('pengeluaran_barang_jadis', function (Blueprint $table) {
            if (Schema::hasColumn('pengeluaran_barang_jadis', 'metode_pengiriman')) {
                $table->dropColumn('metode_pengiriman');
            }
        });
    }
};
