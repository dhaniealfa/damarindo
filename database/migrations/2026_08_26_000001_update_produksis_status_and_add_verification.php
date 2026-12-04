<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // 1. Ubah tipe kolom status menjadi VARCHAR(50) untuk mendukung fleksibilitas status bertingkat
        DB::statement("ALTER TABLE produksis MODIFY COLUMN status VARCHAR(50) NOT NULL DEFAULT 'Menunggu'");

        // 2. Tambah kolom verified_by dan verified_at jika belum ada
        Schema::table('produksis', function (Blueprint $table) {
            if (!Schema::hasColumn('produksis', 'verified_by')) {
                $table->foreignId('verified_by')->nullable()->after('approved_at')->constrained('users')->onDelete('set null');
            }
            if (!Schema::hasColumn('produksis', 'verified_at')) {
                $table->timestamp('verified_at')->nullable()->after('verified_by');
            }
        });

        // 3. Migrasikan data yang sebelumnya 'Disetujui' menjadi 'Terverifikasi'
        DB::table('produksis')->where('status', 'Disetujui')->update(['status' => 'Terverifikasi']);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('produksis', function (Blueprint $table) {
            if (Schema::hasColumn('produksis', 'verified_by')) {
                $table->dropForeign(['verified_by']);
                $table->dropColumn(['verified_by', 'verified_at']);
            }
        });

        DB::statement("ALTER TABLE produksis MODIFY COLUMN status ENUM('Menunggu','Disetujui','Ditolak') NOT NULL DEFAULT 'Menunggu'");
    }
};
