@extends('layouts.app')

@section('content')
<div class="container-fluid py-2">
    
    {{-- Header Dashboard --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="fw-bold text-dark mb-1">Dashboard</h4>
            <p class="text-muted small mb-0">Beranda / Dasbor</p>
        </div>
    </div>

    {{-- ROW 1: TOP STATS CARDS --}}
    <div class="row g-3 mb-4">
        {{-- Card Selamat Datang --}}
        <div class="col-md-6 col-xl-3">
            <div class="card border-0 shadow-sm rounded-3 h-100" style="background-color: #f4f6f9; border-left: 4px solid #dc3545 !important;">
                <div class="card-body d-flex justify-content-between align-items-center p-4">
                    <div>
                        <span class="text-muted small d-block mb-1">Selamat Datang,</span>
                        <h4 class="fw-bold text-dark mb-0">{{ Auth::user()->name ?? 'Pengguna' }} 👋</h4>
                    </div>
                    <div class="bg-white rounded-circle p-3 shadow-sm">
                        <i class="bi bi-person-fill text-danger fs-4"></i>
                    </div>
                </div>
            </div>
        </div>

        {{-- Card PR Butuh Approval --}}
        <div class="col-md-6 col-xl-3">
            <div class="card border-0 shadow-sm rounded-3 h-100" style="background-color: #fff9e6; border-left: 4px solid #ffc107 !important;">
                <div class="card-body d-flex justify-content-between align-items-center p-4">
                    <div>
                        <span class="text-muted small d-block mb-1">Persetujuan Pengadaaan</span>
                        <h3 class="fw-bold text-dark mb-0">{{ $prButuhApproval }} <span class="fs-6 fw-normal text-muted">Data</span></h3>
                    </div>
                    <div class="bg-white rounded-circle p-3 shadow-sm">
                        <i class="bi bi-file-earmark-text text-warning fs-4"></i>
                    </div>
                </div>
            </div>
        </div>

        {{-- Card Pengadaan Selesai --}}
        <div class="col-md-6 col-xl-3">
            <div class="card border-0 shadow-sm rounded-3 h-100" style="background-color: #e8f5e9; border-left: 4px solid #198754 !important;">
                <div class="card-body d-flex justify-content-between align-items-center p-4">
                    <div>
                        <span class="text-muted small d-block mb-1">Pengadaan Selesai</span>
                        <h3 class="fw-bold text-dark mb-0">{{ $pengadaanSelesai }} <span class="fs-6 fw-normal text-muted">Selesai</span></h3>
                    </div>
                    <div class="bg-white rounded-circle p-3 shadow-sm">
                        <i class="bi bi-check-circle text-success fs-4"></i>
                    </div>
                </div>
            </div>
        </div>

        {{-- Card Belum Diterima Logistik --}}
        <div class="col-md-6 col-xl-3">
            <div class="card border-0 shadow-sm rounded-3 h-100" style="background-color: #fdf2f2; border-left: 4px solid #dc3545 !important;">
                <div class="card-body d-flex justify-content-between align-items-center p-4">
                    <div>
                        <span class="text-muted small d-block mb-1">Belum Diterima Logistik</span>
                        <h3 class="fw-bold text-danger mb-0">{{ $belumDiterimaLogistik }} <span class="fs-6 fw-normal text-muted">Menunggu</span></h3>
                    </div>
                    <div class="bg-white rounded-circle p-3 shadow-sm">
                        <i class="bi bi-exclamation-triangle text-danger fs-4"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- ROW 2: GRAPH OVERVIEW & TOP COMMODITIES --}}
    <div class="row g-4 mb-4">
        {{-- Logistik & Inventory Overview (Chart) --}}
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm rounded-3 h-100">
                <div class="card-body p-4">
                    <h5 class="fw-bold text-dark mb-1">Ringkasan Logistik & Inventaris</h5>
                    <p class="text-muted small mb-4">Pemantauan Alur Masuk (Pengadaan) vs Hasil Produksi</p>
                    {{-- Titip data JSON PHP ke atribut HTML agar linter VS Code aman --}}
                    <div style="height: 300px; position: relative;">
                        <canvas id="overviewChart" 
                                data-masuk="{{ json_encode($chartMasuk) }}" 
                                data-produksi="{{ json_encode($chartProduksi) }}">
                        </canvas>
                    </div>
                </div>
            </div>
        </div>

        {{-- Komoditas Terpopuler Dapur / Gudang --}}
        <div class="col-lg-4">
            <div class="card border-0 shadow-sm rounded-3 h-100">
                <div class="card-body p-4">
                    <h5 class="fw-bold text-dark mb-1">Komoditas Bahan Baku Utama</h5>
                    <p class="text-muted small mb-4">Bahan baku dengan volume pemakaian tertinggi</p>
                    
                    <div class="d-flex flex-column gap-3">
                        @forelse($komoditasTerpopuler as $item)
                            <div class="d-flex align-items-center justify-content-between p-2 rounded-3 border">
                                <div class="d-flex align-items-center gap-3">
                                    <div class="bg-danger text-white rounded-circle d-flex align-items-center justify-content-center" style="width: 40px; height: 40px;">
                                        <i class="bi bi-droplet-fill"></i>
                                    </div>
                                    <div>
                                        <h6 class="fw-bold text-dark mb-0">{{ $item->nama_bahan }}</h6>
                                        <small class="text-muted">Satuan: {{ $item->satuan }}</small>
                                    </div>
                                </div>
                                <div class="text-end">
                                    <h6 class="fw-bold text-dark mb-0">{{ number_format($item->total_terpakai, 0, ',', '.') }}</h6>
                                    <small class="text-muted">Terpakai</small>
                                </div>
                            </div>
                        @empty
                            <div class="text-center py-4 text-muted small">
                                <i class="bi bi-inbox d-block fs-3 mb-2"></i> Belum ada data pemakaian produksi.
                            </div>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- ROW 3: RECENT ACTIVITIES & MINIMUM STOCKS --}}
    <div class="row g-4">
        {{-- Aktivitas Pengadaan Terbaru --}}
        <div class="col-lg-6">
            <div class="card border-0 shadow-sm rounded-3 h-100">
                <div class="card-body p-4">
                    <h5 class="fw-bold text-dark mb-4">Aktivitas Pengadaan Terbaru</h5>
                    
                    <div class="overflow-auto pe-1" style="max-height: 320px;">
                        <div class="d-flex flex-column gap-3">
                            @forelse($aktivitasTerbaru as $item)
                                <div class="d-flex gap-3 align-items-start border-bottom pb-3">
                                    <div class="bg-light rounded-circle p-2">
                                        <i class="bi bi-person-circle text-secondary fs-4"></i>
                                    </div>
                                    <div class="w-100">
                                        <div class="d-flex justify-content-between">
                                            <h6 class="fw-bold text-dark mb-1">{{ $item->id_pengadaan ? 'PGD-'.str_pad($item->id_pengadaan, 4, '0', STR_PAD_LEFT) : 'No Dokumen' }}</h6>
                                            <small class="text-muted">Oleh: <strong>{{ $item->nama_pemohon ?? $item->user->name ?? 'Staff' }}</strong></small>
                                        </div>
                                        
                                        {{-- Deskripsi Dinamis dari Controller --}}
                                        <p class="text-muted small mb-2">{{ $item->deskripsi_kustom }}</p>
                                        
                                        <div class="d-flex justify-content-between align-items-center">
                                            {{-- Badge Warna Dinamis --}}
                                            <span class="badge {{ $item->badge_color_kustom }} rounded-pill px-3">
                                                {{ $item->status_text_kustom }}
                                            </span>
                                            <small class="text-muted" style="font-size: 11px;">{{ \Carbon\Carbon::parse($item->created_at)->format('d M Y') }}</small>
                                        </div>
                                    </div>
                                </div>
                            @empty
                                <div class="text-center py-5 text-muted small">
                                    <i class="bi bi-folder-x d-block fs-2 mb-2"></i> Tidak ada riwayat aktivitas pengadaan.
                                </div>
                            @endforelse
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Bahan Baku di Bawah Batas Minimum --}}
        <div class="col-lg-6">
            <div class="card border-0 shadow-sm rounded-3 h-100">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <h5 class="fw-bold text-dark mb-0">Bahan Baku di Bawah Batas Minimum</h5>
                        <span class="badge bg-danger-subtle text-danger fw-bold rounded-3">Prioritas Pengadaan Ulang</span>
                    </div>

                    <div class="table-responsive">
                        <table class="table table-hover align-middle border-0">
                            <thead class="table-light text-muted small">
                                <tr>
                                    <th class="border-0">Nama Bahan</th>
                                    <th class="border-0 text-center">Stok Real-time</th>
                                    <th class="border-0 text-center">Batas Minimum</th>
                                    <th class="border-0 text-center">Tindakan</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($bahanBakuKritis as $bahan)
                                    <tr>
                                        <td class="fw-bold text-dark">
                                            <i class="bi bi-x-circle-fill text-danger me-2"></i> {{ $bahan->nama_bahan }}
                                        </td>
                                        <td class="text-center fw-bold text-danger">
                                            {{ number_format($bahan->stok_realtime , 0, ',', '.') }} <span class="text-muted small fw-normal">{{ $bahan->satuan }}</span>
                                        </td>
                                        <td class="text-center text-muted">
                                            {{ number_format($bahan->batas_minimum, 0, ',', '.') }}
                                        </td>
                                        <td class="text-center">
                                            <span class="badge bg-danger-subtle text-danger border border-danger-subtle rounded-3">Menipis</span>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="text-center text-muted small py-4">
                                            <i class="bi bi-shield-check text-success fs-3 d-block mb-2"></i> Aman! Semua stok bahan baku di atas batas minimum.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- SCRIPT GRAPH CHART.JS --}}
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    const canvasElement = document.getElementById('overviewChart');
    const ctx = canvasElement.getContext('2d');
    
    // Ambil data murni JavaScript (VS Code Linter auto tersenyum lebar tanpa error)
    const dataMasuk = JSON.parse(canvasElement.getAttribute('data-masuk') || '[]');
    const dataProduksi = JSON.parse(canvasElement.getAttribute('data-produksi') || '[]');

    new Chart(ctx, {
        type: 'bar',
        data: {
            labels: ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'],
            datasets: [
                {
                    label: 'Masuk',
                    data: dataMasuk,
                    backgroundColor: '#4f8bf9',
                    borderRadius: 4,
                },
                {
                    label: 'Produksi',
                    data: dataProduksi,
                    backgroundColor: '#12dca9',
                    borderRadius: 4,
                }
            ]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { display: true, position: 'top' }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    grid: { color: '#f1f1f1' }
                },
                x: {
                    grid: { display: false }
                }
            }
        }
    });
</script>
@endsection