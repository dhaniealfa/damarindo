# Implementation Plan: Pembaruan Sistem Hak Akses (Role-Based Access Control / RBAC)

Dokumen ini memuat analisis mendalam terhadap codebase aplikasi **PT Damarindo Reka Kimia** saat ini, pelengkapan matriks hak akses untuk 5 role pengguna, arsitektur *Gate/Policy*, strategi proteksi route dan controller, serta panduan conditional rendering pada UI Blade View.

---

## 1. Hasil Analisis Codebase & Matriks Hak Akses Final

Berdasarkan pemindaian menyeluruh terhadap `routes/web.php`, seluruh Controller, Model, dan Blade Views, ditemukan beberapa fitur, rute, dan aksi spesifik yang melengkapi draf matriks awal:
1. **Master Data & Stok**:
   - Master Resep Formulasi Barang Jadi (`resep-produk`: Lihat, Tambah, Edit, Hapus Komposisi).
   - Eksekusi Closing Stock Opname Bulanan (`realtime.closing`).
   - Ekspor Rekap Dinamis Terfilter ke PDF pada seluruh tabel data.
2. **Pengadaan & Logistik Masuk**:
   - Download Berkas Asli (PDF PR, PDF PO, Bukti Foto Kedatangan, Invoice Vendor).
   - Notifikasi Pengiriman Dokumen Permintaan Pembelian (Email & WhatsApp API).
3. **Produksi & Distribusi**:
   - Verifikasi & Penolakan Produksi oleh Manajer Produksi.
   - Konfirmasi Penerbitan Faktur Penjualan & Pengurangan Saldo Stok Barang Jadi.
   - Konfirmasi Pengiriman Barang Selesai / Ekspedisi.
   - Download / Cetak Faktur Penjualan (PDF).

### Matriks Hak Akses Final (Lengkap)

> **Keterangan Status Akses:**
> - **V (Full Access)**: Memiliki akses penuh ke menu, halaman tabel, dan tombol eksekusi/aksi (Tambah, Edit, Hapus, Approval, Transaksi).
> - **R (Read-Only)**: Hanya dapat melihat menu, halaman, dan data tabel. Seluruh tombol aksi mutasi/transaksi disembunyikan dan endpoint rute terlindungi.
> - **X (No Access)**: Menu di sidebar disembunyikan dan seluruh rute URL diblokir (HTTP 403 Forbidden).

