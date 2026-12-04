@extends('layouts.app')

@section('content')
<div class="container-fluid">
    {{-- --- HEADER HALAMAN --- --}}
    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
        <div>
            <h4 class="fw-bold text-dark mb-1">Siklus Pengadaan Bahan Baku</h4>
            <p class="text-muted small mb-0">Kelola proses pengajuan, persetujuan, dan penerbitan Permintaan & Pesanan Pembelian.</p>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('pengadaans.cetak', request()->all()) }}" target="_blank" class="btn btn-outline-danger fw-bold px-3 shadow-sm d-flex align-items-center">
                <i class="bi bi-printer-fill me-2"></i> Cetak Data
            </a>
            @can('create-pengadaan')
            <button type="button" class="btn btn-success fw-bold px-3 shadow-sm d-flex align-items-center" data-bs-toggle="modal" data-bs-target="#modalTambahPengadaan">
                <i class="bi bi-plus-circle-fill me-2"></i> Buat Pengadaan Baru
            </button>
            @endcan
        </div>
    </div>

    {{-- --- NOTIFIKASI ERROR VALIDASI LARAVEL --- --}}
    @if ($errors->any())
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    {{-- INJECT SEARCH & ENTRIES HEADER DI SINI --}}
    @include('layouts.datatable-header', ['collection' => $pengadaans])

    {{-- --- TABEL DATA PENGADAAN --- --}}
    <div class="card border-0 shadow-sm rounded-3">
        <div class="card-body p-0">
            <div class="table-responsive w-full">
                <table class="table table-hover align-middle mb-0 w-100">
                    <thead class="table-light text-muted small fw-bold">
                        <tr>
                            <th class="ps-4 py-3" style="width: 50px;">NO</th>
                            <th class="py-3" style="width: 140px;">KODE PENGADAAN</th>
                            
                            {{-- FILTER TANGGAL PENGAJUAN --}}
                            <th class="py-3" style="width: 160px;">
                                <div class="dropdown">
                                    <a class="th-filter-btn {{ request('date_filter') ? 'active-filter' : '' }}" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                                        <span>TANGGAL</span>
                                        <i class="bi bi-chevron-down"></i>
                                        @if(request('date_filter'))
                                            <span class="th-filter-badge">✓</span>
                                        @endif
                                    </a>
                                    <ul class="dropdown-menu dropdown-menu-filter shadow-sm">
                                        <li><a class="dropdown-item {{ !request('date_filter') ? 'active' : '' }}" href="{{ request()->fullUrlWithQuery(['date_filter' => null]) }}">Semua Tanggal</a></li>
                                        <li><a class="dropdown-item {{ request('date_filter') == 'today' ? 'active' : '' }}" href="{{ request()->fullUrlWithQuery(['date_filter' => 'today']) }}">1 Hari Terakhir (Hari Ini)</a></li>
                                        <li><a class="dropdown-item {{ request('date_filter') == '7days' ? 'active' : '' }}" href="{{ request()->fullUrlWithQuery(['date_filter' => '7days']) }}">7 Hari Terakhir</a></li>
                                        <li><a class="dropdown-item {{ request('date_filter') == '14days' ? 'active' : '' }}" href="{{ request()->fullUrlWithQuery(['date_filter' => '14days']) }}">14 Hari Terakhir</a></li>
                                        <li><a class="dropdown-item {{ request('date_filter') == '30days' ? 'active' : '' }}" href="{{ request()->fullUrlWithQuery(['date_filter' => '30days']) }}">30 Hari Terakhir</a></li>
                                    </ul>
                                </div>
                            </th>

                            {{-- FILTER NAMA SUPPLIER --}}
                            <th class="py-3" style="width: 190px;">
                                <div class="dropdown">
                                    <a class="th-filter-btn {{ request('supplier_id') ? 'active-filter' : '' }}" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                                        <span>SUPPLIER</span>
                                        <i class="bi bi-chevron-down"></i>
                                        @if(request('supplier_id'))
                                            <span class="th-filter-badge">✓</span>
                                        @endif
                                    </a>
                                    <ul class="dropdown-menu dropdown-menu-filter shadow-sm" style="max-height: 250px; overflow-y: auto;">
                                        <li><a class="dropdown-item {{ !request('supplier_id') ? 'active' : '' }}" href="{{ request()->fullUrlWithQuery(['supplier_id' => null]) }}">Semua Supplier</a></li>
                                        @foreach($suppliers as $sup)
                                            <li><a class="dropdown-item {{ request('supplier_id') == $sup->id_supplier ? 'active' : '' }}" href="{{ request()->fullUrlWithQuery(['supplier_id' => $sup->id_supplier]) }}">{{ $sup->nama_supplier }}</a></li>
                                        @endforeach
                                    </ul>
                                </div>
                            </th>

                            <th class="py-3 text-center" style="width: 100px;">JUMLAH ITEM</th>

                            {{-- FILTER STATUS KEPALA GUDANG --}}
                            <th class="py-3" style="width: 160px;">
                                <div class="dropdown">
                                    <a class="th-filter-btn {{ request('status_manajer') ? 'active-filter' : '' }}" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                                        <span>KEPALA GUDANG</span>
                                        <i class="bi bi-chevron-down"></i>
                                        @if(request('status_manajer'))
                                            <span class="th-filter-badge">✓</span>
                                        @endif
                                    </a>
                                    <ul class="dropdown-menu dropdown-menu-filter shadow-sm">
                                        <li><a class="dropdown-item {{ !request('status_manajer') ? 'active' : '' }}" href="{{ request()->fullUrlWithQuery(['status_manajer' => null]) }}">Semua Status</a></li>
                                        <li><a class="dropdown-item {{ request('status_manajer') == 'Menunggu' ? 'active' : '' }}" href="{{ request()->fullUrlWithQuery(['status_manajer' => 'Menunggu']) }}">Menunggu</a></li>
                                        <li><a class="dropdown-item {{ request('status_manajer') == 'Disetujui' ? 'active' : '' }}" href="{{ request()->fullUrlWithQuery(['status_manajer' => 'Disetujui']) }}">Disetujui</a></li>
                                        <li><a class="dropdown-item {{ request('status_manajer') == 'Ditolak' ? 'active' : '' }}" href="{{ request()->fullUrlWithQuery(['status_manajer' => 'Ditolak']) }}">Ditolak</a></li>
                                    </ul>
                                </div>
                            </th>

                            {{-- FILTER STATUS PENGADAAN --}}
                            <th class="py-3" style="width: 180px;">
                                <div class="dropdown">
                                    <a class="th-filter-btn {{ request('status_pengadaan') ? 'active-filter' : '' }}" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                                        <span>STATUS DOKUMEN</span>
                                        <i class="bi bi-chevron-down"></i>
                                        @if(request('status_pengadaan'))
                                            <span class="th-filter-badge">✓</span>
                                        @endif
                                    </a>
                                    <ul class="dropdown-menu dropdown-menu-filter shadow-sm">
                                        <li><a class="dropdown-item {{ !request('status_pengadaan') ? 'active' : '' }}" href="{{ request()->fullUrlWithQuery(['status_pengadaan' => null]) }}">Semua Status</a></li>
                                        <li><a class="dropdown-item {{ request('status_pengadaan') == 'Draft' ? 'active' : '' }}" href="{{ request()->fullUrlWithQuery(['status_pengadaan' => 'Draft']) }}">Draf Permintaan</a></li>
                                        <li><a class="dropdown-item {{ request('status_pengadaan') == 'PR Generated' ? 'active' : '' }}" href="{{ request()->fullUrlWithQuery(['status_pengadaan' => 'PR Generated']) }}">Permintaan Diterbitkan</a></li>
                                        <li><a class="dropdown-item {{ request('status_pengadaan') == 'Sent' ? 'active' : '' }}" href="{{ request()->fullUrlWithQuery(['status_pengadaan' => 'Sent']) }}">Terkirim (WA)</a></li>
                                        <li><a class="dropdown-item {{ request('status_pengadaan') == 'Review Manajer' ? 'active' : '' }}" href="{{ request()->fullUrlWithQuery(['status_pengadaan' => 'Review Manajer']) }}">Review Kepala Gudang</a></li>
                                        <li><a class="dropdown-item {{ request('status_pengadaan') == 'Selesai' ? 'active' : '' }}" href="{{ request()->fullUrlWithQuery(['status_pengadaan' => 'Selesai']) }}">Selesai (Pesanan Pembelian)</a></li>
                                        <li><a class="dropdown-item {{ request('status_pengadaan') == 'Dibatalkan' ? 'active' : '' }}" href="{{ request()->fullUrlWithQuery(['status_pengadaan' => 'Dibatalkan']) }}">Dibatalkan</a></li>
                                    </ul>
                                </div>
                            </th>

                            <th class="py-3" style="width: 140px;">STAF PEMBUAT</th>
                            <th class="py-3 text-center" style="width: 220px;">AKSI</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($pengadaans as $index => $item)
                        <tr>
                            <td class="ps-4 text-muted small fw-bold">{{ $pengadaans->firstItem() + $index }}</td>
                            <td><span class="badge bg-light text-dark border font-monospace px-2 py-1.5">{{ $item->kode_pengadaan }}</span></td>
                            <td class="fw-bold text-dark">{{ \Carbon\Carbon::parse($item->tanggal_pengajuan)->format('d-m-Y') }}</td>
                            <td>{{ $item->supplier->nama_supplier ?? '-' }}</td>
                            <td class="text-center fw-bold">{{ $item->details->count() }} Item</td>
                            <td>
                                <span class="badge {{ $item->status_manajer === 'Disetujui' ? 'bg-success' : ($item->status_manajer === 'Ditolak' ? 'bg-danger' : 'bg-secondary') }}">
                                    {{ $item->status_manajer }}
                                </span>
                            </td>
                            <td>
                                @if($item->status_pengadaan === 'Draft')
                                    <span class="badge bg-secondary-subtle text-secondary border border-secondary-subtle px-2 py-1">Draf Permintaan</span>
                                @elseif($item->status_pengadaan === 'PR Generated')
                                    <span class="badge bg-warning-subtle text-warning border border-warning-subtle px-2 py-1">Permintaan Diterbitkan</span>
                                @elseif($item->status_pengadaan === 'Sent')
                                    <span class="badge bg-primary-subtle text-primary border border-primary-subtle px-2 py-1">Terkirim (WA)</span>
                                @elseif($item->status_pengadaan === 'Review Manajer')
                                    <span class="badge bg-info-subtle text-info border border-info-subtle px-2 py-1">Review Kepala Gudang</span>
                                @elseif($item->status_pengadaan === 'Selesai')
                                    <span class="badge bg-success-subtle text-success border border-success-subtle px-2 py-1">Selesai (Pesanan)</span>
                                @else
                                    <span class="badge bg-danger-subtle text-danger border border-danger-subtle px-2 py-1">Dibatalkan</span>
                                @endif
                            </td>
                            <td>{{ $item->user->name ?? '-' }}</td>
                            <td>
                                <div class="d-flex justify-content-center gap-2">
                                    {{-- --- ALUR AKSES STAFF GUDANG --- --}}
                                    @can('manage-pengadaan-draft')
                                        @if($item->status_pengadaan === 'Draft')
                                            {{-- Tombol Edit --}}
                                            <button type="button" class="btn btn-sm btn-outline-warning btn-edit" 
                                                data-bs-toggle="modal" 
                                                data-bs-target="#modalEditPengadaan"
                                                data-id="{{ $item->id_pengadaan }}"
                                                data-kode="{{ $item->kode_pengadaan }}"
                                                data-tanggal="{{ $item->tanggal_pengajuan }}"
                                                data-supplier_id="{{ $item->supplier_id }}"
                                                data-items="{{ json_encode($item->details ?? []) }}"
                                                title="Ubah Draf"> 
                                                <i class="bi bi-pencil-square"></i>
                                            </button>
                                            
                                            {{-- Tombol Hapus --}}
                                            <button type="button" class="btn btn-sm btn-outline-danger btn-delete" data-id="{{ $item->id_pengadaan }}" title="Hapus Draf">
                                                <i class="bi bi-trash-fill"></i>
                                            </button>
                                            <form id="delete-form-{{ $item->id_pengadaan }}" action="{{ route('pengadaans.destroy', $item->id_pengadaan) }}" method="POST" class="d-none">
                                                @csrf
                                                @method('DELETE')
                                            </form>

                                            {{-- Tombol Generate Permintaan Pembelian --}}
                                            <form action="{{ route('pengadaans.generatePR', $item->id_pengadaan) }}" method="POST" class="d-inline">
                                                @csrf
                                                <button type="submit" class="btn btn-sm btn-success fw-bold text-white" title="Terbitkan Permintaan Pembelian">
                                                    <i class="bi bi-file-earmark-pdf-fill me-1"></i>Permintaan
                                                </button>
                                            </form>
                                        @endif

                                        @if($item->status_pengadaan === 'PR Generated')
                                            {{-- Tombol Sent (Kirim WA/Email) --}}
                                            <form action="{{ route('pengadaans.send', $item->id_pengadaan) }}" method="POST" class="d-inline">
                                                @csrf
                                                <button type="button" 
                                                        class="btn btn-sm btn-primary fw-bold btn-send-pr" 
                                                        data-url="{{ route('pengadaans.send', $item->id_pengadaan) }}"
                                                        title="Kirim Permintaan ke Supplier">
                                                    <i class="bi bi-send-fill me-1"></i>Kirim
                                                </button>
                                            </form>
                                        @endif

                                        @if($item->status_pengadaan === 'Sent')
                                            {{-- Tombol Konfirmasi Supplier --}}
                                            <button type="button" class="btn btn-sm btn-warning fw-bold px-2" data-bs-toggle="modal" data-bs-target="#modalKonfirmasiSupplier-{{ $item->id_pengadaan }}" title="Konfirmasi Respon Supplier">
                                                <i class="bi bi-check2-circle me-1"></i>Konfirmasi
                                            </button>
                                        @endif
                                    @endcan

                                    {{-- --- TOMBOL DETAIL / INTIP MODAL REVIEW --- --}}
                                    @if($item->status_pengadaan !== 'Draft')
                                        <button type="button" class="btn btn-sm btn-outline-info fw-bold" data-bs-toggle="modal" data-bs-target="#modalDetailReview-{{ $item->id_pengadaan }}" title="Rincian Pengadaan">
                                            <i class="bi bi-eye-fill"></i> Detail
                                        </button>

                                        {{-- Jika status Selesai, tampilkan tombol download Permintaan & Pesanan Pembelian --}}
                                        @if($item->status_pengadaan === 'Selesai')
                                            <a href="{{ route('pengadaans.downloadPR', $item->id_pengadaan) }}" class="btn btn-sm btn-outline-success fw-bold" title="Unduh Permintaan Pembelian">
                                                <i class="bi bi-file-earmark-pdf"></i> Permintaan
                                            </a>
                                            <a href="{{ route('pengadaans.downloadPO', $item->id_pengadaan) }}" class="btn btn-sm btn-outline-danger fw-bold" title="Unduh Pesanan Pembelian">
                                                <i class="bi bi-file-earmark-pdf"></i> Pesanan
                                            </a>
                                        @endif
                                    @elseif(!auth()->user()->can('manage-pengadaan-draft'))
                                        <span class="badge bg-light text-muted border px-2 py-1"><i class="bi bi-eye me-1"></i>Read-Only</span>
                                    @endif
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="9" class="text-center py-5 text-muted">
                                <i class="bi bi-box-seam d-block display-6 mb-2 text-secondary"></i>
                                Belum ada data sirkulasi pengadaan bahan baku.
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    {{-- --- LINK PAGINATION --- --}}
    <div class="d-flex justify-content-end mt-3 px-1">
        @if ($pengadaans->hasPages())
            {{ $pengadaans->withQueryString()->links('pagination::bootstrap-5') }}
        @else
            <nav>
                <ul class="pagination pagination-sm mb-0">
                    <li class="page-item disabled" aria-disabled="true"><span class="page-link">Sebelumnya</span></li>
                    <li class="page-item active" aria-current="page"><span class="page-link">1</span></li>
                    <li class="page-item disabled" aria-disabled="true"><span class="page-link">Selanjutnya</span></li>
                </ul>
            </nav>
        @endif
    </div>
