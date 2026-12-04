<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('suppliers', function (Blueprint $blueprint) {
            // Menambahkan kolom email_supplier setelah no_hp
            $blueprint->string('email_supplier')->nullable()->after('no_hp');
        });
    }

    public function down(): void
    {
        Schema::table('suppliers', function (Blueprint $blueprint) {
            // Menghapus kolom jika migration di-rollback
            $blueprint->dropColumn('email_supplier');
        });
    }
};
