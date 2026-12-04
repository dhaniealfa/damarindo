# Daftar File Revisi Frontend (Lokalisasi Bahasa Indonesia)

Dokumen ini mencatat seluruh file antarmuka (UI/Frontend) yang telah dimodifikasi untuk lokalisasi teks ke Bahasa Indonesia yang baku dan profesional. Daftar ini disusun dalam format checklist untuk memudahkan proses upload manual ke server cPanel / Hosting.

---

### Layouts & Komponen Global
- [ ] `resources/views/layouts/app.blade.php`
- [ ] `resources/views/layouts/datatable-header.blade.php`

### Beranda & Autentikasi
- [ ] `resources/views/home.blade.php`
- [ ] `resources/views/welcome.blade.php`
- [ ] `resources/views/auth/login.blade.php`
- [ ] `resources/views/auth/verify.blade.php`
- [ ] `resources/views/auth/passwords/confirm.blade.php`
- [ ] `resources/views/auth/passwords/email.blade.php`
- [ ] `resources/views/auth/passwords/reset.blade.php`

### Master Data & Manajemen Pengguna
- [ ] `resources/views/bahans/index.blade.php`
- [ ] `resources/views/suppliers/index.blade.php`
- [ ] `resources/views/users/index.blade.php`

### Pengadaan & Logistik Barang Masuk
- [ ] `resources/views/pengadaans/index.blade.php`
- [ ] `resources/views/pengadaans/cetak_pr.blade.php`
- [ ] `resources/views/pengadaans/cetak_po.blade.php`
- [ ] `resources/views/barang_masuk/index.blade.php`
- [ ] `resources/views/emails/pr_notification.blade.php`

### Produksi & Stok
- [ ] `resources/views/produksi/index.blade.php`
- [ ] `resources/views/produk_jadi/index.blade.php`
- [ ] `resources/views/produk_jadi/stok.blade.php`
- [ ] `resources/views/stok/realtime.blade.php`
- [ ] `resources/views/stok/laporan-stok.blade.php`

### Pengeluaran Barang Jadi & Laporan
- [ ] `resources/views/pengeluaran_barang_jadi/index.blade.php`
- [ ] `resources/views/pengeluaran_barang_jadi/faktur_pdf.blade.php`
- [ ] `resources/views/laporan/index.blade.php`
- [ ] `resources/views/laporan/pdf.blade.php`

---
*Catatan: Hanya teks visual antarmuka pengguna yang diubah. Seluruh nama tabel, kolom database, enum, API key, variabel PHP, dan query backend tetap utuh.*