| Modul / Menu UI | Fitur & Aksi Spesifik (Rute / Method) | Staf Logistik / Gudang (`bagian_gudang`) | Kepala Bagian Gudang (`kepala_bagian_gudang`) | Staf Produksi (`bagian_produksi`) | Manajer Produksi (`manajer_produksi`) | Direktur Utama (`direktur_utama`) |
| :--- | :--- | :---: | :---: | :---: | :---: | :---: |
| **Dasbor** | Akses Halaman Ringkasan & Top Stats (`/home`) | **V** | **V** | **V** | **V** | **V** |
| **Pengguna** | Lihat Data Pengguna & Role (`/users`) | **X** | **X** | **X** | **X** | **R** |
| | Tambah, Edit, Hapus User (`users.store/update/destroy`) | **X** | **X** | **X** | **X** | **R** *(Lihat Catatan 1)* |
| | Cetak Rekap Pengguna ke PDF (`users.cetak`) | **X** | **X** | **X** | **X** | **R** |
| **Master Bahan** | Lihat Daftar Bahan Baku (`/bahans`) | **V** | **V** | **V** | **V** | **R** |
| | Tambah, Edit, Hapus Bahan Baku (`bahans.*`) | **V** | **X** | **X** | **X** | **X** |
| | Cetak Rekap Master Bahan Baku (`bahans.cetak`) | **V** | **V** | **V** | **V** | **R** |
| **Master Pemasok** | Lihat Daftar Supplier & Suplai Bahan (`/suppliers`) | **V** | **V** | **V** | **V** | **R** |
| | Tambah, Edit, Hapus Supplier (`suppliers.*`) | **V** | **X** | **X** | **X** | **X** |
| **Stok Bahan Baku** | Lihat Live Stok Bahan Baku (`/realtime-stok`) | **V** | **V** | **V** | **V** | **R** |
| | Cetak Rekap Terfilter Status Stok (`realtime.cetak`) | **V** | **V** | **V** | **V** | **R** |
| | Cetak Dokumen Resmi Stock Opname Bulanan (`realtime.downloadPdf`)| **V** | **V** | **V** | **V** | **R** |
| | Eksekusi Closing Stock Opname Bulanan (`realtime.closing`) | **X** | **V** | **X** | **X** | **X** |
| **Stok Barang Jadi** | Lihat Live Stok Barang Jadi (`/produk-jadi`) | **V** | **V** | **V** | **V** | **R** |
| | Tambah, Edit, Hapus Master Barang Jadi (`produk-jadi.*`)| **X** | **X** | **V** | **V** | **X** |
| | Lihat Resep Formulasi Komposisi (`produk-jadi.resep.get`) | **V** | **V** | **V** | **V** | **R** |
| | Kelola Resep Komposisi (`store/update/destroyResep`) | **X** | **X** | **V** | **V** | **X** |
| **Pengadaan Bahan** | Lihat Daftar & Detail Pengadaan (`/pengadaans`) | **V** | **V** | **X** | **X** | **R** |
| | Buat Draft Pengadaan Baru (`pengadaans.store`) | **V** | **X** | **X** | **X** | **X** |
| | Edit & Hapus Draft Pengadaan (`pengadaans.update/destroy`)| **V** | **X** | **X** | **X** | **X** |
| | Generate PR & Kirim WA/Email Supplier (`generatePR/send`)| **V** | **X** | **X** | **X** | **X** |
| | Input Konfirmasi QTY Supplier (`pengadaans.konfirmasi`)| **V** | **X** | **X** | **X** | **X** |
| | Setujui / Approve & Terbitkan PO (`pengadaans.approve`) | **X** | **V** | **X** | **X** | **X** |
| | Tolak Pengajuan Pengadaan (`pengadaans.reject`) | **X** | **V** | **X** | **X** | **X** |
| | Download Berkas PDF PR & PO (`downloadPR/downloadPO`) | **V** | **V** | **X** | **X** | **R** |
| | Cetak Rekap Pengadaan Terfilter (`pengadaans.cetak`) | **V** | **V** | **X** | **X** | **R** |
| **Barang Masuk** | Lihat Daftar Barang Masuk (`/barang-masuk`) | **V** | **V** | **X** | **X** | **R** |
| | Input Penerimaan & Upload Invoice/Bukti (`barang-masuk.save`)| **V** | **X** | **X** | **X** | **X** |
| | Download / Buka File Invoice & Bukti (`invoice/bukti`) | **V** | **V** | **X** | **X** | **R** |
| | Cetak Rekap Barang Masuk Terfilter (`barang-masuk.cetak`) | **V** | **V** | **X** | **X** | **R** |
| **Produksi Barang** | Lihat Daftar & Detail Produksi (`/produksi`) | **X** | **X** | **V** | **V** | **R** |
| | Input Pengajuan Produksi Baru (`produksi.store`) | **X** | **X** | **V** | **X** | **X** |
| | Edit & Hapus Data Produksi Draft (`produksi.update/destroy`)| **X** | **X** | **V** | **V** | **X** |
| | Verifikasi & Setujui Produksi (`verifyManajer/approveGudang`)| **X** | **X** | **X** | **V** | **X** |
| | Tolak Pengajuan Produksi (`produksi.reject`) | **X** | **X** | **X** | **V** | **X** |
| | Cetak Rekap Produksi Terfilter (`produksi.cetak`) | **X** | **X** | **V** | **V** | **R** |
| **Barang Keluar** | Lihat Daftar Pesanan Client (`/pengeluaran-barang-jadi`) | **V** | **X** | **X** | **V** | **R** |
| | Input Pesanan Client Baru (`pengeluaran-barang-jadi.store`)| **X** | **X** | **X** | **V** | **X** |
| | Edit Pesanan Client (`pengeluaran-barang-jadi.update`) | **X** | **X** | **X** | **V** | **X** |
| | Konfirmasi Stok & Buat Faktur (`konfirmasiFaktur`) | **V** | **X** | **X** | **X** | **X** |
| | Konfirmasi Pengiriman Selesai (`konfirmasiPengiriman`) | **V** | **X** | **X** | **X** | **X** |
| | Tolak / Batalkan Pesanan (`pengeluaran-barang-jadi.reject`)| **V** | **X** | **X** | **X** | **X** |
| | Download Faktur Penjualan PDF (`downloadFaktur`) | **V** | **X** | **X** | **V** | **R** |
| | Cetak Rekap Pengeluaran Terfilter (`pengeluaran.cetak`)| **V** | **X** | **X** | **V** | **R** |
| **Cetak Laporan** | Akses Menu & Halaman Cetak Laporan (`/laporan`) | **X** | **X** | **X** | **V** | **V** |
| | Cetak Laporan Pengadaan / Masuk (`laporan.cetakPdf`) | **X** | **X** | **X** | **V** | **V** |
| | Cetak Laporan Stok Real-Time (`laporan.cetakPdf`) | **X** | **X** | **X** | **V** | **V** |
| | Cetak Laporan Produksi (`laporan.cetakPdf`) | **X** | **X** | **X** | **V** | **V** |
| | Cetak Laporan Pengeluaran (`laporan.cetakPdf`) | **X** | **X** | **X** | **V** | **V** |

