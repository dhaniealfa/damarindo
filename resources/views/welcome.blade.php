<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PT Damarindo Reka Kimia - Sistem Manajemen Inventaris & Logistik Terpadu</title>
    
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    
    <!-- Bootstrap 5 CSS & Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <style>
        :root {
            --primary-emerald: #2d6a4f;
            --primary-dark: #1b4332;
            --accent-green: #52b788;
            --light-green: #d8f3dc;
            --dark-slate: #0f172a;
            --slate-800: #1e293b;
            --slate-600: #475569;
            --slate-100: #f1f5f9;
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            color: #334155;
            background-color: #ffffff;
            overflow-x: hidden;
        }

        /* NAVBAR STYLES */
        .navbar-custom {
            background-color: rgba(255, 255, 255, 0.92);
            backdrop-filter: blur(12px);
            border-bottom: 1px solid rgba(226, 232, 240, 0.8);
            transition: all 0.3s ease;
        }
        .navbar-brand-text {
            font-size: 1.15rem;
            font-weight: 800;
            color: var(--slate-800);
            letter-spacing: -0.3px;
        }
        .navbar-brand-sub {
            font-size: 0.72rem;
            font-weight: 600;
            color: var(--primary-emerald);
            letter-spacing: 0.5px;
            text-transform: uppercase;
        }
        .nav-link-custom {
            font-weight: 600;
            font-size: 0.92rem;
            color: var(--slate-600) !important;
            padding: 0.5rem 1rem !important;
            transition: color 0.2s ease;
        }
        .nav-link-custom:hover {
            color: var(--primary-emerald) !important;
        }

        /* HERO SECTION */
        .hero-section {
            position: relative;
            background: linear-gradient(135deg, #0b1912 0%, #132a1e 40%, #0f172a 100%);
            padding: 120px 0 100px;
            color: #ffffff;
            overflow: hidden;
        }
        .hero-glow {
            position: absolute;
            width: 500px;
            height: 500px;
            background: radial-gradient(circle, rgba(82, 183, 136, 0.25) 0%, rgba(82, 183, 136, 0) 70%);
            top: -100px;
            right: -100px;
            border-radius: 50%;
            pointer-events: none;
        }
        .hero-glow-2 {
            position: absolute;
            width: 400px;
            height: 400px;
            background: radial-gradient(circle, rgba(45, 106, 79, 0.3) 0%, rgba(45, 106, 79, 0) 70%);
            bottom: -50px;
            left: -50px;
            border-radius: 50%;
            pointer-events: none;
        }
        .hero-badge {
            background-color: rgba(82, 183, 136, 0.15);
            border: 1px solid rgba(82, 183, 136, 0.35);
            color: #74c69d;
            font-size: 0.82rem;
            font-weight: 700;
            padding: 6px 16px;
            border-radius: 50px;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            margin-bottom: 24px;
        }
        .hero-title {
            font-size: 3.1rem;
            font-weight: 800;
            line-height: 1.18;
            letter-spacing: -1px;
            margin-bottom: 20px;
        }
        .hero-title span {
            background: linear-gradient(120deg, #74c69d, #d8f3dc);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }
        .hero-desc {
            font-size: 1.08rem;
            line-height: 1.65;
            color: #cbd5e1;
            margin-bottom: 35px;
            max-width: 600px;
        }
        .btn-hero-primary {
            background: linear-gradient(135deg, #2d6a4f 0%, #1b4332 100%);
            color: #ffffff;
            font-weight: 700;
            padding: 13px 30px;
            border-radius: 12px;
            border: 1px solid rgba(82, 183, 136, 0.4);
            box-shadow: 0 10px 25px rgba(27, 67, 50, 0.45);
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 10px;
        }
        .btn-hero-primary:hover {
            background: linear-gradient(135deg, #357a5b 0%, #204e3b 100%);
            color: #ffffff;
            transform: translateY(-2px);
            box-shadow: 0 14px 30px rgba(27, 67, 50, 0.6);
        }
        .btn-hero-outline {
            background-color: rgba(255, 255, 255, 0.08);
            color: #ffffff;
            font-weight: 600;
            padding: 13px 26px;
            border-radius: 12px;
            border: 1px solid rgba(255, 255, 255, 0.2);
            backdrop-filter: blur(10px);
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }
        .btn-hero-outline:hover {
            background-color: rgba(255, 255, 255, 0.16);
            color: #ffffff;
            transform: translateY(-2px);
        }

        /* METRIC CARDS */
        .metric-card {
            background: rgba(255, 255, 255, 0.05);
            border: 1px solid rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(10px);
            border-radius: 16px;
            padding: 24px;
            transition: all 0.3s ease;
        }
        .metric-card:hover {
            background: rgba(255, 255, 255, 0.08);
            border-color: rgba(82, 183, 136, 0.4);
            transform: translateY(-4px);
        }
        .metric-number {
            font-size: 2.2rem;
            font-weight: 800;
            color: #74c69d;
            line-height: 1;
            margin-bottom: 6px;
        }
        .metric-label {
            font-size: 0.85rem;
            font-weight: 600;
            color: #94a3b8;
            margin: 0;
        }

        /* SECTION STYLING */
        .section-tag {
            font-size: 0.8rem;
            font-weight: 800;
            color: var(--primary-emerald);
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-bottom: 8px;
            display: block;
        }
        .section-title {
            font-size: 2.2rem;
            font-weight: 800;
            color: var(--slate-800);
            letter-spacing: -0.5px;
            margin-bottom: 16px;
        }
        .section-subtitle {
            font-size: 1.02rem;
            color: var(--slate-600);
            line-height: 1.6;
            max-width: 680px;
        }

        /* FEATURE & MODULE CARDS */
        .feature-card {
            background-color: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 18px;
            padding: 32px 28px;
            height: 100%;
            transition: all 0.3s ease;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.02);
            position: relative;
            overflow: hidden;
        }
        .feature-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 4px;
            background: linear-gradient(90deg, var(--primary-emerald), var(--accent-green));
            opacity: 0;
            transition: opacity 0.3s ease;
        }
        .feature-card:hover {
            border-color: #cbd5e1;
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.07);
            transform: translateY(-5px);
        }
        .feature-card:hover::before {
            opacity: 1;
        }
        .feature-icon-wrapper {
            width: 56px;
            height: 56px;
            border-radius: 14px;
            background: linear-gradient(135deg, rgba(45, 106, 79, 0.1) 0%, rgba(82, 183, 136, 0.18) 100%);
            color: var(--primary-emerald);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.6rem;
            margin-bottom: 20px;
        }
        .feature-card h5 {
            font-size: 1.15rem;
            font-weight: 700;
            color: var(--slate-800);
            margin-bottom: 12px;
        }
        .feature-card p {
            font-size: 0.9rem;
            color: var(--slate-600);
            line-height: 1.6;
            margin-bottom: 0;
        }

        /* ABOUT HIGHLIGHTS */
        .about-badge-item {
            background-color: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 14px;
            padding: 16px 20px;
            display: flex;
            align-items: center;
            gap: 16px;
            margin-bottom: 14px;
            transition: all 0.2s ease;
        }
        .about-badge-item:hover {
            background-color: #ffffff;
            border-color: #cbd5e1;
            box-shadow: 0 6px 15px rgba(0,0,0,0.04);
            transform: translateX(4px);
        }
        .about-badge-icon {
            width: 44px;
            height: 44px;
            border-radius: 10px;
            background-color: var(--light-green);
            color: var(--primary-emerald);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.3rem;
            flex-shrink: 0;
        }

        /* CTA SECTION */
        .cta-banner {
            background: linear-gradient(135deg, #1b4332 0%, #0f172a 100%);
            border-radius: 24px;
            padding: 60px 48px;
            color: #ffffff;
            position: relative;
            overflow: hidden;
            box-shadow: 0 20px 40px rgba(15, 23, 42, 0.15);
        }

        /* FOOTER */
        .footer-custom {
            background-color: #0b1320;
            color: #94a3b8;
            padding: 60px 0 30px;
            font-size: 0.9rem;
        }
        .footer-custom a {
            color: #cbd5e1;
            text-decoration: none;
            transition: color 0.2s ease;
        }
        .footer-custom a:hover {
            color: var(--accent-green);
        }
    </style>
</head>
<body>

    {{-- NAVBAR --}}
    <nav class="navbar navbar-expand-lg navbar-custom sticky-top">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center gap-2 text-decoration-none" href="#">
                <img src="/images/Logo_Damarindo.png" alt="PT Damarindo Reka Kimia" height="38" class="d-inline-block align-text-top">
                <div class="d-flex flex-column">
                    <span class="navbar-brand-text">PT DAMARINDO REKA KIMIA</span>
                </div>
            </a>
            
            <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navbarLanding">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarLanding">
                <ul class="navbar-nav mx-auto mb-2 mb-lg-0">
                    <li class="nav-item"><a class="nav-link nav-link-custom" href="#beranda">Beranda</a></li>
                    <li class="nav-item"><a class="nav-link nav-link-custom" href="#tentang">Tentang Perusahaan</a></li>
                    <li class="nav-item"><a class="nav-link nav-link-custom" href="#modul">Sistem & Modul</a></li>
                    <li class="nav-item"><a class="nav-link nav-link-custom" href="#keunggulan">Keunggulan</a></li>
                    <li class="nav-item"><a class="nav-link nav-link-custom" href="#kontak">Kontak</a></li>
                </ul>

                <div class="d-flex gap-2">
                    @auth
                        <a href="{{ route('home') }}" class="btn btn-success fw-bold px-4 py-2 rounded-3 shadow-sm d-flex align-items-center gap-2">
                            <i class="bi bi-speedometer2"></i> Masuk ke Dashboard
                        </a>
                    @else
                        <a href="{{ route('login') }}" class="btn btn-outline-success fw-bold px-4 py-2 rounded-3 d-flex align-items-center gap-2">
                            <i class="bi bi-box-arrow-in-right"></i> Masuk ke Sistem
                        </a>
                    @endauth
                </div>
            </div>
        </div>
    </nav>

    {{-- HERO SECTION --}}
    <section class="hero-section" id="beranda">
        <div class="hero-glow"></div>
        <div class="hero-glow-2"></div>
        <div class="container position-relative">
            <div class="row align-items-center g-5">
                <div class="col-lg-7">
                    <div class="hero-badge">
                        <i class="bi bi-shield-check"></i>
                        <span>Sistem Manajemen Inventaris & Logistik Terpadu v2.0</span>
                    </div>
                    <h1 class="hero-title">
                        Inovasi Kimia Terpercaya, <span>Manajemen Logistik & Produksi</span> Terintegrasi.
                    </h1>
                    <p class="hero-desc">
                        Sistem otomasi terintegrasi PT Damarindo Reka Kimia untuk monitoring sirkulasi bahan baku real-time, persetujuan Permintaan & Pesanan Pembelian berjenjang, formulasi produksi presisi, hingga distribusi produk jadi siap kirim.
                    </p>
                    <div class="d-flex flex-wrap gap-3 mb-5">
                        @auth
                            <a href="{{ route('home') }}" class="btn-hero-primary">
                                <span>Buka Panel Dashboard</span>
                                <i class="bi bi-arrow-right"></i>
                            </a>
                        @else
                            <a href="{{ route('login') }}" class="btn-hero-primary">
                                <span>Akses Portal Internal</span>
                                <i class="bi bi-arrow-right"></i>
                            </a>
                        @endauth
                        <a href="#modul" class="btn-hero-outline">
                            <i class="bi bi-grid-fill"></i>
                            <span>Jelajahi Modul Sistem</span>
                        </a>
                    </div>
                </div>

                <div class="col-lg-5">
                    <div class="row g-3">
                        <div class="col-6">
                            <div class="metric-card">
                                <div class="metric-number">100%</div>
                                <p class="metric-label">Akurasi Live Stok Bahan & Barang Jadi</p>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="metric-card">
                                <div class="metric-number">6+</div>
                                <p class="metric-label">Modul Operasional Terpadu & Terkoneksi</p>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="metric-card">
                                <div class="metric-number">5 Role</div>
                                <p class="metric-label">Otoritas Berjenjang & Hak Akses Ketat</p>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="metric-card">
                                <div class="metric-number">PDF</div>
                                <p class="metric-label">Ekspor Laporan Resmi Kop Perusahaan</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- ABOUT SECTION --}}
    <section class="py-5 bg-light" id="tentang">
        <div class="container py-4">
            <div class="row align-items-center g-5">
                <div class="col-lg-6">
                    <span class="section-tag">Profil Perusahaan</span>
                    <h2 class="section-title">Solusi Kimia Berkualitas Tinggi dengan Standar Industri Modern</h2>
                    <p class="text-muted mb-4" style="line-height: 1.7;">
                        <strong>PT Damarindo Reka Kimia</strong> merupakan perusahaan yang bergerak di bidang industri kimia, khususnya produksi polimer emulsi dan resin sintetis untuk memenuhi kebutuhan industri cat dan pelapis. Berdiri sejak 2014, perusahaan berkomitmen menghasilkan produk berkualitas tinggi dengan dukungan sumber daya manusia kompeten, teknologi produksi, serta pengelolaan operasional yang efektif dan terintegrasi.
                    </p>

                    <div class="about-badge-item">
                        <div class="about-badge-icon"><i class="bi bi-geo-alt-fill"></i></div>
                        <div>
                            <h6 class="fw-bold text-dark mb-1">Lokasi Fasilitas Pabrik & Gudang</h6>
                            <p class="text-muted small mb-0">Jln. Raya Ibu Tien Soeharto KM 9, Indramayu, Jawa Barat.</p>
                        </div>
                    </div>

                    <div class="about-badge-item">
                        <div class="about-badge-icon"><i class="bi bi-shield-lock-fill"></i></div>
                        <div>
                            <h6 class="fw-bold text-dark mb-1">Tata Kelola & Keamanan Terverifikasi</h6>
                            <p class="text-muted small mb-0">Setiap alur pengadaan, barang masuk, dan pengeluaran produk dikontrol melalui tanda tangan dan persetujuan digital.</p>
                        </div>
                    </div>

                    <div class="about-badge-item">
                        <div class="about-badge-icon"><i class="bi bi-telephone-inbound-fill"></i></div>
                        <div>
                            <h6 class="fw-bold text-dark mb-1">Kontak Operasional</h6>
                            <p class="text-muted small mb-0">Telp / WhatsApp: 0856-1005-842</p>
                        </div>
                    </div>
                </div>

                <div class="col-lg-6">
                    <div class="card border-0 shadow-sm rounded-4 p-4 bg-white">
                        <div class="d-flex align-items-center gap-3 mb-4 pb-3 border-bottom">
                            <div class="p-3 bg-success bg-opacity-10 text-success rounded-3 fs-3">
                                <i class="bi bi-bullseye"></i>
                            </div>
                            <div>
                                <h5 class="fw-bold text-dark mb-1">Visi & Misi PT Damarindo</h5>
                                <p class="text-muted small mb-0">Prinsip dasar keunggulan operasional</p>
                            </div>
                        </div>

                        <div class="mb-3">
                            <h6 class="fw-bold text-dark"><i class="bi bi-check2-circle text-success me-2"></i>Visi Perusahaan:</h6>
                            <p class="text-muted small ms-4 mb-3">Menjadi produsen bahan baku cat berupa polimer emulsi dan resin sintetis yang mampu bersaing di tingkat global.</p>
                        </div>

                        <div>
                            <h6 class="fw-bold text-dark"><i class="bi bi-check2-circle text-success me-2"></i>Misi Utama:</h6>
                            <ul class="text-muted small ps-4 mb-0" style="line-height: 1.7;">
                                <li>Menghasilkan bahan baku cat dengan kualitas yang tinggi dan konsisten .</li>
                                <li>Mengembangkan teknologi produksi untuk meningkatkan efisiensi dan kualitas produk.</li>
                                <li>Menjamin ketersediaan produk sesuai dengan kebutuhan pelanggan.</li>
                                <li>Menerapkan proses produksi yang ramah lingkungan dan berkelanjutan.</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- CORE MODULES SECTION --}}
    <section class="py-5" id="modul">
        <div class="container py-4">
            <div class="text-center mx-auto mb-5" style="max-width: 700px;">
                <span class="section-tag">Arsitektur Terintegrasi</span>
                <h2 class="section-title">Modul Lengkap Siklus Logistik & Produksi</h2>
                <p class="section-subtitle mx-auto">Dirancang untuk menghubungkan seluruh divisi kerja: Gudang, Pengadaan, Produksi, Distribusi, hingga Manajemen Eksekutif.</p>
            </div>

            <div class="row g-4">
                {{-- Modul 1 --}}
                <div class="col-md-6 col-lg-4">
                    <div class="feature-card">
                        <div class="feature-icon-wrapper"><i class="bi bi-file-earmark-text-fill"></i></div>
                        <h5>1. Pengadaan Bahan Baku</h5>
                        <p>Otomasi penerbitan <strong>Permintaan Pembelian</strong> & <strong>Pesanan Pembelian</strong> resmi, notifikasi WA vendor, serta verifikasi berjenjang oleh Kepala Gudang.</p>
                    </div>
                </div>

                {{-- Modul 2 --}}
                <div class="col-md-6 col-lg-4">
                    <div class="feature-card">
                        <div class="feature-icon-wrapper"><i class="bi bi-box-seam-fill"></i></div>
                        <h5>2. Logistik Barang Masuk</h5>
                        <p>Pencatatan kedatangan fisik bahan baku dari vendor, inspeksi kuantitas barang, pengarsipan berkas invoice dan bukti foto kedatangan.</p>
                    </div>
                </div>

                {{-- Modul 3 --}}
                <div class="col-md-6 col-lg-4">
                    <div class="feature-card">
                        <div class="feature-icon-wrapper"><i class="bi bi-gear-wide-connected"></i></div>
                        <h5>3. Formulasi & Produksi</h5>
                        <p>Manajemen resep komposisi kimia, pemotongan stok bahan otomatis, kalkulasi batch produksi, serta verifikasi kelayakan barang jadi.</p>
                    </div>
                </div>

                {{-- Modul 4 --}}
                <div class="col-md-6 col-lg-4">
                    <div class="feature-card">
                        <div class="feature-icon-wrapper"><i class="bi bi-truck"></i></div>
                        <h5>4. Pengeluaran Barang Jadi</h5>
                        <p>Pengelolaan pesanan pelanggan, penerbitan faktur penjualan resmi, update saldo stok keluar, dan konfirmasi bukti pengiriman ekspedisi.</p>
                    </div>
                </div>

                {{-- Modul 5 --}}
                <div class="col-md-6 col-lg-4">
                    <div class="feature-card">
                        <div class="feature-icon-wrapper"><i class="bi bi-graph-up-arrow"></i></div>
                        <h5>5. Real-Time Stok & Opname</h5>
                        <p>Monitoring posisi saldo live bahan baku dan barang jadi, deteksi batas minimum persediaan, serta fitur closing stock opname bulanan.</p>
                    </div>
                </div>

                {{-- Modul 6 --}}
                <div class="col-md-6 col-lg-4">
                    <div class="feature-card">
                        <div class="feature-icon-wrapper"><i class="bi bi-printer-fill"></i></div>
                        <h5>6. Laporan & Ekspor PDF</h5>
                        <p>Pusat cetak data dan ekspor PDF dinamis berbasis filter aktif di seluruh tabel, dilengkapi kop resmi perusahaan dan tanda tangan legalitas.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- HIGHLIGHT KEUNGGULAN SECTION --}}
    <section class="py-5 bg-light" id="keunggulan">
        <div class="container py-4">
            <div class="row align-items-center g-5">
                <div class="col-lg-6">
                    <span class="section-tag">Keunggulan Sistem</span>
                    <h2 class="section-title">Standar Operasional Presisi Tanpa Kesalahan Manual</h2>
                    <p class="text-muted mb-4" style="line-height: 1.7;">
                        Sistem Informasi PT Damarindo Reka Kimia menghilangkan risiko selisih stok, dokumen tercecer, atau keterlambatan produksi dengan alur kerja digital yang teratur.
                    </p>

                    <div class="d-flex flex-column gap-3">
                        <div class="d-flex align-items-start gap-3">
                            <div class="p-2 bg-success text-white rounded-circle fs-6 mt-1">
                                <i class="bi bi-check-lg"></i>
                            </div>
                            <div>
                                <h6 class="fw-bold text-dark mb-1">In-Table Dropdown Filter Canggih</h6>
                                <p class="text-muted small mb-0">Penyaringan data langsung pada header tabel (Tanggal, Status, Supplier, Produk) memudahkan audit data harian.</p>
                            </div>
                        </div>

                        <div class="d-flex align-items-start gap-3">
                            <div class="p-2 bg-success text-white rounded-circle fs-6 mt-1">
                                <i class="bi bi-check-lg"></i>
                            </div>
                            <div>
                                <h6 class="fw-bold text-dark mb-1">Standarisasi Terminologi Bahasa Indonesia</h6>
                                <p class="text-muted small mb-0">Menggunakan istilah baku resmi (Permintaan Pembelian & Pesanan Pembelian) untuk keseragaman administrasi.</p>
                            </div>
                        </div>

                        <div class="d-flex align-items-start gap-3">
                            <div class="p-2 bg-success text-white rounded-circle fs-6 mt-1">
                                <i class="bi bi-check-lg"></i>
                            </div>
                            <div>
                                <h6 class="fw-bold text-dark mb-1">Otoritas Multi-Role Aman</h6>
                                <p class="text-muted small mb-0">Hak akses terpisah untuk Direktur Utama, Kepala Gudang, Manajer Produksi, dan Staf Operasional.</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-6">
                    <div class="cta-banner text-center text-lg-start">
                        <span class="badge bg-success bg-opacity-25 text-success border border-success-subtle px-3 py-2 rounded-pill fw-bold mb-3">
                            Portal Internal Perusahaan
                        </span>
                        <h3 class="fw-bold mb-3">Siap Mengelola Operasional Hari Ini?</h3>
                        <p class="text-light text-opacity-75 mb-4 small">
                            Akses sistem internal untuk memproses pengadaan, approval dokumen, formulasi produksi, atau input logistik masuk.
                        </p>
                        <div class="d-flex flex-wrap gap-2 justify-content-center justify-content-lg-start">
                            @auth
                                <a href="{{ route('home') }}" class="btn btn-success fw-bold px-4 py-2.5 rounded-3 shadow">
                                    <i class="bi bi-speedometer2 me-1"></i> Buka Dashboard
                                </a>
                            @else
                                <a href="{{ route('login') }}" class="btn btn-success fw-bold px-4 py-2.5 rounded-3 shadow">
                                    <i class="bi bi-box-arrow-in-right me-1"></i> Masuk Sekarang
                                </a>
                            @endauth
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

   {{-- FOOTER --}}