</div>

{{-- ==========================================================================
     --- MODAL TAMBAH PENGADAAN ---
     ========================================================================== --}}
<div class="modal fade" id="modalTambahPengadaan" data-bs-backdrop="static" tabindex="-1" aria-labelledby="modalTambahPengadaanLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <div class="modal-header bg-success text-white">
                <h5 class="modal-title fw-bold" id="modalTambahPengadaanLabel"><i class="bi bi-plus-circle-fill me-2"></i>Buat Pengadaan Baru</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('pengadaans.store') }}" method="POST">
                @csrf
                <div class="modal-body row g-3">
                    <div class="col-md-6">
                        <label class="form-label fw-bold small">Tanggal Pengajuan</label>
                        <input type="date" name="tanggal_pengajuan" class="form-control" value="{{ date('Y-m-d') }}" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-bold small">Pilih Supplier</label>
                        <select name="supplier_id" id="select_supplier" class="form-select" required>
                            <option value="" selected disabled>-- Pilih Supplier --</option>
                            @foreach($suppliers as $sup)
                                <option value="{{ $sup->id_supplier }}">{{ $sup->nama_supplier }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-12">
                        <hr class="text-muted my-3">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <h6 class="fw-bold m-0"><i class="bi bi-tags-fill me-2"></i>DAFTAR BAHAN BAKU YANG DIPESAN</h6>
                            <button type="button" class="btn btn-sm btn-primary fw-bold" id="btn-tambah-baris" disabled>
                                <i class="bi bi-plus-circle me-1"></i> Tambah Bahan
                            </button>
                        </div>

                        <div class="table-responsive">
                            <table class="table table-bordered align-middle mb-0" id="tabel-bahan-dinamis">
                                <thead class="table-light text-muted small fw-bold">
                                    <tr>
                                        <th width="35%">NAMA BAHAN</th>
                                        <th width="30%">QTY PERMINTAAN</th>
                                        <th width="30%">TOTAL HARGA</th>
                                        <th width="10%" class="text-center">AKSI</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td>
                                            <select name="bahan_id[]" class="form-select select-bahan-dinamis" required disabled>
                                                <option value="" disabled selected>-- Pilih Supplier Dahulu --</option>
                                            </select>
                                        </td>
                                        <td>
                                            <div class="input-group">
                                                <input type="number" name="qty[]" class="form-control input-qty-dinamis" placeholder="0" min="1" step="any" required disabled>
                                                <span class="input-group-text small satuan-label">-</span>
                                            </div>
                                        </td>
                                        <td>
                                            <div class="input-group">
                                                <input type="text" class="form-control total-harga-label" value="Rp 0" readonly>
                                            </div>
                                        </td>
                                        <td class="text-center">
                                            <button type="button" class="btn btn-sm btn-outline-secondary" disabled>
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
                <div class="modal-footer bg-light">
                    <button type="button" class="btn btn-secondary fw-bold" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-success fw-bold px-4" id="btn_simpan_pengadaan" disabled>Simpan Sebagai Draf</button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- ==========================================================================
     --- MODAL EDIT PENGADAAN ---
     ========================================================================== --}}
