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
            if (Schema::hasColumn('pengeluaran_barang_jadis', 'status_transaksi')) {
                $table->dropColumn('status_transaksi');
            }
            if (!Schema::hasColumn('pengeluaran_barang_jadis', 'status')) {
                $table->enum('status', [
                    'Menunggu Pengecekan Stok',
                    'Disetujui / Faktur Diterbitkan',
                    'Selesai / Barang Terkirim',
                    'Ditolak'
                ])->default('Menunggu Pengecekan Stok')->after('satuan');
            }
            if (!Schema::hasColumn('pengeluaran_barang_jadis', 'file_faktur_pdf')) {
                $table->string('file_faktur_pdf')->nullable()->after('status');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('pengeluaran_barang_jadis', function (Blueprint $table) {
            if (Schema::hasColumn('pengeluaran_barang_jadis', 'status')) {
                $table->dropColumn('status');
            }
            if (Schema::hasColumn('pengeluaran_barang_jadis', 'file_faktur_pdf')) {
                $table->dropColumn('file_faktur_pdf');
            }
            if (!Schema::hasColumn('pengeluaran_barang_jadis', 'status_transaksi')) {
                $table->enum('status_transaksi', ['Menunggu Pengecekan', 'Proses Pengiriman', 'Selesai / Terkirim', 'Dibatalkan'])->default('Menunggu Pengecekan')->after('satuan');
            }
        });
    }
};
