<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'PT. Damarindo Reka Kimia') }}</title>
    <link rel="icon" type="image/svg+xml" href="data:image/svg+xml,<svg xmlns='http://www.w3.org/2000/svg' 
    viewBox='0 0 24 24' fill='%2340916c'><path d='M12 2L2 7l10 5 10-5-10-5zM2 17l10 5 10-5M2 12l10 5 10-5'/></svg>">

    <link rel="dns-prefetch" href="//fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=Nunito:400,600,700" rel="stylesheet">

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">

    @vite(['resources/sass/app.scss', 'resources/js/app.js'])

    <style>
       :root {
            /* Warna Sidebar & Accent Baru (Kontras dengan Logo Hijau) */
            --sidebar-bg: #1e293b;       /* Dark Slate/Charcoal agar logo hijau menyala */
            --primary-green: #2d6a4f;    /* Dipakai untuk judul/aksen */
            --accent-green: #40916c;     /* Dipakai untuk tombol/hover */
            --light-bg: #f4f7f6;
            --dark-text: #2d3748;
        }

        body {
            font-family: 'Nunito', sans-serif;
            background-color: var(--light-bg);
            color: var(--dark-text);
            margin: 0;
            padding: 0;
            overflow-x: hidden;
        }

        /* ==========================================
           --- LAYOUT BASE & RESPONSIVE SIDEBAR ---
           ========================================== */
        .wrapper {
            display: flex;
            width: 100vw;
            align-items: stretch;
            min-height: 100vh;
            overflow-x: hidden;
            position: relative;
        }
        
        #sidebar {
            min-width: 260px;
            max-width: 260px;
            background-color: var(--sidebar-bg); /* Menggunakan warna gelap netral */
            color: #fff;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            z-index: 1040;
        }
        
        #sidebar .sidebar-header {
            padding: 24px 20px;
            background: rgba(0, 0, 0, 0.15);
            font-weight: 700;
            border-bottom: 1px solid rgba(255,255,255,0.03);
            letter-spacing: 0.5px;
        }
        
        #sidebar ul.components {
            padding: 15px 0;
        }
        
        #sidebar ul li a {
            padding: 14px 20px;
            font-size: 0.95em;
            display: block;
            color: rgba(255,255,255,0.7);
            text-decoration: none;
            transition: all 0.2s;
            font-weight: 600;
        }
        
        #sidebar ul li a:hover, #sidebar ul li.active > a {
            color: #fff;
            background: rgba(255, 255, 255, 0.08);
            border-left: 4px solid var(--accent-green);
        }
        
        /* Area Konten Utama */
        #content {
            flex: 1;
            width: 100%;
            min-height: 100vh;
            background-color: var(--light-bg);
            display: flex;
            flex-direction: column;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            min-width: 0; /* Mencegah flex-item melar melebihi viewport */
        }
        
        .top-navbar {
            background-color: #fff !important;
            border-radius: 15px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.02);
            padding: 12px 20px;
            margin: 20px 20px 10px 20px;
        }
        
        .main-body {
            padding: 10px 20px 20px 20px;
            flex: 1;
        }
        
        .main-footer {
            background-color: #fff;
            padding: 15px 20px;
            border-top: 1px solid rgba(0,0,0,0.05);
            margin-top: 30px;
            font-size: 0.9em;
        }

        /* Overlay gelap saat sidebar aktif di mobile */
        .sidebar-overlay {
            display: none;
            position: fixed;
            width: 100vw;
            height: 100vh;
            background: rgba(0, 0, 0, 0.4);
            z-index: 1030;
            top: 0;
            left: 0;
        }

        /* ==========================================
           --- GLOBAL COMPONENTS STYLING ---
           ========================================== */
        .card-custom {
            background: #ffffff;
            border: none;
            border-radius: 15px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.03);
            padding: 24px;
            margin-bottom: 25px;
        }
        .page-title {
            font-weight: 700;
            color: var(--primary-green);
            margin-bottom: 0;
        }
        .btn-custom-primary {
            background-color: var(--accent-green);
            color: #ffffff;
            border: none;
            font-weight: 600;
            padding: 10px 20px;
            border-radius: 10px;
            transition: all 0.2s ease-in-out;
        }
        .btn-custom-primary:hover {
            background-color: var(--primary-green);
            color: #ffffff;
        }
        .table-custom {
            width: 100%;
            margin-bottom: 0;
            vertical-align: middle;
        }
        .table-custom thead th,
        .table thead.table-light th,
        .table thead.table-dark-custom th {
            background-color: #1e293b !important;
            color: #f8fafc !important;
            font-weight: 700;
            text-transform: uppercase;
            font-size: 0.8rem;
            letter-spacing: 0.5px;
            padding: 12px 14px;
            border-bottom: 2px solid #0f172a !important;
            vertical-align: middle;
        }
        .table-custom tbody td,
        .table tbody td {
            padding: 14px 14px;
            border-bottom: 1px solid #edf2f7;
            vertical-align: middle;
        }

        /* In-Table Column Dropdown Filter Styling */
        .th-filter-btn {
            color: #f8fafc !important;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 5px;
            font-weight: 700;
            font-size: 0.8rem;
            cursor: pointer;
            transition: all 0.2s ease;
        }
        .th-filter-btn:hover {
            color: #34d399 !important;
        }
        .th-filter-btn.active-filter {
            color: #34d399 !important;
        }
        .th-filter-badge {
            background-color: #34d399;
            color: #064e3b;
            font-size: 0.65rem;
            padding: 2px 6px;
            border-radius: 9999px;
            font-weight: 800;
        }
        .dropdown-menu-filter {
            border-radius: 10px;
            border: 1px solid rgba(0,0,0,0.08);
            box-shadow: 0 10px 25px rgba(0,0,0,0.15);
            padding: 6px 0;
            min-width: 190px;
            z-index: 1055;
        }
        .dropdown-menu-filter .dropdown-item {
            font-size: 0.82rem;
            padding: 7px 14px;
            color: #334155;
            font-weight: 500;
            display: flex;
            align-items: center;
            justify-content: space-between;
            transition: all 0.15s ease;
        }
        .dropdown-menu-filter .dropdown-item:hover {
            background-color: #f1f5f9;
            color: #0f172a;
        }
        .dropdown-menu-filter .dropdown-item.active {
            background-color: #2d6a4f !important;
            color: #ffffff !important;
            font-weight: 600;
        }

        /* ==========================================
           --- MEDIA QUERY RESPONSIVE (DESKTOP vs HP) ---
           ========================================== */
        
        /* Mode Desktop (Layar Lebar) */
        @media (min-width: 769px) {
            #sidebar.toggled {
                margin-left: -260px; /* Sembunyikan ke kiri kalau di-toggle di desktop */
            }
        }

        /* Mode Mobile / Tablet (Layar HP) */
        @media (max-width: 768px) {
            #sidebar {
                margin-left: -260px; /* Default tersembunyi di HP */
                position: fixed;
                height: 100vh;
            }
            /* Muncul melayang dari kiri jika di-toggle di HP */
            #sidebar.toggled {
                margin-left: 0;
            }
            .sidebar-overlay.active {
                display: block; /* Munculkan overlay gelap */
            }
            .top-navbar {
                margin: 10px 10px 5px 10px;
                padding: 10px;
            }
            .main-body {
                padding: 10px;
            }
            .card-custom {
                padding: 16px;
                border-radius: 10px;
            }
            /* Judul halaman mengecil sedikit di HP biar muat */
            .page-title {
                font-size: 1.35rem;
            }
        }

        /* Styling Auth/Login */
            .login-page {
                background: linear-gradient(135deg, #0f2027 0%, #203a43 50%, #2c5364 100%);
                min-height: 100vh;
                display: flex;
                align-items: center;
                justify-content: center;
                padding: 15px;
            }
        .login-card {
            background: rgba(255, 255, 255, 0.85);
            backdrop-filter: blur(10px);
            border: none;
            border-radius: 20px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.05);
            width: 100%;
            max-width: 400px;
        }
    </style>