<div class="modal fade" id="modalEditPengadaan" data-bs-backdrop="static" tabindex="-1" aria-labelledby="modalEditPengadaanLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg"> 
        <div class="modal-content border-0 shadow">
            <div class="modal-header bg-warning text-dark">
                <h5 class="modal-title fw-bold" id="modalEditPengadaanLabel"><i class="bi bi-pencil-square me-2"></i>Ubah Data Pengadaan (<span id="edit_title_kode"></span>)</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="formEditPengadaan" method="POST">
                @csrf
                @method('PUT')
                <div class="modal-body row g-3">
                    <div class="col-md-6">
                        <label class="form-label fw-bold small">Tanggal Pengajuan</label>
                        <input type="date" name="tanggal_pengajuan" id="edit_tanggal_pengajuan" class="form-control" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-bold small">Supplier</label>
                        <input type="hidden" name="supplier_id" id="edit_supplier_id">
                        <input type="text" id="edit_nama_supplier" class="form-control" readonly style="background-color: #e9ecef;">
                    </div>
                    
                    <div class="col-12">
                        <hr class="text-muted my-3">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <h6 class="fw-bold m-0"><i class="bi bi-tags-fill me-2"></i>DAFTAR BAHAN BAKU YANG DIPESAN</h6>
                            <button type="button" class="btn btn-sm btn-primary fw-bold" id="btn-tambah-baris-edit">
                                <i class="bi bi-plus-circle me-1"></i> Tambah Bahan
                            </button>
                        </div>
                        <div class="table-responsive">
                            <table class="table table-bordered align-middle mb-0" id="tabel-bahan-edit-dinamis">
                                <thead class="table-light text-muted small fw-bold">
                                    <tr>
                                        <th width="35%">NAMA BAHAN</th>
                                        <th width="30%">QTY PERMINTAAN</th>
                                        <th width="30%">TOTAL HARGA </th>
                                        <th width="10%" class="text-center">AKSI</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    {{-- Di-render otomatis via JS --}}
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
                <div class="modal-footer bg-light">
                    <button type="button" class="btn btn-secondary fw-bold" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-warning fw-bold px-4">Simpan Perubahan Draf</button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- MODAL BLANK PLACEHOLDERS (Untuk looping detail sirkulasi flowchart di blade) --}}
