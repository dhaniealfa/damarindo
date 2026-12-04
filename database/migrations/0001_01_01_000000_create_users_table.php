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
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('username')->unique(); // Untuk opsi login pakai username
            $table->string('email')->unique();
            $table->string('phone_number')->nullable(); // Nomor HP karyawan
            $table->string('password');
            $table->string('role')->default('bagian_gudang'); // Hak akses: bagian_gudang, kepala_bagian_gudang, bagian_produksi, manajer_produksi, direktur_utama
            $table->tinyInteger('status')->default(1); // 1 = Aktif, 0 = Nonaktif tidak bisa login
            $table->date('employed_at')->nullable(); // Tanggal mulai bekerja
            $table->rememberToken(); // Tetap simpan untuk fitur 'Remember this device' kamu
            $table->timestamps(); // Menggantikan created_at dan updated_at otomatis
        });

        Schema::create('sessions', function (Blueprint $table) {
            $table->string('id')->primary();
            $table->foreignId('user_id')->nullable()->index();
            $table->string('ip_address', 45)->nullable();
            $table->text('user_agent')->nullable();
            $table->longText('payload');
            $table->integer('last_activity')->index();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('users');
    }
};