> [!NOTE]
> **Catatan 1 (Role Direktur Utama pada Menu Pengguna):**
> Sesuai draf matriks, menu Pengguna berstatus **R (Read-Only)** untuk Direktur Utama, sehingga tabel menampilkan data staf dan status keaktifan akun, sementara form penambahan/pengubahan akun dinonaktifkan atau dikunci dari akses mutasi operasional.

---

## 2. Arsitektur Proteksi & Laravel Gates (`AppServiceProvider.php`)

### Refactoring Kunci `Gate::before`:
Sebelumnya, `AppServiceProvider.php` memiliki `Gate::before` yang memberikan *unconditional bypass (Full Write/Action)* kepada `direktur_utama`. Hal ini menyebabkan role Direktur Utama dapat mengeksekusi tombol aksi operasional (approve, closing, create draft, dll).
* **Solusi**: Hapus bypass `Gate::before` tanpa syarat, dan gantikan dengan Gate eksplisit per level wewenang (*View Permissions* vs *Action/Mutation Permissions*).

### Daftar Gates Baru yang Akan Didefinisikan:
1. **View Gates (Read Permissions)**:
   - `view-dashboard`: `['bagian_gudang', 'kepala_bagian_gudang', 'bagian_produksi', 'manajer_produksi', 'direktur_utama']`
   - `view-users`: `['direktur_utama']`
   - `view-bahan`: `['bagian_gudang', 'kepala_bagian_gudang', 'bagian_produksi', 'manajer_produksi', 'direktur_utama']`
   - `view-supplier`: `['bagian_gudang', 'kepala_bagian_gudang', 'bagian_produksi', 'manajer_produksi', 'direktur_utama']`
   - `view-stok-bahan`: `['bagian_gudang', 'kepala_bagian_gudang', 'bagian_produksi', 'manajer_produksi', 'direktur_utama']`
   - `view-stok-barang-jadi`: `['bagian_gudang', 'kepala_bagian_gudang', 'bagian_produksi', 'manajer_produksi', 'direktur_utama']`
   - `view-pengadaan`: `['bagian_gudang', 'kepala_bagian_gudang', 'direktur_utama']`
   - `view-barang-masuk`: `['bagian_gudang', 'kepala_bagian_gudang', 'direktur_utama']`
   - `view-produksi`: `['bagian_produksi', 'manajer_produksi', 'direktur_utama']`
   - `view-pengeluaran`: `['bagian_gudang', 'manajer_produksi', 'direktur_utama']`
   - `access-laporan`: `['manajer_produksi', 'direktur_utama']`

