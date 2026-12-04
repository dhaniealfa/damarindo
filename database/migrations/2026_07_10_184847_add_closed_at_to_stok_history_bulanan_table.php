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
        Schema::table('stok_history_bulanan', function (Blueprint $table) {
            // Menambahkan kolom closed_at setelah kolom selisih_opname
            // Menggunakan tipe date atau timestamp, dibuat nullable agar aman jika ada data lama
            $table->date('closed_at')->nullable()->after('selisih_opname');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('stok_history_bulanan', function (Blueprint $table) {
            // Hapus kolom closed_at jika migration di-rollback
            $table->dropColumn('closed_at');
        });
    }
};