</head>
<body>
    <div id="app">
        @guest
            <div class="login-page">
                @yield('content')
            </div>
        @else
            <div class="wrapper">
                
                <div id="sidebarOverlay" class="sidebar-overlay"></div>
                
               <nav id="sidebar">
                    <div class="sidebar-header d-flex align-items-center justify-content-between">
                        <div class="d-flex align-items-center">
                            <img src="{{ asset('images/Logo_Damarindo.png') }}" alt="Logo Damarindo" height="32" class="me-2"> 
                            <span class="text-white fw-bold">INVENTARIS DAMARINDO</span>
                        </div>
                    </div>

                    <ul class="list-unstyled components">
                        <!-- Dasbor -->
                        @can('view-dashboard')
                        <li class="{{ Request::is('home') ? 'active' : '' }}">
                            <a href="{{ url('/home') }}"><i class="bi bi-speedometer2 me-2"></i> Dasbor</a>
                        </li>
                        @endcan

                        <!-- Manajemen Pengguna -->
                        @can('view-users')
                        <li class="{{ Request::is('users*') ? 'active' : '' }}">
                            <a href="{{ route('users.index') }}"><i class="bi bi-people me-2"></i> Pengguna</a>
                        </li>
                        @endcan

                        <!-- Data Master -->
                        @if(auth()->user()->can('view-bahan') || auth()->user()->can('view-supplier'))
                        @can('view-bahan')
                        <li class="{{ Request::is('bahans*') ? 'active' : '' }}">
                            <a href="{{ route('bahans.index') }}"><i class="bi bi-box-seam me-2"></i> Bahan</a>
                        </li>
                        @endcan
                        @can('view-supplier')
                        <li class="{{ Request::is('suppliers*') ? 'active' : '' }}">
                            <a href="{{ route('suppliers.index') }}"><i class="bi bi-truck me-2"></i> Pemasok</a>
                        </li>
                        @endcan
                        @endif

                        <!-- 1. Grup: Stok Real-time -->
                        @if(auth()->user()->can('view-stok-bahan') || auth()->user()->can('view-stok-barang-jadi'))
                        @php
                            $isStokActive = Request::is('realtime-stok*') || Request::is('produk-jadi*');
                        @endphp
                        <li class="{{ $isStokActive ? 'active' : '' }}">
                            <a href="#stokSubmenu" data-bs-toggle="collapse" aria-expanded="{{ $isStokActive ? 'true' : 'false' }}" class="dropdown-toggle d-flex justify-content-between align-items-center">
                                <span><i class="bi bi-cpu-fill me-2"></i> Stok Real-time</span>
                            </a>
                            <ul class="collapse list-unstyled ps-3 {{ $isStokActive ? 'show' : '' }}" id="stokSubmenu">
                                @can('view-stok-bahan')
                                <li class="{{ Request::is('realtime-stok*') ? 'active' : '' }}">
                                    <a href="{{ route('realtime.index') }}"><i class="bi bi-archive me-2"></i> Stok Bahan Baku</a>
                                </li>
                                @endcan
                                @can('view-stok-barang-jadi')
                                <li class="{{ Request::is('produk-jadi*') ? 'active' : '' }}">
                                    <a href="{{ route('produk-jadi.index') }}"><i class="bi bi-boxes me-2"></i> Stok Barang Jadi</a>
                                </li>
                                @endcan
                            </ul>
                        </li>
                        @endif

                        <!-- 2. Grup: Barang Masuk -->
                        @if(auth()->user()->can('view-pengadaan') || auth()->user()->can('view-barang-masuk'))
                        @php
                            $isMasukActive = Request::is('pengadaans*') || Request::is('barang-masuk*');
                        @endphp
                        <li class="{{ $isMasukActive ? 'active' : '' }}">
                            <a href="#barangMasukSubmenu" data-bs-toggle="collapse" aria-expanded="{{ $isMasukActive ? 'true' : 'false' }}" class="dropdown-toggle d-flex justify-content-between align-items-center">
                                <span><i class="bi bi-inbox-fill me-2"></i> Barang Masuk</span>
                            </a>
                            <ul class="collapse list-unstyled ps-3 {{ $isMasukActive ? 'show' : '' }}" id="barangMasukSubmenu">
                                @can('view-pengadaan')
                                <li class="{{ Request::is('pengadaans*') ? 'active' : '' }}">
                                    <a href="{{ route('pengadaans.index') }}"><i class="bi bi-cart-plus me-2"></i> Pengadaan</a>
                                </li>
                                @endcan
                                @can('view-barang-masuk')
                                <li class="{{ Request::is('barang-masuk*') ? 'active' : '' }}">
                                    <a href="{{ route('barang-masuk.index') }}"><i class="bi bi-clipboard-check me-2"></i> Barang Masuk</a>
                                </li>
                                @endcan
                            </ul>
                        </li>
                        @endif

                        <!-- 3. Grup: Barang Keluar -->
                        @if(auth()->user()->can('view-produksi') || auth()->user()->can('view-pengeluaran'))
                        @php
                            $isKeluarActive = Request::is('produksi*') || Request::is('pengeluaran-barang-jadi*');
                        @endphp
                        <li class="{{ $isKeluarActive ? 'active' : '' }}">
                            <a href="#barangKeluarSubmenu" data-bs-toggle="collapse" aria-expanded="{{ $isKeluarActive ? 'true' : 'false' }}" class="dropdown-toggle d-flex justify-content-between align-items-center">
                                <span><i class="bi bi-send-fill me-2"></i> Barang Keluar</span>
                            </a>
                            <ul class="collapse list-unstyled ps-3 {{ $isKeluarActive ? 'show' : '' }}" id="barangKeluarSubmenu">
                                @can('view-produksi')
                                <li class="{{ Request::is('produksi*') ? 'active' : '' }}">
                                    <a href="{{ route('produksi.index') }}"><i class="bi bi-gear-wide-connected me-2"></i> Produksi</a>
                                </li>
                                @endcan
                                @can('view-pengeluaran')
                                <li class="{{ Request::is('pengeluaran-barang-jadi*') ? 'active' : '' }}">
                                    <a href="{{ route('pengeluaran-barang-jadi.index') }}"><i class="bi bi-box-arrow-up-right me-2"></i> Pengeluaran Barang Jadi</a>
                                </li>
                                @endcan
                            </ul>
                        </li>
                        @endif

                        <!-- Laporan -->
                        @can('access-laporan')
                        <li class="{{ Request::is('laporan*') ? 'active' : '' }}">
                            <a href="{{ route('laporan.index') }}"><i class="bi bi-printer-fill me-2"></i> Cetak Laporan</a>
                        </li>
                        @endcan
                    </ul>
                </nav>

                <div id="content">
                    
                    <nav class="navbar navbar-expand navbar-light top-navbar">
                        <div class="container-fluid p-0 d-flex align-items-center justify-content-between">
                            
                            <button type="button" id="sidebarCollapse" class="btn btn-light border shadow-sm">
                                <i class="bi bi-list fs-5"></i>
                            </button>
                            
                            <div class="d-flex align-items-center ms-auto">
                                <span class="fw-bold text-dark me-3 d-none d-md-inline">
                                    <i class="bi bi-person-circle me-1 text-muted"></i> {{ Auth::user()->name }}
                                </span>
                                
                                <a class="btn btn-sm btn-outline-danger px-3 rounded-pill" href="{{ route('logout') }}"
                                   onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                                    <i class="bi bi-box-arrow-right me-1"></i> <span class="d-none d-sm-inline">Keluar</span>
                                </a>
                                <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                                    @csrf
                                </form>
                            </div>

                        </div>
                    </nav>

                    <div class="main-body">
                        @yield('content')
                    </div>

                    <footer class="main-footer text-center text-muted">
                        <div>&copy; {{ date('Y') }} <strong>PT. Damarindo Reka Kimia</strong>. Hak cipta dilindungi.</div>
                    </footer>

                </div>
            </div>
        @endguest
    </div>

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script>
        document.addEventListener("DOMContentLoaded", function() {
            // ==========================================
            // A. CORE SIDEBAR TOGGLE MECHANISM (BAWAAN)
            // ==========================================
            const btnToggle = document.getElementById('sidebarCollapse');
            const sidebar = document.getElementById('sidebar');
            const overlay = document.getElementById('sidebarOverlay');

            function toggleSidebar() {
                sidebar.classList.toggle('toggled');
                overlay.classList.toggle('active');
            }

            if (btnToggle && sidebar && overlay) {
                btnToggle.addEventListener('click', function(e) {
                    e.stopPropagation();
                    toggleSidebar();
                });
                overlay.addEventListener('click', toggleSidebar);
            }

            // ==========================================
            // B. GLOBAL LIVE SEARCH WITH DEBOUNCE 
            // ==========================================
            const inputSearch = document.getElementById('input-pencarian');
            const formSearch = document.getElementById('form-pencarian');

            if (inputSearch && formSearch) {
                let timer;
                inputSearch.addEventListener('input', function () {
                    clearTimeout(timer);
                    timer = setTimeout(function () {
                        formSearch.submit();
                    }, 500); // Jeda setengah detik sebelum hit server
                });

                // Cerdas Autofocus: Menjaga posisi kursor teks agar tidak mental ke depan pas reload page
                if (inputSearch.value !== '') {
                    const val = inputSearch.value;
                    inputSearch.value = '';
                    inputSearch.focus();
                    inputSearch.value = val;
                }
            }

            // ==========================================
            // C. GLOBAL CONFIRMATION ACTIONS (EVENT DELEGATION)
            // ==========================================
            document.body.addEventListener('click', function(e) {
                // 1. Delete confirmation
                const btnDelete = e.target.closest('.btn-delete');
                if (btnDelete) {
                    e.preventDefault();
                    const id = btnDelete.getAttribute('data-id');
                    Swal.fire({
                        title: 'Apakah Anda yakin?',
                        text: "Data ini beserta relasi terkait akan dihapus permanen dari sistem!",
                        icon: 'warning',
                        showCancelButton: true,
                        confirmButtonColor: '#d33',
                        cancelButtonColor: '#6c757d',
                        confirmButtonText: 'Ya, Hapus!',
                        cancelButtonText: 'Batal'
                    }).then((result) => {
                        if (result.isConfirmed) {
                            const deleteForm = document.getElementById(`delete-form-${id}`);
                            if (deleteForm) {
                                deleteForm.submit();
                            } else {
                                const parentForm = btnDelete.closest('form');
                                if (parentForm) parentForm.submit();
                            }
                        }
                    });
                    return;
                }

                // 2. Generic Action confirmation button (.btn-confirm-action or form submit)
                const btnConfirm = e.target.closest('.btn-confirm-action');
                if (btnConfirm) {
                    e.preventDefault();
                    const title = btnConfirm.getAttribute('data-confirm-title') || 'Konfirmasi Aksi';
                    const text = btnConfirm.getAttribute('data-confirm-text') || 'Apakah Anda yakin ingin memproses aksi ini?';
                    const icon = btnConfirm.getAttribute('data-confirm-icon') || 'question';
                    const confirmColor = btnConfirm.getAttribute('data-confirm-btn-color') || '#198754';
                    const confirmText = btnConfirm.getAttribute('data-confirm-btn-text') || 'Ya, Lanjutkan';
                    const form = btnConfirm.closest('form');

                    Swal.fire({
                        title: title,
                        text: text,
                        icon: icon,
                        showCancelButton: true,
                        confirmButtonColor: confirmColor,
                        cancelButtonColor: '#6c757d',
                        confirmButtonText: confirmText,
                        cancelButtonText: 'Batal'
                    }).then((result) => {
                        if (result.isConfirmed && form) {
                            form.submit();
                        }
                    });
                }
            });
        });
    </script>

    {{-- NOTIFIKASI SAKTI FLASH SESSION --}}
    @if(session('success'))
    <script>
        Swal.fire({
            icon: 'success',
            title: 'Berhasil!',
            text: "{!! session('success') !!}",
            timer: 3000,
            showConfirmButton: false
        });
    </script>
    @endif

    @if(session('error'))
    <script>
        Swal.fire({
            icon: 'error',
            title: 'Gagal!',
            text: "{!! session('error') !!}",
        });
    </script>
    @endif

    @if(session('warning'))
    <script>
        Swal.fire({
            icon: 'warning',
            title: 'Peringatan!',
            text: "{!! session('warning') !!}",
        });
    </script>
    @endif

    @stack('scripts')
</body>
</html>