@foreach($pengadaans as $item)
   {{-- MODAL KONFIRMASI SUPPLIER --}}
@if($item->status_pengadaan === 'Sent')
<div class="modal fade" id="modalKonfirmasiSupplier-{{ $item->id_pengadaan }}" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content border-0 shadow">
            <div class="modal-header bg-info text-white">
                <h5 class="modal-title fw-bold"><i class="bi bi-pencil-square me-2"></i>Form Konfirmasi Kuantitas Supplier: {{ $item->kode_pengadaan }}</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            
            {{-- Menggunakan route terdaftar: pengadaans.konfirmasi --}}
            <form action="{{ route('pengadaans.konfirmasi', $item->id_pengadaan) }}" method="POST">
                @csrf
                <div class="modal-body">
                    
                    <div class="row mb-3 g-2 small">
                        <div class="col-4"><strong>Kode Pengadaan:</strong> {{ $item->kode_pengadaan }}</div>
                        <div class="col-4"><strong>Supplier:</strong> {{ $item->supplier->nama_supplier ?? '-' }}</div>
                        <div class="col-4"><strong>Status Dokumen:</strong> <span class="badge bg-primary">{{ $item->status_pengadaan }}</span></div>
                    </div>

                    <table class="table table-bordered align-middle mb-0">
                        <thead class="table-light fw-bold small">
                            <tr>
                                <th>NAMA BAHAN</th>
                                <th width="20%">HARGA SATUAN</th>
                                <th width="20%">QTY PERMINTAAN</th>
                                <th width="25%">QTY KONFIRMASI</th>
                                <th width="20%">SUBTOTAL (ESTIMASI)</th>
                            </tr>
                        </thead>
                        <tbody>
                            @php $grandTotal = 0; @endphp
                            @foreach($item->details as $det)
                            @php 
                                $qtyFinal = $det->qty_konfirmasi ?? $det->qty_permintaan;
                                $subTotal = $det->harga_satuan_pengadaan * $qtyFinal;
                                $grandTotal += $subTotal;
                            @endphp
                            <tr>
                                <td class="fw-bold">{{ $det->bahan->nama_bahan ?? '-' }}</td>
                                <td>Rp {{ number_format($det->harga_satuan_pengadaan, 0, ',', '.') }}</td>
                                <td>{{ number_format($det->qty_permintaan, 0, ',', '.') }} {{ $det->bahan->satuan_bahan ?? '' }}</td>
                                
                                {{-- INPUT QUANTITY REALITA KHUSUS FASE STAFF --}}
                                <td>
                                    <div class="input-group input-group-sm">
                                        <input type="number" 
                                               name="qty_konfirmasi[{{ $det->id_pengadaan_detail }}]" 
                                               class="form-control text-end border-secondary shadow-sm fw-bold text-primary" 
                                               value="{{ $det->qty_konfirmasi ?? $det->qty_permintaan }}" 
                                               min="0" 
                                               step="any"
                                               required>
                                        <span class="input-group-text bg-light text-muted small">{{ $det->bahan->satuan_bahan ?? '' }}</span>
                                    </div>
                                </td>
                                <td class="fw-bold text-end">Rp {{ number_format($subTotal, 0, ',', '.') }}</td>
                            </tr>
                            @endforeach
                            <tr class="table-light fw-bold">
                                <td colspan="4" class="text-end">ESTIMASI TOTAL:</td>
                                <td class="text-end text-primary fs-6">Rp {{ number_format($grandTotal, 0, ',', '.') }}</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
                <div class="modal-footer bg-light">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    {{-- Tombol submit kirim data ke fungsi konfirmasiSupplier di controller --}}
                    <button type="submit" class="btn btn-info text-white fw-bold shadow-sm">
                        <i class="bi bi-check-circle-fill me-1"></i>Kirim Ke Kepala Bagian Gudang
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endif

    {{-- MODAL DETAIL & REVIEW ACC MANAJER --}}
    @if($item->status_pengadaan !== 'Draft')
    <div class="modal fade" id="modalDetailReview-{{ $item->id_pengadaan }}" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content border-0 shadow">
                <div class="modal-header bg-info text-white">
                    <h5 class="modal-title fw-bold"><i class="bi bi-eye-fill me-2"></i>Rincian Monitoring Item: {{ $item->kode_pengadaan }}</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <form action="{{ route('pengadaans.approve', $item->id_pengadaan) }}" method="POST">
                    @csrf
                    <div class="modal-body">
                        <div class="row mb-3 g-2 small">
                            <div class="col-4"><strong>Kode Pengadaan:</strong> {{ $item->kode_pengadaan }}</div>
                            <div class="col-4"><strong>Supplier:</strong> {{ $item->supplier->nama_supplier ?? '-' }}</div>
                            <div class="col-4"><strong>Status :</strong> {{ $item->status_pengadaan }}</div>
                        </div>
                        <table class="table table-bordered align-middle mb-0">
                            <thead class="table-light fw-bold small">
                                <tr>
                                    @if($item->status_pengadaan === 'Review Manajer' && auth()->user()->can('approve-pengadaan'))
                                    <th width="5%" class="text-center">ACC</th>
                                    @endif
                                    <th>NAMA BAHAN</th>
                                    <th width="15%">HARGA</th>
                                    <th width="15%">QTY REQ</th>
                                    <th width="15%">QTY KONFIRMASI</th>
                                    <th width="15%" class="text-center">STATUS ITEM</th>
                                    <th width="18%">SUBTOTAL</th>
                                </tr>
                            </thead>
                            <tbody>
                                @php $grandTotal = 0; @endphp
                                @foreach($item->details as $det)
                                @php 
                                    $qtyFinal = $det->qty_konfirmasi ?? $det->qty_permintaan;
                                    $subTotal = $det->harga_satuan_pengadaan * $qtyFinal;
                                    $grandTotal += $subTotal;
                                @endphp
                                <tr>
                                    @if($item->status_pengadaan === 'Review Manajer' && auth()->user()->can('approve-pengadaan'))
                                    <td class="text-center">
                                        <input type="checkbox" name="approved_items[]" value="{{ $det->id_pengadaan_detail }}" checked class="form-check-input border-secondary shadow-sm">
                                    </td>
                                    @endif
                                    <td class="fw-bold">{{ $det->bahan->nama_bahan ?? '-' }}</td>
                                    <td>Rp {{ number_format($det->harga_satuan_pengadaan, 0, ',', '.') }}</td>
                                    <td>{{ number_format($det->qty_permintaan, 0, ',', '.') }} {{ $det->bahan->satuan_bahan ?? '' }}</td>
                                    <td>
                                        @if($det->qty_konfirmasi !== null)
                                            <span class="text-primary fw-bold">{{ number_format($det->qty_konfirmasi, 0, ',', '.') }}</span>
                                        @else
                                            <span class="text-muted italic">Belum Ada</span>
                                        @endif
                                        {{ $det->bahan->satuan_bahan ?? '' }}
                                    </td>
                                    <td class="text-center">
                                        @if($det->qty_konfirmasi === null)
                                            <span class="text-muted fw-bold">-</span>
                                        @else
                                            @if($det->status_item === 'Tersedia')
                                                <span class="badge bg-success">Tersedia</span>
                                            @elseif($det->status_item === 'Sebagian')
                                                <span class="badge bg-warning text-dark">Sebagian</span>
                                            @else
                                                <span class="badge bg-danger">Kosong</span>
                                            @endif
                                        @endif
                                    </td>
                                    <td class="fw-bold text-end">Rp {{ number_format($subTotal, 0, ',', '.') }}</td>
                                </tr>
                                @endforeach
                                <tr class="table-light fw-bold">
                                    <td colspan="{{ ($item->status_pengadaan === 'Review Manajer' && auth()->user()->can('approve-pengadaan')) ? '6' : '5' }}" class="text-end">GRAND TOTAL:</td>
                                    <td class="text-end text-success fs-6">Rp {{ number_format($grandTotal, 0, ',', '.') }}</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                    <div class="modal-footer bg-light">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                        @if($item->status_pengadaan === 'Review Manajer' && auth()->user()->can('approve-pengadaan'))
                            <button type="button" class="btn btn-danger fw-bold shadow-sm" data-bs-toggle="modal" data-bs-target="#modalTolakManajer-{{ $item->id_pengadaan }}" data-bs-dismiss="modal">
                                <i class="bi bi-x-circle me-1"></i>Tolak Pengadaan
                            </button>
                            <button type="submit" class="btn bg-success text-white fw-bold shadow-sm">
                                <i class="bi bi-file-earmark-check-fill me-1"></i>Setujui & Terbitkan Pesanan Pembelian
                            </button>
                        @endif
                    </div>
                </form>
            </div>
        </div>
    </div>


    {{-- SUB MODAL: MANAJER REJECT REASON FORM --}}
    <div class="modal fade" id="modalTolakManajer-{{ $item->id_pengadaan }}" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow">
                <div class="modal-header bg-danger text-white">
                    <h5 class="modal-title fw-bold"><i class="bi bi-exclamation-triangle-fill me-2"></i>Catatan Penolakan Kepala Bagian Gudang</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-toggle="modal" data-bs-target="#modalDetailReview-{{ $item->id_pengadaan }}"></button>
                </div>
                <form action="{{ route('pengadaans.reject', $item->id_pengadaan) }}" method="POST">
                    @csrf
                    <div class="modal-body">
                        <label class="form-label small fw-bold">Alasan Penolakan Dokumen Pengadaan:</label>
                        <textarea name="catatan_manajer" class="form-control" rows="4" placeholder="Tulis alasan penolakan di sini agar staf mengetahui alasannya..." required></textarea>
                    </div>
                    <div class="modal-footer bg-light">
                        <button type="button" class="btn btn-secondary" data-bs-toggle="modal" data-bs-target="#modalDetailReview-{{ $item->id_pengadaan }}">Kembali</button>
                        <button type="submit" class="btn btn-danger fw-bold">Batalkan Dokumen</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    @endif