<footer class="footer-custom bg-dark py-5" id="kontak">
    <div class="container">
        <div class="row g-4 mb-5">
            {{-- Kolom Profil --}}
            <div class="col-lg-4">
                <div class="d-flex align-items-center gap-2 mb-3">
                    <img src="/images/Logo_Damarindo.png" alt="PT Damarindo" height="32" class="bg-white rounded p-1">
                    <h6 class="fw-bold text-white mb-0">PT DAMARINDO REKA KIMIA</h6>
                </div>
                <p class="small text-white-50 mb-3" style="line-height: 1.6;">
                    Solusi manufaktur dan logistik kimia terpadu. Berkomitmen menghadirkan kualitas terbaik, keselamatan kerja, dan integritas operasional.
                </p>
            </div>

            {{-- Kolom Kontak & Alamat --}}
            <div class="col-lg-4">
                <h6 class="fw-bold text-white mb-3">Alamat Pabrik & Kantor</h6>
                <p class="small text-white-50 mb-2"><i class="bi bi-geo-alt text-success me-2"></i>Jln. Raya Ibu Tien Soeharto KM 9, Indramayu, Jawa Barat</p>
                <p class="small text-white-50 mb-2"><i class="bi bi-telephone text-success me-2"></i>Telepon / WA: 0856-1005-842</p>
                <p class="small text-white-50 mb-0"><i class="bi bi-clock text-success me-2"></i>Operasional: Senin - Sabtu (08:00 - 17:00 WIB)</p>
            </div>

            {{-- Kolom Navigasi Cepat --}}
            <div class="col-lg-4">
                <h6 class="fw-bold text-white mb-3">Tautan Cepat Sistem</h6>
                <ul class="list-unstyled small mb-0 d-flex flex-column gap-2">
                    <li><a href="{{ route('login') }}" class="text-white text-decoration-none"><i class="bi bi-chevron-right me-1 text-success"></i>Masuk Portal Internal</a></li>
                    <li><a href="#beranda" class="text-white text-decoration-none"><i class="bi bi-chevron-right me-1 text-success"></i>Beranda Perusahaan</a></li>
                    <li><a href="#tentang" class="text-white text-decoration-none"><i class="bi bi-chevron-right me-1 text-success"></i>Tentang PT Damarindo</a></li>
                    <li><a href="#modul" class="text-white text-decoration-none"><i class="bi bi-chevron-right me-1 text-success"></i>Modul Operasional</a></li>
                </ul>
            </div>
        </div>

        {{-- Copyright Bar --}}
        <div class="pt-3 border-top border-secondary border-opacity-50 d-flex justify-content-between align-items-center flex-wrap gap-2">
            <p class="small text-white-50 mb-0">&copy; {{ date('Y') }} PT. Damarindo Reka Kimia. All Rights Reserved.</p>
            <p class="small text-white-50 mb-0">Sistem Informasi Persediaan Bahan Baku & Barang Jadi</p>
        </div>
    </div>
</footer>

    <!-- Bootstrap 5 JS Bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>