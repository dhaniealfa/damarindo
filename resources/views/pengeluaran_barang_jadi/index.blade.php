@extends('layouts.app')
@section('content')
<div class="container-fluid">
    {{-- Header Section --}}
    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
        <div>
            <h4 class="fw-bold text-dark mb-1">Kelola Pengeluaran Barang Jadi</h4>
            <p class="text-muted small mb-0">Modul pengeluaran pesanan klien, penerbitan faktur penjualan, dan konfirmasi pengiriman barang.</p>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('pengeluaran-barang-jadi.cetak', request()->all()) }}" target="_blank" class="btn btn-outline-danger fw-bold px-3 shadow-sm d-flex align-items-center">
                <i class="bi bi-printer-fill me-2"></i> Cetak Data
            </a>
            @can('create-pengeluaran')
            <button type="button" class="btn btn-success fw-bold px-3 shadow-sm d-flex align-items-center" data-bs-toggle="modal" data-bs-target="#modalTambahPengeluaran">
                <i class="bi bi-plus-circle-fill me-2"></i> Input Pesanan Klien Baru
            </button>
            @endcan
        </div>
    </div>

    {{-- Alert Global Validation Errors --}}
    @if ($errors->any())
        <div class="alert alert-danger alert-dismissible fade show shadow-sm border-0 mb-4" role="alert">
            <div class="d-flex align-items-center mb-1">
                <i class="bi bi-exclamation-triangle-fill fs-5 me-2"></i>
                <strong class="me-auto">Terjadi kesalahan input data:</strong>
            </div>
            <ul class="mb-0 ps-4 small">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    {{-- Inject Datatable Search & Filter Header --}}
    @include('layouts.datatable-header', ['collection' => $pengeluaran])

    {{-- Data Table Card --}}
    <div class="card border-0 shadow-sm rounded-3 mb-4">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0" style="table-layout: fixed; width: 100%;">
                    <thead class="table-light text-secondary small fw-bold text-uppercase border-bottom">
                        <tr>
                            <th class="ps-4 py-3" style="width: 50px;">NO</th>
                            
                            {{-- FILTER TANGGAL KELUAR --}}
                            <th class="py-3" style="width: 140px;">
                                <div class="dropdown">
                                    <a class="th-filter-btn {{ request('date_filter') ? 'active-filter' : '' }}" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                                        <span>TGL KELUAR</span>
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

                            <th class="py-3" style="width: 130px;">NO. FAKTUR</th>
                            <th class="py-3" style="width: 150px;">KLIEN / TUJUAN</th>

                            {{-- FILTER PRODUK JADI --}}
                            <th class="py-3" style="width: 170px;">
                                <div class="dropdown">
                                    <a class="th-filter-btn {{ request('produk_jadi_id') ? 'active-filter' : '' }}" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                                        <span>PRODUK JADI</span>
                                        <i class="bi bi-chevron-down"></i>
                                        @if(request('produk_jadi_id'))
                                            <span class="th-filter-badge">✓</span>
                                        @endif
                                    </a>
                                    <ul class="dropdown-menu dropdown-menu-filter shadow-sm" style="max-height: 250px; overflow-y: auto;">
                                        <li><a class="dropdown-item {{ !request('produk_jadi_id') ? 'active' : '' }}" href="{{ request()->fullUrlWithQuery(['produk_jadi_id' => null]) }}">Semua Produk</a></li>
                                        @foreach($listProdukJadi as $pj)
                                            <li><a class="dropdown-item {{ request('produk_jadi_id') == $pj->id ? 'active' : '' }}" href="{{ request()->fullUrlWithQuery(['produk_jadi_id' => $pj->id]) }}">{{ $pj->nama_produk }}</a></li>
                                        @endforeach
                                    </ul>
                                </div>
                            </th>

                            <th class="py-3 text-end" style="width: 80px;">QTY</th>
                            <th class="py-3" style="width: 80px;">SATUAN</th>
                            <th class="py-3 text-end" style="width: 120px;">HARGA</th>
                            <th class="py-3 text-end" style="width: 130px;">TOTAL HARGA</th>

                            {{-- FILTER STATUS PENGELUARAN --}}
                            <th class="py-3" style="width: 160px;">
                                <div class="dropdown">
                                    <a class="th-filter-btn {{ request('status') ? 'active-filter' : '' }}" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                                        <span>STATUS</span>
                                        <i class="bi bi-chevron-down"></i>
                                        @if(request('status'))
                                            <span class="th-filter-badge">✓</span>
                                        @endif
                                    </a>
                                    <ul class="dropdown-menu dropdown-menu-filter shadow-sm">
                                        <li><a class="dropdown-item {{ !request('status') ? 'active' : '' }}" href="{{ request()->fullUrlWithQuery(['status' => null]) }}">Semua Status</a></li>
                                        <li><a class="dropdown-item {{ request('status') == 'Menunggu Konfirmasi' ? 'active' : '' }}" href="{{ request()->fullUrlWithQuery(['status' => 'Menunggu Konfirmasi']) }}">Menunggu Konfirmasi</a></li>
                                        <li><a class="dropdown-item {{ request('status') == 'Disetujui / Faktur Diterbitkan' ? 'active' : '' }}" href="{{ request()->fullUrlWithQuery(['status' => 'Disetujui / Faktur Diterbitkan']) }}">Disetujui / Faktur Diterbitkan</a></li>
                                        <li><a class="dropdown-item {{ request('status') == 'Selesai / Barang Terkirim' ? 'active' : '' }}" href="{{ request()->fullUrlWithQuery(['status' => 'Selesai / Barang Terkirim']) }}">Selesai / Barang Terkirim</a></li>
                                        <li><a class="dropdown-item {{ request('status') == 'Ditolak' ? 'active' : '' }}" href="{{ request()->fullUrlWithQuery(['status' => 'Ditolak']) }}">Ditolak</a></li>
                                    </ul>
                                </div>
                            </th>

                            <th class="py-3 text-center" style="width: 180px;">AKSI</th>
                        </tr>
                    </thead>
                    <tbody class="border-top-0">
                        @forelse($pengeluaran as $index => $row)
                        @php
                            $hargaSatuan = $row->harga_satuan ?? $row->produkJadi->harga_satuan ?? $row->produkJadi->harga_jual ?? 0;
                            $totalHarga = $row->total_harga ?? ($row->qty_keluar * $hargaSatuan);
                        @endphp
                        <tr>
                            <td class="ps-4 text-muted small fw-semibold">
                                {{ $pengeluaran->firstItem() + $index }}
                            </td>
                            <td class="small fw-medium">
                                {{ \Carbon\Carbon::parse($row->tanggal_keluar)->format('d/m/Y') }}
                            </td>
                            <td>
                                <span class="badge bg-light text-dark border font-monospace px-2 py-1">
                                    {{ $row->no_faktur_penjualan ?? '-' }}
                                </span>
                            </td>
                            <td>
                                <div class="fw-bold text-dark text-truncate" title="{{ $row->nama_client }}">
                                    {{ $row->nama_client }}
                                </div>
                            </td>
                            <td>
                                <div class="fw-bold text-dark text-truncate" title="{{ $row->produkJadi->nama_produk ?? '-' }}">
                                    {{ $row->produkJadi->nama_produk ?? '-' }}
                                </div>
                            </td>
                            <td class="text-end fw-bold text-dark">
                                {{ number_format($row->qty_keluar, 0, ',', '.') }}
                            </td>
                            <td class="small text-muted">
                                {{ $row->satuan }}
                            </td>
                            <td class="text-end fw-medium text-secondary small">
                                Rp {{ number_format($hargaSatuan, 0, ',', '.') }}
                            </td>
                            <td class="text-end fw-bold text-success small">
                                Rp {{ number_format($totalHarga, 0, ',', '.') }}
                            </td>
                            <td>
                                @if($row->status == 'Selesai / Barang Terkirim')
                                    <span class="badge bg-success-subtle text-success border border-success-subtle px-2 py-1 rounded-pill small">
                                        <i class="bi bi-check-circle-fill me-1"></i>Selesai / Terkirim
                                    </span>
                                @elseif($row->status == 'Disetujui / Faktur Diterbitkan')
                                    <span class="badge bg-info-subtle text-info border border-info-subtle px-2 py-1 rounded-pill small">
                                        <i class="bi bi-file-earmark-pdf-fill me-1"></i>Faktur Diterbitkan
                                    </span>
                                @elseif($row->status == 'Ditolak')
                                    <span class="badge bg-danger-subtle text-danger border border-danger-subtle px-2 py-1 rounded-pill small">
                                        <i class="bi bi-x-circle-fill me-1"></i>Ditolak
                                    </span>
                                @else
                                    <span class="badge bg-warning-subtle text-warning-emphasis border border-warning-subtle px-2 py-1 rounded-pill small">
                                        <i class="bi bi-clock-history me-1"></i>Menunggu Pengecekan
                                    </span>
                                @endif
                            </td>
                            <td>
                                <div class="d-flex justify-content-center gap-1">
                                    @if($row->status == 'Menunggu Pengecekan Stok')
                                        @can('manage-faktur-pengeluaran')
                                        <form action="{{ route('pengeluaran-barang-jadi.konfirmasiFaktur', $row->id) }}" method="POST" class="d-inline">
                                            @csrf
                                            <button type="submit" class="btn btn-sm btn-primary fw-semibold px-2" title="Konfirmasi & Menerbitkan Faktur" onclick="return confirm('Apakah Anda yakin ingin mengonfirmasi & menerbitkan faktur? Stok barang jadi akan dipotong.')">
                                                <i class="bi bi-receipt me-1"></i>Faktur
                                            </button>
                                        </form>
                                        <form action="{{ route('pengeluaran-barang-jadi.reject', $row->id) }}" method="POST" class="d-inline">
                                            @csrf
                                            <button type="submit" class="btn btn-sm btn-outline-danger px-2" title="Tolak Pesanan" onclick="return confirm('Apakah Anda yakin ingin menolak pesanan ini?')">
                                                <i class="bi bi-x-lg"></i>
                                            </button>
                                        </form>
                                        @endcan

                                        @can('edit-pengeluaran')
                                        <button type="button" class="btn btn-sm btn-outline-warning btn-edit px-2" 
                                            data-bs-toggle="modal" 
                                            data-bs-target="#modalEditPengeluaran"
                                            data-id="{{ $row->id }}"
                                            data-faktur="{{ $row->no_faktur_penjualan }}"
                                            data-tanggal="{{ $row->tanggal_keluar }}"
                                            data-client="{{ $row->nama_client }}"
                                            data-produk="{{ $row->produk_jadi_id }}"
                                            data-qty="{{ $row->qty_keluar }}"
                                            data-metode="{{ $row->metode_pengiriman ?? 'Pengiriman Internal (Tim Logistik Damarindo)' }}"
                                            data-status="{{ $row->status }}"
                                            title="Edit Data">
                                            <i class="bi bi-pencil-square"></i>
                                        </button>
                                        <button type="button" class="btn btn-sm btn-outline-danger btn-delete px-2" data-id="{{ $row->id }}" title="Hapus Data">
                                            <i class="bi bi-trash-fill"></i>
                                        </button>
                                        <form id="delete-form-{{ $row->id }}" action="{{ route('pengeluaran-barang-jadi.destroy', $row->id) }}" method="POST" class="d-none">
                                            @csrf
                                            @method('DELETE')
                                        </form>
                                        @endcan

                                        @cannot('manage-faktur-pengeluaran')
                                            @cannot('edit-pengeluaran')
                                                <span class="badge bg-light text-muted border px-2 py-1"><i class="bi bi-eye me-1"></i>Read-Only</span>
                                            @endcannot
                                        @endcannot

                                    @elseif($row->status == 'Disetujui / Faktur Diterbitkan')
                                        <a href="{{ route('pengeluaran-barang-jadi.downloadFaktur', $row->id) }}" target="_blank" class="btn btn-sm btn-danger fw-semibold px-2" title="Cetak Faktur PDF">
                                            <i class="bi bi-file-earmark-pdf-fill me-1"></i>Cetak
                                        </a>
                                        @can('manage-faktur-pengeluaran')
                                        <form action="{{ route('pengeluaran-barang-jadi.konfirmasiPengiriman', $row->id) }}" method="POST" class="d-inline">
                                            @csrf
                                            <button type="submit" class="btn btn-sm btn-success fw-semibold px-2" title="Konfirmasi Pengiriman Selesai" onclick="return confirm('Apakah barang telah selesai dikirim ke pelanggan?')">
                                                <i class="bi bi-truck me-1"></i>Kirim
                                            </button>
                                        </form>
                                        <form action="{{ route('pengeluaran-barang-jadi.reject', $row->id) }}" method="POST" class="d-inline">
                                            @csrf
                                            <button type="submit" class="btn btn-sm btn-outline-danger px-2" title="Batalkan Faktur & Restok" onclick="return confirm('Apakah Anda yakin ingin membatalkan pesanan ini? Stok barang jadi akan dikembalikan.')">
                                                <i class="bi bi-x-circle me-1"></i>Batal
                                            </button>
                                        </form>
                                        @endcan

                                    @elseif($row->status == 'Selesai / Barang Terkirim')
                                        <a href="{{ route('pengeluaran-barang-jadi.downloadFaktur', $row->id) }}" target="_blank" class="btn btn-sm btn-outline-danger fw-semibold px-2" title="Cetak Faktur PDF">
                                            <i class="bi bi-file-earmark-pdf-fill me-1"></i>Cetak Faktur
                                        </a>
                                    @else
                                        <span class="text-muted small">-</span>
                                    @endif
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="11" class="text-center py-5 text-muted">
                                <i class="bi bi-box-arrow-up-right d-block display-6 mb-2 text-secondary opacity-50"></i>
                                Belum ada data pengeluaran barang yang terdaftar di sistem.
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    {{-- Pagination Section --}}
    <div class="d-flex justify-content-between align-items-center mt-3 px-1">
        <span class="small text-muted">
            Menampilkan {{ $pengeluaran->firstItem() ?? 0 }} - {{ $pengeluaran->lastItem() ?? 0 }} dari {{ $pengeluaran->total() ?? 0 }} data
        </span>
        <div>
            @if ($pengeluaran->hasPages())
                {{ $pengeluaran->withQueryString()->links('pagination::bootstrap-5') }}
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
</div>