@endforeach

@push('scripts')
<script>
    document.addEventListener("DOMContentLoaded", function() {
        let globalBahanData = []; 
        let barisIndex = 1;

        const selectSupplierTambah = document.getElementById('select_supplier');
        const btnTambahTambah = document.getElementById('btn-tambah-baris');
        const btnTambahEdit = document.getElementById('btn-tambah-baris-edit');
        const btnSimpanTambah = document.getElementById('btn_simpan_pengadaan');
        const tbodyTambah = document.querySelector('#tabel-bahan-dinamis tbody');
        const tbodyEdit = document.querySelector('#tabel-bahan-edit-dinamis tbody');

        // --- FUNGSI HELPER: HITUNG TOTAL HARGA PER BARIS TABEL ---
        function hitungTotalBaris(row) {
            const select = row.querySelector('.select-bahan-dinamis');
            const inputQty = row.querySelector('.input-qty-dinamis');
            const labelSatuan = row.querySelector('.satuan-label');
            const inputTotalHarga = row.querySelector('.total-harga-label');

            if (!select || !inputQty || !inputTotalHarga) return;

            const selectedOption = select.options[select.selectedIndex];
            
            if (selectedOption && select.value) {
                const satuan = selectedOption.getAttribute('data-satuan') || '-';
                const hargaSupplier = parseFloat(selectedOption.getAttribute('data-harga')) || 0;
                const qty = parseFloat(inputQty.value) || 0;

                const totalHarga = qty * hargaSupplier;

                labelSatuan.textContent = satuan;
                inputTotalHarga.value = 'Rp ' + Math.floor(totalHarga).toLocaleString('id-ID');
            } else {
                labelSatuan.textContent = '-';
                inputTotalHarga.value = 'Rp 0';
            }
        }

        // --- 1. SINKRONISASI AJAX SAAT TAMBAH SUPPLIER ---
        if(selectSupplierTambah) {
            selectSupplierTambah.addEventListener('change', function() {
                let idSupplier = this.value;
                
                tbodyTambah.innerHTML = `
                    <tr>
                        <td>
                            <select name="bahan_id[]" class="form-select select-bahan-dinamis" required>
                                <option value="" disabled selected>-- Memuat Data Bahan... --</option>
                            </select>
                        </td>
                        <td>
                            <div class="input-group">
                                <input type="number" name="qty[]" class="form-control input-qty-dinamis" placeholder="0" min="1" step="any" required>
                                <span class="input-group-text small satuan-label">-</span>
                            </div>
                        </td>
                        <td>
                            <div class="input-group">
                                <input type="text" class="form-control total-harga-label" value="Rp 0" readonly>
                            </div>
                        </td>
                        <td class="text-center">
                            <button type="button" class="btn btn-sm btn-outline-secondary" disabled><i class="bi bi-trash"></i></button>
                        </td>
                    </tr>
                `;

                if(!idSupplier) {
                    btnTambahTambah.disabled = true;
                    btnSimpanTambah.disabled = true;
                    return;
                }

                fetch(`/api/supplier/${idSupplier}/bahans`)
                    .then(response => response.json())
                    .then(data => {
                        globalBahanData = Array.isArray(data) ? data : [];
                        
                        let firstSelect = tbodyTambah.querySelector('.select-bahan-dinamis');
                        let firstInput = tbodyTambah.querySelector('.input-qty-dinamis');
                        
                        if(globalBahanData.length === 0) {
                            firstSelect.innerHTML = '<option value="">Supplier ini tidak punya item bahan baku!</option>';
                            btnTambahTambah.disabled = true;
                            btnSimpanTambah.disabled = true;
                            return;
                        }

                        firstSelect.innerHTML = '<option value="" disabled selected>-- Pilih Bahan Baku --</option>';
                        globalBahanData.forEach(b => {
                            firstSelect.innerHTML += `<option value="${b.id}" data-satuan="${b.satuan_bahan}" data-harga="${b.harga_supplier}">${b.nama_bahan}</option>`;
                        });

                        firstSelect.disabled = false;
                        if(firstInput) firstInput.disabled = false;
                        if(btnTambahTambah) btnTambahTambah.disabled = false;
                        if(btnSimpanTambah) btnSimpanTambah.disabled = false;
                    })
                    .catch(err => {
                        console.error("Gagal load bahan:", err);
                    });
            });
        }

        // --- 2. ENGINE REUSABLE BARIS BARU ---
        function tambahBarisBahan(tbodyElement, bahanId = '', qty = '', isDisabledDelete = false) {
            let optionsHTML = '<option value="" disabled selected>-- Pilih Bahan Baku --</option>';
            globalBahanData.forEach(b => {
                optionsHTML += `<option value="${b.id}" data-satuan="${b.satuan_bahan}" data-harga="${b.harga_supplier}">${b.nama_bahan}</option>`;
            });

            const newRow = tbodyElement.insertRow();
            newRow.innerHTML = `
                <td>
                    <select name="bahan_id[]" class="form-select select-bahan-dinamis" required>
                        ${optionsHTML}
                    </select>
                </td>
                <td>
                    <div class="input-group">
                        <input type="number" name="qty[]" class="form-control input-qty-dinamis" value="${qty}" placeholder="0" min="1" step="any" required>
                        <span class="input-group-text small satuan-label">-</span>
                    </div>
                </td>
                <td>
                    <div class="input-group">
                        <input type="text" class="form-control total-harga-label" value="Rp 0" readonly>
                    </div>
                </td>
                <td class="text-center">
                    <button type="button" class="btn btn-sm ${isDisabledDelete ? 'btn-outline-secondary' : 'btn-danger btn-hapus-baris'}" ${isDisabledDelete ? 'disabled' : ''}>
                        <i class="bi bi-trash"></i>
                    </button>
                </td>
            `;

            const selectEl = newRow.querySelector('.select-bahan-dinamis');
            
            if(bahanId) {
                selectEl.value = bahanId;
                hitungTotalBaris(newRow);
            }
        }

        if(btnTambahTambah) btnTambahTambah.addEventListener('click', () => tambahBarisBahan(tbodyTambah, '', '', false));
        if(btnTambahEdit) btnTambahEdit.addEventListener('click', () => tambahBarisBahan(tbodyEdit, '', '', false));

        document.body.addEventListener('click', function(e) {
            const btnHapus = e.target.closest('.btn-hapus-baris');
            if (btnHapus) {
                const row = btnHapus.closest('tr');
                if (row) row.remove();
            }
        });

        // --- 3. EVENT AUTO LABEL SATUAN & LOGIKA HITUNG TOTAL ---
        document.body.addEventListener('change', function(e) {
            if (e.target.classList.contains('select-bahan-dinamis')) {
                const row = e.target.closest('tr');
                if (row) hitungTotalBaris(row);
            }
        });

        document.body.addEventListener('input', function(e) {
            if (e.target.classList.contains('input-qty-dinamis')) {
                const row = e.target.closest('tr');
                if (row) hitungTotalBaris(row);
            }
        });

        // --- 4. VALIDASI ANTI DUPLIKAT ITEM ---
        document.body.addEventListener('change', function(e) {
            if (e.target.classList.contains('select-bahan-dinamis')) {
                const currentSelect = e.target;
                const selectedValue = currentSelect.value;
                if (!selectedValue) return;

                const currentTbody = currentSelect.closest('tbody');
                const allSelects = currentTbody.querySelectorAll('.select-bahan-dinamis');
                let countDuplikat = 0;

                allSelects.forEach(select => {
                    if (select.value === selectedValue) countDuplikat++;
                });

                if (countDuplikat > 1) {
                    Swal.fire({
                        title: 'Bahan Sudah Dipilih!',
                        text: 'Bahan ini sudah terdaftar di baris lain',
                        icon: 'error',
                        confirmButtonColor: '#f0ad4e' 
                    });
                    
                    currentSelect.value = "";
                    const row = currentSelect.closest('tr');
                    if (row) {
                        hitungTotalBaris(row);
                    }
                }
            }
        });

        // --- 5. BIND DATA BREATHE KE MODAL EDIT DRAFT ---
        const editButtons = document.querySelectorAll('.btn-edit');
        editButtons.forEach(button => {
            button.addEventListener('click', function() {
                const id = this.getAttribute('data-id');
                const idSupplier = this.getAttribute('data-supplier_id');
                
                document.getElementById('formEditPengadaan').setAttribute('action', `/pengadaans/${id}`);
                document.getElementById('edit_title_kode').textContent = this.getAttribute('data-kode') || '';
                document.getElementById('edit_tanggal_pengajuan').value = this.getAttribute('data-tanggal') || '';
                document.getElementById('edit_supplier_id').value = idSupplier || '';

                const rowTr = this.closest('tr');
                const namaSupplier = rowTr.querySelector('td:nth-child(4)').textContent;
                document.getElementById('edit_nama_supplier').value = namaSupplier;

                tbodyEdit.innerHTML = '<tr><td colspan="4" class="text-center small py-2">Memuat item draft...</td></tr>';

                fetch(`/api/supplier/${idSupplier}/bahans`)
                    .then(response => response.json())
                    .then(data => {
                        globalBahanData = data;
                        tbodyEdit.innerHTML = '';

                        const dbItems = JSON.parse(button.getAttribute('data-items') || '[]');

                        if(dbItems.length > 0) {
                            dbItems.forEach((item, index) => {
                                tambahBarisBahan(tbodyEdit, item.bahan_id, parseInt(item.qty_permintaan), (index === 0));
                            });
                        } else {
                            tambahBarisBahan(tbodyEdit, '', '', true);
                        }
                    });
            });
        });

        // --- 6. TRIGGER BUTTON SWEETALERT FOR DELETE ---
        const deleteButtons = document.querySelectorAll('.btn-delete');
        deleteButtons.forEach(button => {
            button.addEventListener('click', function() {
                const id = this.getAttribute('data-id');
                if(confirm('Apakah Anda yakin ingin menghapus data draf pengadaan ini?')) {
                    document.getElementById(`delete-form-${id}`).submit();
                }
            });
        });

       // --- 7. AJAX KIRIM EMAIL & REDIRECT WHATSAPP (FIXED METHOD POST & CSRF) ---
        document.body.addEventListener('click', function(e) {
            const btnSend = e.target.closest('.btn-send-pr');
            if (btnSend) {
                e.preventDefault();
                const urlAction = btnSend.getAttribute('data-url');
                
                Swal.fire({
                    title: 'Memproses Dokumen PR...',
                    text: 'Sedang membuat dokumen PDF dan mengirim email ke Supplier, mohon tunggu.',
                    allowOutsideClick: false,
                    didOpen: () => {
                        Swal.showLoading();
                    }
                });

                // Menggunakan POST sesuai dengan rute di web.php lu men
                fetch(urlAction, {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': '{{ csrf_token() }}', // Wajib ada untuk rute POST di Laravel
                        'X-Requested-With': 'XMLHttpRequest',
                        'Content-Type': 'application/json',
                        'Accept': 'application/json'
                    }
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        Swal.fire({
                            title: 'Email Terkirim!',
                            text: 'Email berhasil dikirim. Klik tombol di bawah untuk lanjut mengirim pesan konfirmasi ke WhatsApp Supplier.',
                            icon: 'success',
                            confirmButtonText: 'Buka WhatsApp',
                            allowOutsideClick: false
                        }).then((result) => {
                            // Buka tab WhatsApp
                            if (data.no_hp && data.text) {
                                const waUrl = `https://api.whatsapp.com/send?phone=${data.no_hp}&text=${data.text}`;
                                window.open(waUrl, '_blank');
                            }
                            // Reload halaman utama agar statusnya ter-refresh jadi Sent
                            window.location.reload();
                        });
                    } else {
                        Swal.fire('Gagal!', data.message || 'Terjadi kesalahan.', 'error');
                    }
                })
                .catch(err => {
                    console.error(err);
                    Swal.fire('Error!', 'Sistem gagal menghubungi server atau template tampilan bermasalah.', 'error');
                });
            }
        });

    }); // Penutup akhir DOMContentLoaded
</script>
@endpush
@endsection