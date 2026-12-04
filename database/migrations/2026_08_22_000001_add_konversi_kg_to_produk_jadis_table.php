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
        Schema::table('produk_jadis', function (Blueprint $table) {
            if (!Schema::hasColumn('produk_jadis', 'konversi_kg')) {
                $table->decimal('konversi_kg', 10, 2)->default(1.00)->after('satuan');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('produk_jadis', function (Blueprint $table) {
            if (Schema::hasColumn('produk_jadis', 'konversi_kg')) {
                $table->dropColumn('konversi_kg');
            }
        });
    }
};