2. **Action / Mutation Gates (Write & Execution Permissions)**:
   - `manage-users`: `['direktur_utama']` (jika diizinkan eksekusi)
   - `manage-bahan`: `['bagian_gudang']`
   - `manage-supplier`: `['bagian_gudang']`
   - `closing-stok-bulanan`: `['kepala_bagian_gudang']`
   - `manage-master-produk`: `['bagian_produksi', 'manajer_produksi']`
   - `manage-resep-produk`: `['bagian_produksi', 'manajer_produksi']`
   - `create-pengadaan`: `['bagian_gudang']`
   - `manage-pengadaan-draft`: `['bagian_gudang']`
   - `approve-pengadaan`: `['kepala_bagian_gudang']`
   - `manage-barang-masuk`: `['bagian_gudang']`
   - `create-produksi`: `['bagian_produksi']`
   - `edit-produksi`: `['bagian_produksi', 'manajer_produksi']`
   - `approve-produksi`: `['manajer_produksi']`
   - `create-pengeluaran`: `['manajer_produksi']`
   - `edit-pengeluaran`: `['manajer_produksi']`
   - `manage-faktur-pengeluaran`: `['bagian_gudang']`

---

## 3. Penerapan UI Conditional (Read-Only) pada Blade Views

Untuk mendukung status **R (Read-Only)** pada Direktur Utama serta role non-eksekutor lainnya, strategi visual Blade berikut diterapkan:

1. **Sidebar Navigation (`resources/views/layouts/app.blade.php`)**:
   - Seluruh item menu dibungkus dengan `@can('view-...')`. Menu yang tidak memiliki hak akses (Status 'X') tidak akan muncul di sidebar.
2. **Penyembunyian Tombol Aksi Primer (Header Toolbar)**:
   - Tombol "Tambah Bahan Baru" dibungkus `@can('manage-bahan')`.
   - Tombol "Tambah Supplier Baru" dibungkus `@can('manage-supplier')`.
   - Tombol "Closing Periode Bulan Ini" dibungkus `@can('closing-stok-bulanan')`.
   - Tombol "Tambah Master Produk" dibungkus `@can('manage-master-produk')`.
   - Tombol "Buat Pengajuan Pengadaan" dibungkus `@can('create-pengadaan')`.
   - Tombol "Tambah Produksi Baru" dibungkus `@can('create-produksi')`.
   - Tombol "Buat Pesanan Baru" dibungkus `@can('create-pengeluaran')`.
3. **Penyembunyian / Penyesuaian Kolom Aksi Tabel**:
   - Tombol Edit, Hapus, Kirim PR, Konfirmasi Supplier, Approval PO, Konfirmasi Faktur, Konfirmasi Pengiriman dibungkus dengan `@can` masing-masing.
   - Pada user berstatus **Read-Only (Direktur Utama)**:
     - Tombol cetak / export PDF dan detail dokumen tetap dapat diakses.
     - Tombol-tombol mutasi disembunyikan.
     - Pada kolom Aksi tabel, jika tidak ada aksi yang diizinkan untuk user tersebut, ditampilkan badge informatif `<span class="badge bg-light text-muted border">Read-Only</span>` atau tombol "Lihat Detail".

---

## 4. Daftar File yang Terdampak

### A. Provider & Middleware:
* [MODIFY] `app/Providers/AppServiceProvider.php`: Reorganisasi Gate authorization untuk pemisahan `view-*` dan `manage-*`.

