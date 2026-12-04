<?php

namespace App\Providers;

use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        /* =========================================================================
           1. ROLE GATES
           ========================================================================= */
        Gate::define('is-bagian-gudang', function ($user) {
            return $user->role === 'bagian_gudang';
        });

        Gate::define('is-kepala-bagian-gudang', function ($user) {
            return $user->role === 'kepala_bagian_gudang';
        });

        Gate::define('is-bagian-produksi', function ($user) {
            return $user->role === 'bagian_produksi';
        });

        Gate::define('is-manajer-produksi', function ($user) {
            return $user->role === 'manajer_produksi';
        });

        Gate::define('is-direktur-utama', function ($user) {
            return $user->role === 'direktur_utama';
        });

        /* =========================================================================
           2. VIEW PERMISSION GATES (READ ACCESS)
           ========================================================================= */
        // Dasbor
        Gate::define('view-dashboard', function ($user) {
            return in_array($user->role, [
                'bagian_gudang', 'kepala_bagian_gudang', 'bagian_produksi', 'manajer_produksi', 'direktur_utama'
            ]);
        });

        // Pengguna (Hanya Direktur Utama)
        Gate::define('view-users', function ($user) {
            return $user->role === 'direktur_utama';
        });

        // Master Bahan & Pemasok (Semua 5 Role dapat melihat)
        Gate::define('view-bahan', function ($user) {
            return in_array($user->role, [
                'bagian_gudang', 'kepala_bagian_gudang', 'bagian_produksi', 'manajer_produksi', 'direktur_utama'
            ]);
        });

        Gate::define('view-supplier', function ($user) {
            return in_array($user->role, [
                'bagian_gudang', 'kepala_bagian_gudang', 'bagian_produksi', 'manajer_produksi', 'direktur_utama'
            ]);
        });

        // Stok Real-time (Bahan Baku & Barang Jadi dapat dipantau seluruh 5 Role)
        Gate::define('view-stok-bahan', function ($user) {
            return in_array($user->role, [
                'bagian_gudang', 'kepala_bagian_gudang', 'bagian_produksi', 'manajer_produksi', 'direktur_utama'
            ]);
        });

        Gate::define('view-stok-barang-jadi', function ($user) {
            return in_array($user->role, [
                'bagian_gudang', 'kepala_bagian_gudang', 'bagian_produksi', 'manajer_produksi', 'direktur_utama'
            ]);
        });

        // Pengadaan Bahan Baku (Staf Gudang, Kepala Gudang, Direktur Utama)
        Gate::define('view-pengadaan', function ($user) {
            return in_array($user->role, [
                'bagian_gudang', 'kepala_bagian_gudang', 'direktur_utama'
            ]);
        });

        // Logistik Barang Masuk (Staf Gudang, Kepala Gudang, Direktur Utama)
        Gate::define('view-barang-masuk', function ($user) {
            return in_array($user->role, [
                'bagian_gudang', 'kepala_bagian_gudang', 'direktur_utama'
            ]);
        });

        // Produksi Barang Jadi (Staf Produksi, Manajer Produksi, Direktur Utama)
        Gate::define('view-produksi', function ($user) {
            return in_array($user->role, [
                'bagian_produksi', 'manajer_produksi', 'direktur_utama'
            ]);
        });

        // Pengeluaran Barang Jadi / Penjualan (Staf Gudang, Manajer Produksi, Direktur Utama)
        Gate::define('view-pengeluaran', function ($user) {
            return in_array($user->role, [
                'bagian_gudang', 'manajer_produksi', 'direktur_utama'
            ]);
        });

        // Pusat Cetak Laporan (Manajer Produksi & Direktur Utama)
        Gate::define('access-laporan', function ($user) {
            return in_array($user->role, [
                'manajer_produksi', 'direktur_utama'
            ]);
        });

        /* =========================================================================
           3. ACTION / MUTATION PERMISSION GATES (WRITE, TRANSACTIONS & APPROVALS)
           ========================================================================= */
        // Manajemen Pengguna — dinonaktifkan: Direktur Utama bersifat Read-Only (Catatan 1)
        Gate::define('manage-users', function ($user) {
            return $user->role === 'direktur_utama';
        });

        // Master Bahan & Pemasok (Hanya Staf Logistik / Gudang)
        Gate::define('manage-bahan', function ($user) {
            return $user->role === 'bagian_gudang';
        });

        Gate::define('manage-supplier', function ($user) {
            return $user->role === 'bagian_gudang';
        });

        // Stok Real-time: Closing Bulanan (Hanya Kepala Bagian Gudang)
        Gate::define('closing-stok-bulanan', function ($user) {
            return $user->role === 'kepala_bagian_gudang';
        });

        // Master Barang Jadi & Resep Komposisi (Staf Produksi & Manajer Produksi)
        Gate::define('manage-master-produk', function ($user) {
            return in_array($user->role, ['bagian_produksi', 'manajer_produksi']);
        });

        Gate::define('manage-resep-produk', function ($user) {
            return in_array($user->role, ['bagian_produksi', 'manajer_produksi']);
        });

        // Sirkulasi Pengadaan Bahan Baku
        Gate::define('create-pengadaan', function ($user) {
            return $user->role === 'bagian_gudang';
        });

        Gate::define('manage-pengadaan-draft', function ($user) {
            return $user->role === 'bagian_gudang';
        });

        Gate::define('approve-pengadaan', function ($user) {
            return $user->role === 'kepala_bagian_gudang';
        });

        // Logistik Barang Masuk (Hanya Staf Logistik / Gudang)
        Gate::define('manage-barang-masuk', function ($user) {
            return $user->role === 'bagian_gudang';
        });

        // Produksi Barang Jadi
        Gate::define('create-produksi', function ($user) {
            return $user->role === 'bagian_produksi';
        });

        Gate::define('edit-produksi', function ($user) {
            return in_array($user->role, ['bagian_produksi', 'manajer_produksi']);
        });

        Gate::define('approve-produksi', function ($user) {
            return $user->role === 'manajer_produksi';
        });

        // Pengeluaran Barang Jadi
        Gate::define('create-pengeluaran', function ($user) {
            return $user->role === 'manajer_produksi';
        });

        Gate::define('edit-pengeluaran', function ($user) {
            return $user->role === 'manajer_produksi';
        });

        Gate::define('manage-faktur-pengeluaran', function ($user) {
            return $user->role === 'bagian_gudang';
        });
    }
}