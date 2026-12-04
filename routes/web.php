<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\BahansController;
use App\Http\Controllers\SupplierController; 
use App\Http\Controllers\PengadaanController;
use App\Http\Controllers\BarangMasuksController; 
use App\Http\Controllers\ProduksiController;
use App\Http\Controllers\RealtimeStokController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\ProdukJadiController;
use App\Http\Controllers\PengeluaranBarangJadiController;

/*
|--------------------------------------------------------------------------
| Web Routes - PT Damarindo Reka Kimia
|--------------------------------------------------------------------------
*/

// Public Landing Page (Company Profile)
Route::get('/', function () {
    if (Auth::check()) {
        return redirect()->route('home');
    }
    return view('welcome');
})->name('landing');

// Route bawaan Laravel Auth (Login & Logout saja, registrasi ditutup untuk publik)
Auth::routes(['register' => false, 'reset' => false, 'verify' => false]);

// Semua route yang harus login dulu dimasukkan ke dalam grup ini
Route::middleware(['auth'])->group(function () {
    
    // Dashboard Utama
    Route::get('/home', [HomeController::class, 'index'])->name('home');
    
    /* ==========================================================================
       MODUL MASTER PENGGUNA (USERS)
       ========================================================================== */
    // Akses Lihat Data (Read-Only untuk semua role yang login)
    Route::get('/users', [UserController::class, 'index'])->name('users.index');
    Route::get('/users/{user}', [UserController::class, 'show'])->name('users.show');

    // Akses Mutasi & Cetak (Khusus Direktur Utama via Gate manage-users)
    Route::middleware(['can:manage-users'])->group(function () {
        Route::get('/users/cetak', [UserController::class, 'cetakData'])->name('users.cetak');
        Route::post('/users', [UserController::class, 'store'])->name('users.store');
        Route::put('/users/{user}', [UserController::class, 'update'])->name('users.update');
        Route::patch('/users/{user}', [UserController::class, 'update']);
        Route::delete('/users/{user}', [UserController::class, 'destroy'])->name('users.destroy');
    });
    
    // Route Cetak & CRUD Master Bahan Baku
    Route::get('/bahans/cetak', [BahansController::class, 'cetakData'])->name('bahans.cetak');
    Route::resource('bahans', BahansController::class);
    
    // Route Cetak & CRUD Master Supplier
    Route::get('/suppliers/cetak', [SupplierController::class, 'cetakData'])->name('suppliers.cetak');
    Route::resource('suppliers', SupplierController::class);

    /* ==========================================================================
       MODUL SIRKULASI PENGADAAN BAHAN BAKU
       ========================================================================== */
    Route::get('/pengadaans/cetak', [PengadaanController::class, 'cetakData'])->name('pengadaans.cetak');
    Route::resource('pengadaans', PengadaanController::class)->except(['create', 'edit']);

    // Route API Ajax untuk load bahan baku berdasarkan supplier 
    Route::get('/api/supplier/{id_supplier}/bahans', [PengadaanController::class, 'getBahanBySupplier'])->name('api.supplier.bahans');

    // STAFF FASE: Klik Tombol "Generate PR" -> Mengunci Form & Buat PDF PR
    Route::post('/pengadaans/{id}/generate-pr', [PengadaanController::class, 'generatePR'])->name('pengadaans.generatePR');

    // STAFF FASE: Klik Tombol "Sent" -> Kirim dokumen ke WA/Email Supplier
    Route::post('/pengadaans/{id}/send', [PengadaanController::class, 'sendDocument'])->name('pengadaans.send');

    // STAFF FASE: Klik Tombol "Konfirmasi Supplier" -> Simpan Realita Qty & Pindah ke Review
    Route::post('/pengadaans/{id}/konfirmasi', [PengadaanController::class, 'konfirmasiSupplier'])->name('pengadaans.konfirmasi');

    // MANAJER FASE: Checklist Setuju -> Generate PO (Status Selesai)
    Route::post('/pengadaans/{id}/approve', [PengadaanController::class, 'approveManager'])->name('pengadaans.approve');

    // MANAJER FASE: Klik Tolak -> Input Catatan Tolak (Status Dibatalkan)
    Route::post('/pengadaans/{id}/reject', [PengadaanController::class, 'rejectManager'])->name('pengadaans.reject');

    Route::get('/pengadaans/{id}/download-pr', [PengadaanController::class, 'downloadPR'])->name('pengadaans.downloadPR');
    Route::get('/pengadaans/{id}/download-po', [PengadaanController::class, 'downloadPO'])->name('pengadaans.downloadPO');


    /* ==========================================================================
       MODUL INTEGRASI LOGISTIK BARANG MASUK 
       ========================================================================== */
    Route::get('/barang-masuk/cetak', [BarangMasuksController::class, 'cetakData'])->name('barang-masuk.cetak');
    Route::get('/barang-masuk', [BarangMasuksController::class, 'index'])->name('barang-masuk.index');
    Route::post('/barang-masuk/save/{id_pengadaan}', [BarangMasuksController::class, 'storeOrUpdate'])->name('barang-masuk.save');
    Route::get('/barang-masuk/invoice/{id}', [BarangMasuksController::class, 'downloadInvoice'])->name('barang-masuk.invoice');
    Route::get('/barang-masuk/bukti/{id}', [BarangMasuksController::class, 'downloadBukti'])->name('barang-masuk.bukti');

    /* ==========================================================================
       MODUL PRODUKSI BARANG JADI
       ========================================================================== */
    Route::get('/produksi/cetak', [ProduksiController::class, 'cetakData'])->name('produksi.cetak');
    Route::resource('produksi', ProduksiController::class);
    Route::post('/produksi/{id}/approve-gudang', [ProduksiController::class, 'approveGudang'])->name('produksi.approveGudang');
    Route::post('/produksi/{id}/verify-manajer', [ProduksiController::class, 'verifyManajer'])->name('produksi.verifyManajer');
    Route::post('/produksi/{id}/approve', [ProduksiController::class, 'approveGudang'])->name('produksi.approve');
    Route::post('/produksi/{id}/reject', [ProduksiController::class, 'reject'])->name('produksi.reject');

    /* ==========================================================================
       MODUL REAL-TIME STOK & MONITORING CLOSING
       ========================================================================== */
    Route::get('/realtime-stok/cetak', [RealtimeStokController::class, 'cetakData'])->name('realtime.cetak');
    Route::get('/realtime-stok', [RealtimeStokController::class, 'index'])->name('realtime.index');
    Route::post('/realtime-stok/closing', [RealtimeStokController::class, 'closingBulanan'])->name('realtime.closing');
    Route::get('/realtime-stok/download-pdf', [RealtimeStokController::class, 'downloadPdf'])->name('realtime.downloadPdf');

    /* ==========================================================================
       MODUL CETAK LAPORAN INTEGRASI (RADIO/CHECKLIST RENTANG TANGGAL)
       ========================================================================== */
    Route::get('/laporan', [LaporanController::class, 'index'])->name('laporan.index');
    Route::get('/laporan/cetak-pdf', [LaporanController::class, 'cetakPdf'])->name('laporan.cetakPdf');
   
    /* ==========================================================================
       MODUL MASTER & STOK PRODUK JADI
       ========================================================================== */
    Route::get('/produk-jadi/cetak', [ProdukJadiController::class, 'cetakData'])->name('produk-jadi.cetak');
    Route::resource('produk-jadi', ProdukJadiController::class);
    Route::get('/api/resep-produk/{id}', [ProdukJadiController::class, 'getResepApi'])->name('api.resep-produk');
    Route::get('/produk-jadi/{id}/resep', [ProdukJadiController::class, 'getResep'])->name('produk-jadi.resep.get');
    Route::post('/produk-jadi/{id}/resep', [ProdukJadiController::class, 'storeResep'])->name('produk-jadi.resep.store');
    Route::put('/produk-jadi/{id}/resep/{bahanId}', [ProdukJadiController::class, 'updateResep'])->name('produk-jadi.resep.update');
    Route::delete('/produk-jadi/{id}/resep/{bahanId}', [ProdukJadiController::class, 'destroyResep'])->name('produk-jadi.resep.destroy');

    /* ==========================================================================
       MODUL PENGELUARAN BARANG JADI (DISTRIBUSI / PENJUALAN)
       ========================================================================== */
    Route::get('/pengeluaran-barang-jadi/cetak', [PengeluaranBarangJadiController::class, 'cetakData'])->name('pengeluaran-barang-jadi.cetak');
    Route::resource('pengeluaran-barang-jadi', PengeluaranBarangJadiController::class);
    Route::post('/pengeluaran-barang-jadi/{id}/konfirmasi-faktur', [PengeluaranBarangJadiController::class, 'konfirmasiFaktur'])->name('pengeluaran-barang-jadi.konfirmasiFaktur');
    Route::post('/pengeluaran-barang-jadi/{id}/konfirmasi-pengiriman', [PengeluaranBarangJadiController::class, 'konfirmasiPengiriman'])->name('pengeluaran-barang-jadi.konfirmasiPengiriman');
    Route::post('/pengeluaran-barang-jadi/{id}/reject', [PengeluaranBarangJadiController::class, 'reject'])->name('pengeluaran-barang-jadi.reject');
    Route::get('/pengeluaran-barang-jadi/{id}/download-faktur', [PengeluaranBarangJadiController::class, 'downloadFaktur'])->name('pengeluaran-barang-jadi.downloadFaktur');
});