### B. Controller (Backend Guard):
* [MODIFY] `app/Http/Controllers/UserController.php`
* [MODIFY] `app/Http/Controllers/BahansController.php`
* [MODIFY] `app/Http/Controllers/SupplierController.php`
* [MODIFY] `app/Http/Controllers/PengadaanController.php`
* [MODIFY] `app/Http/Controllers/BarangMasuksController.php`
* [MODIFY] `app/Http/Controllers/ProduksiController.php`
* [MODIFY] `app/Http/Controllers/ProdukJadiController.php`
* [MODIFY] `app/Http/Controllers/PengeluaranBarangJadiController.php`
* [MODIFY] `app/Http/Controllers/RealtimeStokController.php`
* [MODIFY] `app/Http/Controllers/LaporanController.php`

### C. Blade Views (Frontend UI Guard):
* [MODIFY] `resources/views/layouts/app.blade.php` (Sidebar Navigation)
* [MODIFY] `resources/views/bahans/index.blade.php`
* [MODIFY] `resources/views/suppliers/index.blade.php`
* [MODIFY] `resources/views/stok/realtime.blade.php`
* [MODIFY] `resources/views/produk_jadi/stok.blade.php`
* [MODIFY] `resources/views/pengadaans/index.blade.php`
* [MODIFY] `resources/views/barang_masuk/index.blade.php`
* [MODIFY] `resources/views/produksi/index.blade.php`
* [MODIFY] `resources/views/pengeluaran_barang_jadi/index.blade.php`
* [MODIFY] `resources/views/users/index.blade.php`
* [MODIFY] `resources/views/laporan/index.blade.php`

---

## 5. Rencana Pengujian Skenario 5 Role

1. **Skenario 1: STAF LOGISTIK / GUDANG (`bagian_gudang`)**
   - Pastikan menu yang tampil di sidebar: Dasbor, Bahan, Pemasok, Stok Bahan Baku, Stok Barang Jadi, Pengadaan, Barang Masuk, Pengeluaran Barang Jadi.
   - Pastikan menu Produksi, Pengguna, dan Cetak Laporan **TIDAK MUNCUL** dan rute URL-nya me-return **403 Forbidden**.
   - Uji pembuatan draft pengadaan, pengiriman PR, input konfirmasi supplier, dan penerimaan logistik barang masuk.
   - Pastikan tombol Approval PO dan Closing Bulanan tidak dapat diakses.
2. **Skenario 2: KEPALA BAGIAN GUDANG (`kepala_bagian_gudang`)**
   - Pastikan menu yang tampil: Dasbor, Bahan, Pemasok, Stok Bahan Baku, Stok Barang Jadi, Pengadaan, Barang Masuk.
   - Uji tombol Approval PO / Tolak Pengadaan dan Closing Stock Opname Bulanan.
   - Pastikan tombol tambah/edit bahan/supplier dan buat pengadaan baru tidak muncul.
3. **Skenario 3: STAF PRODUKSI (`bagian_produksi`)**
   - Pastikan menu yang tampil: Dasbor, Bahan, Pemasok, Stok Bahan Baku, Stok Barang Jadi, Produksi.
   - Uji pembuatan pengajuan produksi baru dan pengelolaan resep formulasi.
   - Pastikan tombol Approval / Verifikasi Produksi tidak muncul.
4. **Skenario 4: MANAJER PRODUKSI (`manajer_produksi`)**
   - Pastikan menu yang tampil: Dasbor, Bahan, Pemasok, Stok Bahan Baku, Stok Barang Jadi, Produksi, Pengeluaran Barang Jadi, Cetak Laporan.
   - Uji verifikasi & penolakan produksi, pembuatan pesanan client barang jadi, dan cetak laporan resmi.
5. **Skenario 5: DIREKTUR UTAMA (`direktur_utama`)**
   - Pastikan seluruh menu dapat diakses untuk monitoring (Read-Only).
   - Pastikan seluruh tombol transaksi operasional (Tambah, Edit, Hapus, Approve, Closing, Konfirmasi) disembunyikan.
   - Pastikan fitur Cetak Laporan dan Cetak Data PDF tetap berfungsi normal untuk keperluan audit.
