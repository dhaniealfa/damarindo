@extends('layouts.app')

@section('content')
<div class="container-fluid">
    {{-- Header Section --}}
    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
        <div>
            <h4 class="fw-bold text-dark mb-1">Real-time Stok Bahan Baku</h4>
            <p class="text-muted small mb-0">Pantau sirkulasi keluar masuk barang serta kelola stock opname closing bulanan.</p>
        </div>
        <div class="d-flex gap-2 flex-wrap align-items-center">
            {{-- Form Dropdown Cetak PDF Laporan Bulanan / Closing --}}
            <form action="{{ route('realtime.downloadPdf') }}" method="GET" target="_blank" class="d-flex gap-2 align-items-center bg-white p-1.5 rounded-3 shadow-sm border">
                <select name="periode" class="form-select form-select-sm fw-bold border-0" style="width: 160px;" required>
                    <option value="{{ $bulanAktifValue }}">{{ $bulanAktifStr }} (Live)</option>
                    @foreach($listHistoryBulan as $history)
                        @if($history->bulan_tahun !== $bulanAktifValue)
                            @php
                                \Carbon\Carbon::setLocale('id');
                                $namaBulanHist = \Carbon\Carbon::parse($history->bulan_tahun . '-01')->translatedFormat('F Y');
                            @endphp
                            <option value="{{ $history->bulan_tahun }}">{{ $namaBulanHist }}</option>
                        @endif
                    @endforeach
                </select>
                <button type="submit" class="btn btn-outline-danger btn-sm fw-bold px-3" title="Cetak Laporan Resmi Bulanan">
                    <i class="bi bi-file-earmark-pdf-fill me-1"></i> Cetak PDF
                </button>
            </form>

            {{-- Tombol Pemicu Modal Closing + Opname --}}
            @can('closing-stok-bulanan')
            <button type="button" class="btn btn-success fw-bold px-3 shadow-sm d-flex align-items-center" data-bs-toggle="modal" data-bs-target="#modalClosingOpname">
                <i class="bi bi-calendar-check-fill me-2"></i> Closing Periode Bulan Ini
            </button>
            @endcan
        </div>
    </div>

    {{-- Notification System --}}
    @if (session('error'))
        <div class="alert alert-danger alert-dismissible fade show rounded-3 shadow-sm" role="alert">
            <i class="bi bi-exclamation-triangle-fill me-2"></i> {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    @if (session('error_closing'))
        <div class="alert alert-warning alert-dismissible fade show rounded-3 shadow-sm border-warning-subtle" role="alert">
            <i class="bi bi-info-circle-fill me-2"></i> {{ session('error_closing') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    {{-- Header Pencarian dan Entries Halaman --}}
    <div class="mb-3">
        {{-- Datatable Header (Tampilkan XX Data & Input Search Kanan) --}}
        @include('layouts.datatable-header', ['collection' => $bahans])

        {{-- Baris Aksi Kanan: Tombol Cetak Data + Badge Periode Aktif --}}
        <div class="d-flex justify-content-end align-items-center gap-2 mt-2">
            {{-- Tombol Cetak Data --}}
            <a href="{{ route('realtime.cetak', request()->all()) }}" target="_blank" class="btn btn-outline-danger btn-sm fw-bold px-3 shadow-sm d-flex align-items-center" title="Cetak Rekap Berdasarkan Filter Status Stok Aktif">
                <i class="bi bi-printer-fill me-1.5"></i> Cetak Data
            </a>

            {{-- Badge Periode Aktif --}}
            <span class="badge bg-primary-subtle text-primary border border-primary-subtle px-3 py-2 rounded-pill fw-bold fs-7 shadow-sm">
                <i class="bi bi-calendar3 me-1.5"></i> Periode Aktif: {{ $bulanAktifStr }}
            </span>
        </div>
    </div>

    {{-- Main Datatable Card --}}
    <div class="card border-0 shadow-sm rounded-3">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light text-muted small fw-bold">
                        <tr>
                            <th class="ps-4 py-3" style="width: 50px;">NO</th>
                            <th class="py-3" style="width: 220px;">NAMA BAHAN</th>
                            <th class="py-3 text-end" style="width: 140px;">STOK AWAL BULAN</th>
                            <th class="py-3 text-end" style="width: 140px;">TOTAL MASUK</th>
                            <th class="py-3 text-end" style="width: 140px;">TOTAL PRODUKSI</th>
                            <th class="py-3 text-end" style="width: 140px;">STOK AKHIR (LIVE)</th>
                            <th class="py-3 text-end" style="width: 130px;">BATAS MINIMUM</th>
                            
                            {{-- FILTER STATUS STOK --}}
                            <th class="py-3 text-center" style="width: 160px;">
                                <div class="dropdown d-inline-block">
                                    <a class="th-filter-btn {{ request('status_stok') ? 'active-filter' : '' }}" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                                        <span>STATUS STOK</span>
                                        <i class="bi bi-chevron-down"></i>
                                        @if(request('status_stok'))
                                            <span class="th-filter-badge">✓</span>
                                        @endif
                                    </a>
                                    <ul class="dropdown-menu dropdown-menu-filter shadow-sm">
                                        <li><a class="dropdown-item {{ !request('status_stok') ? 'active' : '' }}" href="{{ request()->fullUrlWithQuery(['status_stok' => null]) }}">Semua Status</a></li>
                                        <li><a class="dropdown-item {{ request('status_stok') == 'Tersedia' ? 'active' : '' }}" href="{{ request()->fullUrlWithQuery(['status_stok' => 'Tersedia']) }}">Tersedia</a></li>
                                        <li><a class="dropdown-item {{ request('status_stok') == 'Menipis' ? 'active' : '' }}" href="{{ request()->fullUrlWithQuery(['status_stok' => 'Menipis']) }}">Menipis</a></li>
                                        <li><a class="dropdown-item {{ request('status_stok') == 'Habis' ? 'active' : '' }}" href="{{ request()->fullUrlWithQuery(['status_stok' => 'Habis']) }}">Habis</a></li>
                                    </ul>
                                </div>
                            </th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($bahans as $index => $bahan)
                        <tr>
                            <td class="ps-4 text-muted small fw-bold">
                                {{ method_exists($bahans, 'firstItem') ? $bahans->firstItem() + $index : $index + 1 }}
                            </td>
                            <td>
                                <div class="fw-bold text-dark">{{ $bahan->nama_bahan }}</div>
                            </td>
                            <td class="text-end fw-bold text-secondary">
                                {{ number_format($bahan->calculated_stok_awal, 0, ',', '.') }} <small class="text-muted">{{ $bahan->satuan_bahan }}</small>
                            </td>
                            <td class="text-end text-success fw-bold">
                                + {{ number_format($bahan->calculated_total_masuk, 0, ',', '.') }} <small class="text-muted">{{ $bahan->satuan_bahan }}</small>
                            </td>
                            <td class="text-end text-danger fw-bold">
                                - {{ number_format($bahan->calculated_total_produksi, 0, ',', '.') }} <small class="text-muted">{{ $bahan->satuan_bahan }}</small>
                            </td>
                            <td class="text-end fw-extrabold text-primary bg-light">
                                {{ number_format($bahan->calculated_stok_akhir, 0, ',', '.') }} <small>{{ $bahan->satuan_bahan }}</small>
                            </td>
                            <td class="text-end fw-bold text-muted">
                                {{ number_format($bahan->stokmin_bahan ?? 0, 0, ',', '.') }} <small>{{ $bahan->satuan_bahan }}</small>
                            </td>
                            <td class="text-center">
                                <span class="badge {{ $bahan->badge_status_live ?? 'bg-secondary' }} fw-bold px-3 py-1.5 rounded-2 fs-7 shadow-sm">
                                    {{ $bahan->status_stok_live ?? 'Tidak Diketahui' }}
                                </span>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="8" class="text-center py-5 text-muted">
                                <i class="bi bi-box-seam d-block display-6 mb-2 text-secondary"></i>
                                Belum ada data sirkulasi stok yang tersimpan.
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    {{-- LINK PAGINATION --}}
    <div class="d-flex justify-content-end mt-3 px-1">
        @if ($bahans->hasPages())
            {{ $bahans->withQueryString()->links('pagination::bootstrap-5') }}
        @else
            <nav>
                <ul class="pagination pagination-sm mb-0">
                    <li class="page-item disabled"><span class="page-link">Sebelumnya</span></li>
                    <li class="page-item active"><span class="page-link">1</span></li>
                    <li class="page-item disabled"><span class="page-link">Selanjutnya</span></li>
                </ul>
            </nav>
        @endif
    </div>
</div>

{{-- MODAL INPUT STOCK OPNAME & CLOSING PERIODE --}}
<div class="modal fade" id="modalClosingOpname" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="modalClosingOpnameLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-scrollable">
        <div class="modal-content border-0 shadow">
            <div class="modal-header bg-dark text-white py-3">
                <h5 class="modal-title fw-bold" id="modalClosingOpnameLabel">
                    <i class="bi bi-pencil-square me-2 text-warning"></i> Form Stock Opname Fisik & Closing Periode
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="form-closing" action="{{ route('realtime.closing') }}" method="POST">
                @csrf
                <div class="modal-body px-4">
                    <div class="alert alert-warning border-warning-subtle small text-dark d-flex align-items-start mb-3">
                        <i class="bi bi-exclamation-triangle-fill me-2 fs-5 text-warning"></i>
                        <div>
                            <strong>PENTING:</strong> Isi kolom di bawah sesuai dengan jumlah fisik barang riil saat ini di dalam gudang. Jika dikosongkan, sistem otomatis menganggap nilai fisik sama dengan nilai perhitungan sistem berjalan.
                        </div>
                    </div>
                    
                    <div class="table-responsive">
                        <table class="table table-sm table-bordered align-middle text-center small mb-0">
                            <thead class="table-secondary fw-bold text-dark">
                                <tr>
                                    <th style="width: 50px;">NO</th>
                                    <th class="text-start">NAMA BAHAN BAKU</th>
                                    <th style="width: 140px;">STOK SISTEM</th>
                                    <th style="width: 180px;">STOK FISIK GUDANG</th>
                                    <th style="width: 80px;">SATUAN</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($allBahansForOpname as $idx => $itemOpname)
                                <tr>
                                    <td>{{ $idx + 1 }}</td>
                                    <td class="text-start fw-bold text-dark">{{ $itemOpname->nama_bahan }}</td>
                                    <td class="bg-light text-end pe-3 fw-bold text-secondary">
                                        {{ number_format($itemOpname->stok_sistem, 0, ',', '.') }}
                                    </td>
                                    <td class="p-1">
                                        <input type="number" name="stok_fisik[{{ $itemOpname->id }}]" 
                                               class="form-control form-control-sm text-end fw-bold px-3 text-primary border-primary-subtle" 
                                               placeholder="{{ $itemOpname->stok_sistem }}" min="0">
                                    </td>
                                    <td class="text-muted text-center small">{{ $itemOpname->satuan_bahan }}</td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
                <div class="modal-footer bg-light py-2 px-4">
                    <button type="button" class="btn btn-secondary btn-sm fw-bold px-3" data-bs-dismiss="modal">Batal</button>
                    <button type="button" id="btn-submit-closing" class="btn btn-danger btn-sm fw-bold px-3">
                        <i class="bi bi-lock-fill me-1"></i> Kunci & Tutup Buku Periode
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    document.addEventListener("DOMContentLoaded", function() {
        // 1. Konfirmasi SweetAlert2 sebelum submit Form Stock Opname & Closing Periode
        const btnSubmitClosing = document.getElementById('btn-submit-closing');
        if (btnSubmitClosing) {
            btnSubmitClosing.addEventListener('click', function(e) {
                Swal.fire({
                    title: 'Apakah Anda yakin?',
                    text: 'Aksi ini akan mengunci saldo stok opname bulan ini menjadi saldo awal bulan berikutnya secara permanen!',
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#198754',
                    cancelButtonColor: '#6c757d',
                    confirmButtonText: 'Ya, Kunci & Tutup Buku!',
                    cancelButtonText: 'Batal'
                }).then((result) => {
                    if (result.isConfirmed) {
                        document.getElementById('form-closing').submit();
                    }
                });
            });
        }

        // 2. Alert Success jika proses closing berhasil
        const successClosingMessage = "{{ session('success_closing') ?? '' }}";
        if (successClosingMessage !== '') {
            Swal.fire({
                title: 'Berhasil!',
                text: successClosingMessage,
                icon: 'success',
                confirmButtonColor: '#198754'
            });
        }

        // 3. Ambil data dengan metode JSON mentah yang aman dari serangan SyntaxError
        try {
            const items = @json($bahans->items());

            let listBahanKritis = [];
            items.forEach(bahan => {
                if (bahan) {
                    const minStok = bahan.stokmin_bahan ? parseInt(bahan.stokmin_bahan) : 0;
                    const stokAkhir = bahan.calculated_stok_akhir ? parseInt(bahan.calculated_stok_akhir) : 0;
                    
                    // Trigger alert apabila statusnya "Menipis" atau "Habis"
                    if (stokAkhir <= minStok) {
                        listBahanKritis.push(`<li><strong>${bahan.nama_bahan || 'Bahan'}</strong> (Sisa: ${stokAkhir} / Min: ${minStok})</li>`);
                    }
                }
            });

            // 4. Auto Close Warning Pop-up lewat timer 5 detik
            if (listBahanKritis.length > 0) {
                Swal.fire({
                    title: 'Peringatan Stok Kritis!',
                    html: `<div class="text-start mt-2">Beberapa bahan baku berikut telah menyentuh atau berada di bawah batas minimum:<br><ul class="mt-2 mb-0 ps-3">${listBahanKritis.join('')}</ul></div>`,
                    icon: 'warning',
                    position: 'center',
                    showConfirmButton: false, 
                    timer: 5000, 
                    timerProgressBar: true,
                    didOpen: (toast) => {
                        toast.addEventListener('mouseenter', Swal.stopTimer)
                        toast.addEventListener('mouseleave', Swal.resumeTimer)
                    }
                });
            }
        } catch (e) {
            console.error("Gagal memproses data pop-up peringatan bahan baku:", e);
        }
    });
</script>
@endpush