{{-- MODAL TAMBAH PENGELUARAN --}}
<div class="modal fade" id="modalTambahPengeluaran" data-bs-backdrop="static" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content border-0 shadow">
            <div class="modal-header bg-success text-white">
                <h5 class="modal-title fw-bold"><i class="bi bi-plus-circle-fill me-2"></i>Input Pesanan Klien / Pengeluaran</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('pengeluaran-barang-jadi.store') }}" method="POST">
                @csrf
                <div class="modal-body row g-3">
                    <div class="col-md-6">
                        <label class="form-label fw-bold small">Tanggal Order / Keluar <span class="text-danger">*</span></label>
                        <input type="date" name="tanggal_keluar" class="form-control" value="{{ date('Y-m-d') }}" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-bold small">Nama Klien / Konsumen <span class="text-danger">*</span></label>
                        <input type="text" name="nama_client" class="form-control" required placeholder="Nama PT / Toko / Klien">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-bold small">Pilih Barang Jadi <span class="text-danger">*</span></label>
                        <select name="produk_jadi_id" id="tambah_produk_jadi_id" class="form-select" required>
                            <option value="" data-satuan="Unit" data-konversi="1" data-harga="0">-- Pilih Barang --</option>
                            @foreach($produkMaster as $p)
                                <option value="{{ $p->id }}" 
                                        data-satuan="{{ $p->satuan }}" 
                                        data-konversi="{{ $p->konversi_kg ?? 1 }}" 
                                        data-harga="{{ $p->harga_satuan ?? $p->harga_jual ?? 0 }}">
                                    {{ $p->nama_produk }} (Stok Real-time: {{ \App\Models\ProdukJadi::formatCleanNumber($p->stok) }} {{ $p->satuan }})
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-bold small">
                            Jumlah (Qty) Permintaan <span class="text-danger">*</span>
                            <span id="badge_satuan_tambah" class="badge bg-primary-subtle text-primary border border-primary-subtle ms-1">Satuan Kemasan</span>
                        </label>
                        <input type="number" name="qty_keluar" id="input_qty_tambah" class="form-control" min="1" step="any" required placeholder="0">
                        <small id="helper_konversi_tambah" class="text-primary fw-semibold mt-1 d-block">
                            <i class="bi bi-info-circle me-1"></i>Masukkan Qty dalam kemasan (bukan Kg).
                        </small>
                    </div>

                    {{-- Dynamic Price & Subtotal Live Display --}}
                    <div class="col-md-6">
                        <label class="form-label fw-bold small">Harga Satuan (Rp)</label>
                        <input type="text" id="display_harga_satuan_tambah" class="form-control bg-light fw-semibold text-secondary" value="Rp 0" readonly>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-bold small">Subtotal Live (Rp)</label>
                        <input type="text" id="display_subtotal_tambah" class="form-control bg-success-subtle border-success text-success fw-bold" value="Rp 0" readonly>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-bold small">Metode Pengiriman</label>
                        <select name="metode_pengiriman" class="form-select">
                            <option value="Pengiriman Internal (Tim Logistik Damarindo)" selected>Pengiriman Internal (Tim Logistik Damarindo)</option>
                            <option value="Pengambilan Mandiri oleh Pembeli (Self Pickup)">Pengambilan Mandiri oleh Pembeli (Self Pickup)</option>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-bold small">Status Pengajuan</label>
                        <input type="text" class="form-control bg-light" value="Menunggu Pengecekan Stok" readonly disabled>
                    </div>
                </div>
                <div class="modal-footer bg-light">
                    <button type="button" class="btn btn-secondary fw-bold" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-success fw-bold px-4">Simpan Pesanan Klien</button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- MODAL EDIT PENGELUARAN --}}
