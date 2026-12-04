<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('produk_jadis', function (Blueprint $table) {
            $table->decimal('harga_satuan', 15, 2)->default(0)->after('konversi_kg');
        });

        Schema::table('pengeluaran_barang_jadis', function (Blueprint $table) {
            $table->decimal('harga_satuan', 15, 2)->default(0)->after('qty_keluar');
            $table->decimal('total_harga', 15, 2)->default(0)->after('harga_satuan');
        });
    }

    public function down(): void
    {
        Schema::table('produk_jadis', function (Blueprint $table) {
            $table->dropColumn('harga_satuan');
        });

        Schema::table('pengeluaran_barang_jadis', function (Blueprint $table) {
            $table->dropColumn(['harga_satuan', 'total_harga']);
        });
    }
};