<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('pengadaans_details', function (Blueprint $table) {
            // Menambahkan kolom harga_satuan_pengadaan setelah kolom qty_permintaan
            // Gunakan integer jika harga selalu bulat, atau decimal jika ada koma
            $table->integer('harga_satuan_pengadaan')->default(0)->after('qty_permintaan');
        });
    }

    public function down(): void
    {
        Schema::table('pengadaans_details', function (Blueprint $table) {
            $table->dropColumn('harga_satuan_pengadaan');
        });
    }
};