<div class="modal fade" id="modalEditPengeluaran" data-bs-backdrop="static" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content border-0 shadow">
            <div class="modal-header bg-warning text-dark">
                <h5 class="modal-title fw-bold"><i class="bi bi-pencil-square me-2"></i>Ubah Data Pesanan Klien</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="formEditPengeluaran" method="POST">
                @csrf
                @method('PUT')
                <div class="modal-body row g-3">
                    <div class="col-md-6">
                        <label class="form-label fw-bold small">No. Faktur Penjualan</label>
                        <input type="text" id="edit_faktur" class="form-control bg-light font-monospace" readonly disabled>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-bold small">Tanggal Order / Keluar <span class="text-danger">*</span></label>
                        <input type="date" name="tanggal_keluar" id="edit_tanggal" class="form-control" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-bold small">Nama Klien / Konsumen <span class="text-danger">*</span></label>
                        <input type="text" name="nama_client" id="edit_client" class="form-control" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-bold small">Pilih Barang Jadi <span class="text-danger">*</span></label>
                        <select name="produk_jadi_id" id="edit_produk_id" class="form-select" required>
                            @foreach($produkMaster as $p)
                                <option value="{{ $p->id }}" 
                                        data-satuan="{{ $p->satuan }}" 
                                        data-konversi="{{ $p->konversi_kg ?? 1 }}" 
                                        data-harga="{{ $p->harga_satuan ?? $p->harga_jual ?? 0 }}">
                                    {{ $p->nama_produk }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-bold small">
                            Jumlah (Qty) Permintaan <span class="text-danger">*</span>
                            <span id="badge_satuan_edit" class="badge bg-warning-subtle text-warning-emphasis border border-warning-subtle ms-1">Satuan Kemasan</span>
                        </label>
                        <input type="number" name="qty_keluar" id="edit_qty" class="form-control" min="1" step="any" required>
                        <small id="helper_konversi_edit" class="text-warning-emphasis fw-semibold mt-1 d-block">
                            <i class="bi bi-info-circle me-1"></i>Masukkan Qty dalam kemasan (bukan Kg).
                        </small>
                    </div>

                    {{-- Dynamic Price & Subtotal Live Display (Edit) --}}
                    <div class="col-md-6">
                        <label class="form-label fw-bold small">Harga Satuan (Rp)</label>
                        <input type="text" id="display_harga_satuan_edit" class="form-control bg-light fw-semibold text-secondary" value="Rp 0" readonly>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-bold small">Subtotal Live (Rp)</label>
                        <input type="text" id="display_subtotal_edit" class="form-control bg-warning-subtle border-warning text-dark fw-bold" value="Rp 0" readonly>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-bold small">Metode Pengiriman</label>
                        <select name="metode_pengiriman" id="edit_metode_pengiriman" class="form-select">
                            <option value="Pengiriman Internal (Tim Logistik Damarindo)">Pengiriman Internal (Tim Logistik Damarindo)</option>
                            <option value="Pengambilan Mandiri oleh Pembeli (Self Pickup)">Pengambilan Mandiri oleh Pembeli (Self Pickup)</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer bg-light">
                    <button type="button" class="btn btn-secondary fw-bold" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-warning fw-bold px-4">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>
</div>

@push('scripts')
<script>
    document.addEventListener("DOMContentLoaded", function() {
        // Dynamic Unit, Conversion Helper & Live Subtotal Calculation
        function updateUnitInfo(mode) {
            const selectEl = document.getElementById(mode === 'tambah' ? 'tambah_produk_jadi_id' : 'edit_produk_id');
            const qtyInput = document.getElementById(mode === 'tambah' ? 'input_qty_tambah' : 'edit_qty');
            const badgeEl = document.getElementById(mode === 'tambah' ? 'badge_satuan_tambah' : 'badge_satuan_edit');
            const helperEl = document.getElementById(mode === 'tambah' ? 'helper_konversi_tambah' : 'helper_konversi_edit');
            const displayHarga = document.getElementById(mode === 'tambah' ? 'display_harga_satuan_tambah' : 'display_harga_satuan_edit');
            const displaySubtotal = document.getElementById(mode === 'tambah' ? 'display_subtotal_tambah' : 'display_subtotal_edit');

            if (!selectEl || !qtyInput || !badgeEl || !helperEl) return;

            const selectedOption = selectEl.options[selectEl.selectedIndex];
            const satuan = (selectedOption && selectedOption.value) ? (selectedOption.getAttribute('data-satuan') || 'Unit') : 'Unit';
            const konversi = (selectedOption && selectedOption.value) ? parseFloat(selectedOption.getAttribute('data-konversi') || '1') : 1;
            const harga = (selectedOption && selectedOption.value) ? parseFloat(selectedOption.getAttribute('data-harga') || '0') : 0;
            const qty = parseFloat(qtyInput.value || '0');

            badgeEl.innerText = satuan;

            if (selectedOption && selectEl.value) {
                const totalKg = (qty * konversi).toLocaleString('id-ID', { maximumFractionDigits: 2 });
                const konversiStr = konversi.toLocaleString('id-ID', { maximumFractionDigits: 2 });
                helperEl.innerHTML = `<i class="bi bi-info-circle me-1"></i>Masukkan Qty dalam <strong>${satuan}</strong>. (1 ${satuan} = ${konversiStr} Kg &rarr; Total: <strong>${totalKg} Kg</strong>)`;
            } else {
                helperEl.innerHTML = `<i class="bi bi-info-circle me-1"></i>Masukkan Qty dalam unit kemasan (bukan Kg).`;
            }

            // Calculation Live Price & Subtotal Rp
            const subtotal = qty * harga;
            if (displayHarga) {
                displayHarga.value = `Rp ${harga.toLocaleString('id-ID')}`;
            }
            if (displaySubtotal) {
                displaySubtotal.value = `Rp ${subtotal.toLocaleString('id-ID')}`;
            }
        }

        // Handle Edit Button Click & Modal Population
        const editButtons = document.querySelectorAll('.btn-edit');
        editButtons.forEach(button => {
            button.addEventListener('click', function() {
                const id = this.getAttribute('data-id');
                document.getElementById('formEditPengeluaran').setAttribute('action', `/pengeluaran-barang-jadi/${id}`);
                
                document.getElementById('edit_faktur').value = this.getAttribute('data-faktur') || '-';
                document.getElementById('edit_tanggal').value = this.getAttribute('data-tanggal') || '';
                document.getElementById('edit_client').value = this.getAttribute('data-client') || '';
                document.getElementById('edit_produk_id').value = this.getAttribute('data-produk') || '';
                document.getElementById('edit_qty').value = this.getAttribute('data-qty') || '0';
                document.getElementById('edit_metode_pengiriman').value = this.getAttribute('data-metode') || 'Pengiriman Internal (Tim Logistik Damarindo)';

                // Trigger kalkulasi setelah nilai dipasang ke form edit
                setTimeout(() => updateUnitInfo('edit'), 50);
            });
        });

        // Handle Delete Button SweetAlert / Standard Confirmation
        const deleteButtons = document.querySelectorAll('.btn-delete');
        deleteButtons.forEach(button => {
            button.addEventListener('click', function() {
                const id = this.getAttribute('data-id');
                if (confirm('Apakah Anda yakin ingin menghapus data pengeluaran ini?')) {
                    document.getElementById(`delete-form-${id}`).submit();
                }
            });
        });

        // Attach Event Listeners to Add Form Controls
        const selectTambah = document.getElementById('tambah_produk_jadi_id');
        const inputTambah = document.getElementById('input_qty_tambah');
        if (selectTambah && inputTambah) {
            selectTambah.addEventListener('change', () => updateUnitInfo('tambah'));
            inputTambah.addEventListener('input', () => updateUnitInfo('tambah'));
        }

        // Attach Event Listeners to Edit Form Controls
        const selectEdit = document.getElementById('edit_produk_id');
        const inputEdit = document.getElementById('edit_qty');
        if (selectEdit && inputEdit) {
            selectEdit.addEventListener('change', () => updateUnitInfo('edit'));
            inputEdit.addEventListener('input', () => updateUnitInfo('edit'));
        }
    });
</script>
@endpush
@endsection