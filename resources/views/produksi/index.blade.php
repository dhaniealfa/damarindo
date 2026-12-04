@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
        <div>
            <h4 class="fw-bold text-dark mb-1">Kelola Data Produksi</h4>
            <p class="text-muted small mb-0">Manajemen pengajuan produksi dan persetujuan (approval) stok barang jadi.</p>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('produksi.cetak', request()->all()) }}" target="_blank" class="btn btn-outline-danger fw-bold px-3 shadow-sm d-flex align-items-center">
                <i class="bi bi-printer-fill me-2"></i> Cetak Data
            </a>
            @can('create-produksi')
            <button type="button" class="btn btn-success fw-bold px-3 shadow-sm d-flex align-items-center" data-bs-toggle="modal" data-bs-target="#modalTambahProduksi">
                <i class="bi bi-plus-circle-fill me-2"></i> Tambah Produksi Baru
            </button>
            @endcan
        </div>
    </div>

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
    @include('layouts.datatable-header', ['collection' => $produksis])

    <div class="card border-0 shadow-sm rounded-3">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light text-muted small fw-bold">
                        <tr>
                            <th class="ps-4 py-3" style="width: 50px;">NO</th>
                            <th class="py-3" style="width: 120px;">KODE</th>

                            {{-- FILTER TANGGAL PRODUKSI --}}
                            <th class="py-3" style="width: 150px;">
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

                            {{-- FILTER PRODUK JADI --}}
                            <th class="py-3" style="width: 180px;">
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

                            <th class="py-3" style="width: 100px;">TOTAL BAHAN</th>
                            <th class="py-3" style="width: 100px;">QTY DIPAKAI</th>
                            <th class="py-3" style="width: 120px;">HASIL PRODUKSI</th>

                            {{-- FILTER STATUS PRODUKSI --}}
                            <th class="py-3" style="width: 170px;">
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
                                        <li><a class="dropdown-item {{ request('status') == 'Menunggu Gudang' ? 'active' : '' }}" href="{{ request()->fullUrlWithQuery(['status' => 'Menunggu Gudang']) }}">Menunggu Gudang</a></li>
                                        <li><a class="dropdown-item {{ request('status') == 'Disetujui Gudang' ? 'active' : '' }}" href="{{ request()->fullUrlWithQuery(['status' => 'Disetujui Gudang']) }}">Disetujui Gudang</a></li>
                                        <li><a class="dropdown-item {{ request('status') == 'Terverifikasi' ? 'active' : '' }}" href="{{ request()->fullUrlWithQuery(['status' => 'Terverifikasi']) }}">Terverifikasi</a></li>
                                        <li><a class="dropdown-item {{ request('status') == 'Ditolak' ? 'active' : '' }}" href="{{ request()->fullUrlWithQuery(['status' => 'Ditolak']) }}">Ditolak</a></li>
                                    </ul>
                                </div>
                            </th>

                            <th class="py-3" style="width: 140px;">CATATAN</th>
                            <th class="py-3 text-center" style="width: 160px;">AKSI</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($produksis as $index => $produksi)
                        <tr>
                            <td class="ps-4 text-muted small fw-bold">{{ $produksis->firstItem() + $index }}</td>
                            <td><span class="badge bg-light text-dark border fw-bold">{{ $produksi->kode_produksi }}</span></td>
                            <td>{{ \Carbon\Carbon::parse($produksi->tanggal_produksi)->format('d-m-Y') }}</td>
                            <td>
                                <div class="fw-bold text-dark text-truncate" style="max-width: 160px;" title="{{ $produksi->produkJadi->nama_produk ?? '-' }}">
                                    {{ $produksi->produkJadi->nama_produk ?? '-' }}
                                </div>
                            </td>
                            <td>{{ $produksi->details->count() }} Jenis</td>
                            <td>{{ \App\Models\ProdukJadi::formatCleanNumber($produksi->details->sum('qty_dipakai')) }} Kg</td>
                            <td><div class="fw-bold text-success">{{ \App\Models\ProdukJadi::formatCleanNumber($produksi->hasil_produksi) }} {{ $produksi->produkJadi->satuan ?? '' }}</div></td>
                            <td>
                                @if($produksi->status === 'Terverifikasi' || $produksi->status === 'Disetujui')
                                    <span class="badge bg-success-subtle text-success border border-success-subtle px-2 py-1"><i class="bi bi-patch-check-fill me-1"></i> Terverifikasi</span>
                                @elseif($produksi->status === 'Disetujui Gudang')
                                    <span class="badge bg-info-subtle text-info border border-info-subtle px-2 py-1"><i class="bi bi-box-seam me-1"></i> Disetujui Gudang</span>
                                @elseif($produksi->status === 'Ditolak')
                                    <span class="badge bg-danger-subtle text-danger border border-danger-subtle px-2 py-1"><i class="bi bi-x-circle-fill me-1"></i> Ditolak</span>
                                @else
                                    <span class="badge bg-warning-subtle text-warning border border-warning-subtle px-2 py-1"><i class="bi bi-clock-history me-1"></i> Menunggu Gudang</span>
                                @endif
                            </td>
                            <td><span class="text-muted small text-truncate d-inline-block" style="max-width: 140px;">{{ $produksi->catatan ?? '-' }}</span></td>
                            <td class="text-end pe-3">
                                <div class="d-flex justify-content-center gap-1">
                                    {{-- TOMBOL DETAIL (BUKA MODAL) --}}
                                    <button type="button" class="btn btn-sm btn-outline-info btn-detail" 
                                        data-bs-toggle="modal" 
                                        data-bs-target="#modalDetailProduksi"
                                        data-id="{{ $produksi->id_produksi }}" title="Detail Produksi">
                                        <i class="bi bi-eye-fill"></i>
                                    </button>

                                    {{-- TOMBOL EDIT & HAPUS: Tampil SELAMA status BELUM "Terverifikasi" dan BUKAN "Ditolak" --}}
                                    @if($produksi->status !== 'Terverifikasi' && $produksi->status !== 'Disetujui' && $produksi->status !== 'Ditolak')
                                        @can('edit-produksi')
                                        {{-- TOMBOL EDIT --}}
                                        <button type="button" class="btn btn-sm btn-outline-warning btn-edit" 
                                            data-bs-toggle="modal" 
                                            data-bs-target="#modalEditProduksi"
                                            data-id="{{ $produksi->id_produksi }}" title="Ubah">
                                            <i class="bi bi-pencil-square"></i>
                                        </button>

                                        {{-- TOMBOL HAPUS --}}
                                        <button type="button" class="btn btn-sm btn-outline-danger btn-delete" data-id="{{ $produksi->id_produksi }}" title="Hapus">
                                            <i class="bi bi-trash-fill"></i>
                                        </button>
                                        <form id="delete-form-{{ $produksi->id_produksi }}" action="{{ route('produksi.destroy', $produksi->id_produksi) }}" method="POST" class="d-none">
                                            @csrf
                                            @method('DELETE')
                                        </form>
                                        @endcan
                                    @endif
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="10" class="text-center py-5 text-muted">Belum ada data produksi tersimpan.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    {{-- FOOTER LINK PAGINATION --}}
    <div class="d-flex justify-content-end mt-3 px-1">
        @if ($produksis->hasPages())
            {{ $produksis->withQueryString()->links('pagination::bootstrap-5') }}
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

{{-- ==================== MODAL TAMBAH PRODUKSI ==================== --}}
<div class="modal fade" id="modalTambahProduksi" data-bs-backdrop="static" tabindex="-1" aria-labelledby="modalTambahProduksiLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <div class="modal-header bg-success text-white">
                <h5 class="modal-title fw-bold" id="modalTambahProduksiLabel"><i class="bi bi-plus-circle-fill me-2"></i>Tambah Produksi Baru</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('produksi.store') }}" method="POST">
                @csrf
                <div class="modal-body row g-3">
                    <div class="col-md-6">
                        <label class="form-label fw-bold small">Tanggal Produksi</label>
                        <input type="date" name="tanggal_produksi" class="form-control" required value="{{ date('Y-m-d') }}">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-bold small">Pilih Produk Jadi</label>
                        <select name="produk_jadi_id" id="produk_jadi_id" class="form-select select-produk-jadi" required>
                            <option value="" disabled selected>-- Pilih Produk --</option>
                            @foreach($produkMaster as $p)
                                <option value="{{ $p->id }}" data-satuan="{{ $p->satuan }}" data-konversi="{{ $p->konversi_kg ?? 1 }}">{{ $p->nama_produk }} (Stok Real-Time: {{ \App\Models\ProdukJadi::formatCleanNumber($p->stok) }} {{ $p->satuan }})</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-bold small">Hasil Jadi Produksi</label>
                        <div class="input-group">
                            <input type="number" step="any" name="hasil_produksi" id="hasil_produksi_add" class="form-control" required placeholder="0">
                            <span class="input-group-text bg-light text-muted fw-bold" id="addon_satuan_produksi_add">-</span>
                        </div>
                    </div>
                    <div class="col-md-8">
                        <label class="form-label fw-bold small">Catatan / Keterangan</label>
                        <textarea name="catatan" class="form-control" rows="1" placeholder="Keterangan tambahan proses produksi..."></textarea>
                    </div>

                    {{-- Table Rows Bahan Baku Add --}}
                    <div class="col-12 mt-4">
                        <div class="mb-2">
                            <h6 class="fw-bold text-dark mb-0"><i class="bi bi-egg-fried me-2"></i>Komposisi Bahan Baku</h6>
                        </div>
                        <table class="table table-bordered align-middle small" id="tabel-bahan-add">
                            <thead class="table-light fw-bold text-muted text-center">
                                <tr>
                                    <th>Pilih Bahan Baku</th>
                                    <style>#tabel-bahan-add th, #tabel-bahan-edit th { font-weight: bold; }</style>
                                    <style>#tabel-bahan-add th, #tabel-bahan-edit th { font-weight: bold; }</style>
                                    <th style="width: 150px;">Satuan</th>
                                    <th style="width: 180px;">Qty Dipakai</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>
                                        <select name="bahan_id[]" class="form-select select-bahan" required>
                                            <option value="" disabled selected>-- Pilih Bahan --</option>
                                            @foreach($bahans as $b)
                                                <option value="{{ $b->id }}" data-satuan="{{ $b->satuan_bahan }}" data-stok="{{ $b->sisa_stok_live ?? 0 }}">
                                                    {{ $b->nama_bahan }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </td>
                                    <td>
                                        <input type="text" class="form-control field-satuan" readonly placeholder="-">
                                    </td>
                                    <td>
                                        <input type="number" step="any" name="qty_dipakai[]" class="form-control field-qty" required placeholder="0">
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
                <div class="modal-footer bg-light">
                    <button type="button" class="btn btn-secondary fw-bold" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-success fw-bold px-4">Simpan Pengajuan</button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- ==================== MODAL EDIT PRODUKSI ==================== --}}
<div class="modal fade" id="modalEditProduksi" data-bs-backdrop="static" tabindex="-1" aria-labelledby="modalEditProduksiLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <div class="modal-header bg-warning text-dark">
                <h5 class="modal-title fw-bold" id="modalEditProduksiLabel"><i class="bi bi-pencil-square me-2"></i>Ubah Data Produksi</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="formEditProduksi" method="POST">
                @csrf
                @method('PUT')
                <div class="modal-body row g-3">
                    <div class="col-md-4">
                        <label class="form-label fw-bold small">Kode Produksi</label>
                        <input type="text" id="edit_kode_produksi" class="form-control" readonly disabled>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-bold small">Tanggal Produksi</label>
                        <input type="date" name="tanggal_produksi" id="edit_tanggal_produksi" class="form-control" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-bold small">Pilih Produk Jadi</label>
                        <select name="produk_jadi_id" id="edit_produk_jadi_id" class="form-select select-produk-jadi" required>
                            <option value="" disabled selected>-- Pilih Produk --</option>
                            @foreach($produkMaster as $p)
                                <option value="{{ $p->id }}" data-satuan="{{ $p->satuan }}" data-konversi="{{ $p->konversi_kg ?? 1 }}">{{ $p->nama_produk }} (Stok Real-Time: {{ \App\Models\ProdukJadi::formatCleanNumber($p->stok) }} {{ $p->satuan }})</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-bold small">Hasil Jadi Produksi</label>
                        <div class="input-group">
                            <input type="number" step="any" name="hasil_produksi" id="edit_hasil_produksi" class="form-control" required>
                            <span class="input-group-text bg-light text-muted fw-bold" id="addon_satuan_produksi_edit">-</span>
                        </div>
                    </div>
                    <div class="col-md-8">
                        <label class="form-label fw-bold small">Catatan / Keterangan</label>
                        <textarea name="catatan" id="edit_catatan" class="form-control" rows="1"></textarea>
                    </div>

                    {{-- Table Rows Bahan Baku Edit --}}
                    <div class="col-12 mt-4">
                        <div class="mb-2">
                            <h6 class="fw-bold text-dark mb-0"><i class="bi bi-egg-fried me-2"></i>Komposisi Bahan Baku</h6>
                        </div>
                        <table class="table table-bordered align-middle small" id="tabel-bahan-edit">
                            <thead class="table-light fw-bold text-muted text-center">
                                <tr>
                                    <th>Pilih Bahan Baku</th>
                                    <th style="width: 150px;">Satuan</th>
                                    <th style="width: 180px;">Qty Dipakai</th>
                                </tr>
                            </thead>
                            <tbody>
                                {{-- Baris akan di-generate via JavaScript AJAX --}}
                            </tbody>
                        </table>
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

{{-- ==================== MODAL DETAIL PRODUKSI ==================== --}}
<div class="modal fade" id="modalDetailProduksi" tabindex="-1" aria-labelledby="modalDetailProduksiLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <div class="modal-header bg-info text-white">
                <h5 class="modal-title fw-bold" id="modalDetailProduksiLabel"><i class="bi bi-info-circle-fill me-2"></i>Detail Komposisi Produksi</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3 border-bottom pb-2">
                    <div class="row small mb-1"><div class="col-4 fw-bold">Kode Produksi:</div><div class="col-8" id="view_kode"></div></div>
                    <div class="row small mb-1"><div class="col-4 fw-bold">Tanggal:</div><div class="col-8" id="view_tanggal"></div></div>
                    <div class="row small mb-1"><div class="col-4 fw-bold">Produk Jadi:</div><div class="col-8 fw-bold text-primary" id="view_produk_jadi"></div></div>
                    <div class="row small mb-1"><div class="col-4 fw-bold">Hasil Jadi:</div><div class="col-8 fw-bold text-success" id="view_hasil"></div></div>
                    <div class="row small mb-1"><div class="col-4 fw-bold">Status:</div><div class="col-8" id="view_status"></div></div>
                    <div class="row small mb-1"><div class="col-4 fw-bold">Disetujui Gudang:</div><div class="col-8 text-muted" id="view_approved_by">-</div></div>
                    <div class="row small mb-1"><div class="col-4 fw-bold">Verifikasi Manajer:</div><div class="col-8 text-muted" id="view_verified_by">-</div></div>
                </div>
                <h6 class="fw-bold text-secondary small mb-2">Daftar Bahan Digunakan:</h6>
                <div class="table-responsive">
                    <table class="table table-sm table-striped border align-middle custom-table-detail small">
                        <thead class="table-light text-muted">
                            <tr>
                                <th>Nama Bahan</th>
                                <th class="text-center" style="width: 150px;">Jumlah Pemakaian</th>
                            </tr>
                        </thead>
                        <tbody id="detail-bahan-list">
                            {{-- Diisi via JS --}}
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="modal-footer bg-light d-flex justify-content-between">
                <div id="modal-actions-container">
                    {{-- Tombol Aksi Persetujuan Gudang (Tahap 1) --}}
                    @can('approve-produksi')
                    <div id="action-gudang-box" class="d-none">
                        <form id="formGudangApprove" method="POST" class="d-inline">
                            @csrf
                            <button type="button" class="btn btn-success fw-bold px-3 btn-confirm-action" 
                                data-confirm-title="Setujui Pengeluaran Bahan Gudang?" 
                                data-confirm-text="Apakah Anda yakin ingin menyetujui pengeluaran bahan ini? Stok bahan baku akan dipotong dan stok barang jadi akan bertambah." 
                                data-confirm-icon="question" 
                                data-confirm-btn-color="#198754" 
                                data-confirm-btn-text="Ya, Setujui Gudang!">
                                <i class="bi bi-box-seam me-1"></i> Setujui Gudang
                            </button>
                        </form>
                        <form id="formGudangReject" method="POST" class="d-inline ms-1">
                            @csrf
                            <button type="button" class="btn btn-outline-danger fw-bold px-3 btn-confirm-action" 
                                data-confirm-title="Tolak Pengajuan Produksi?" 
                                data-confirm-text="Apakah Anda yakin ingin menolak pengajuan produksi ini?" 
                                data-confirm-icon="warning" 
                                data-confirm-btn-color="#dc3545" 
                                data-confirm-btn-text="Ya, Tolak!">
                                <i class="bi bi-x-lg me-1"></i> Tolak
                            </button>
                        </form>
                    </div>
                    @endcan

                    {{-- Tombol Aksi Verifikasi Manajer Produksi (Tahap 2 Final) --}}
                    @can('approve-produksi')
                    <div id="action-manajer-box" class="d-none">
                        <form id="formManajerVerify" method="POST" class="d-inline">
                            @csrf
                            <button type="button" class="btn btn-primary fw-bold px-3 btn-confirm-action" 
                                data-confirm-title="Verifikasi Final Produksi?" 
                                data-confirm-text="Apakah Anda yakin ingin memverifikasi final data produksi ini? Data akan dikunci secara permanen dan masuk ke Laporan Produksi." 
                                data-confirm-icon="question" 
                                data-confirm-btn-color="#0d6efd" 
                                data-confirm-btn-text="Ya, Verifikasi Final!">
                                <i class="bi bi-patch-check-fill me-1"></i> Verifikasi Final (Manajer)
                            </button>
                        </form>
                        <form id="formManajerReject" method="POST" class="d-inline ms-1">
                            @csrf
                            <button type="button" class="btn btn-outline-danger fw-bold px-3 btn-confirm-action" 
                                data-confirm-title="Tolak Pengajuan Produksi?" 
                                data-confirm-text="Apakah Anda yakin ingin menolak pengajuan produksi ini?" 
                                data-confirm-icon="warning" 
                                data-confirm-btn-color="#dc3545" 
                                data-confirm-btn-text="Ya, Tolak!">
                                <i class="bi bi-x-lg me-1"></i> Tolak
                            </button>
                        </form>
                    </div>
                    @endcan

                    {{-- Info Terkunci --}}
                    <div id="locked-info-box" class="d-none">
                        <span class="badge bg-success-subtle text-success border border-success-subtle py-2 px-3"><i class="bi bi-lock-fill me-1"></i> Terverifikasi Final & Terkunci</span>
                    </div>
                </div>
                <button type="button" class="btn btn-secondary fw-bold px-4" data-bs-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    document.addEventListener("DOMContentLoaded", function() {

        const formatCleanJS = function(val) {
            if (val === null || val === undefined || isNaN(val)) return '0';
            const num = parseFloat(val);
            return num.toLocaleString('id-ID', { minimumFractionDigits: 0, maximumFractionDigits: 2 });
        };

        const optionBahanBaku = `
            <option value="" disabled selected>-- Pilih Bahan --</option>
            @foreach($bahans as $b)
                <option value="{{ $b->id }}" data-satuan="{{ $b->satuan_bahan }}" data-stok="{{ $b->sisa_stok_live ?? 0 }}">{{ $b->nama_bahan }}</option>
            @endforeach
        `;

        const tabelBahanAdd = document.querySelector("#tabel-bahan-add tbody");
        const tabelBahanEdit = document.querySelector("#tabel-bahan-edit tbody");

        // --- HELPER: UPDATE SATUAN & MAX STOK ---
        function updateQtyPlaceholderAndMax(selectElement, existingQty = 0) {
            const tr = selectElement.closest("tr");
            if (!tr) return;
            
            const qtyInput = tr.querySelector(".field-qty");
            const satuanInput = tr.querySelector(".field-satuan");
            const selectedOption = selectElement.options[selectElement.selectedIndex];
            
            if (selectedOption && qtyInput) {
                const satuan = selectedOption.getAttribute("data-satuan") || "-";
                const liveStok = parseFloat(selectedOption.getAttribute("data-stok")) || 0;
                const maxStok = liveStok + parseFloat(existingQty);
                
                if (satuanInput) satuanInput.value = satuan;
                qtyInput.placeholder = `Maksimal ${formatCleanJS(maxStok)}`;
                qtyInput.max = maxStok;
            }
        }

        // Event listener saat pilihan bahan baku berubah
        document.body.addEventListener("change", function(e) {
            if(e.target.classList.contains("select-bahan")) {
                updateQtyPlaceholderAndMax(e.target);
            }
        });

        // --- KALKULASI ULANG KUANTITAS BERDASARKAN HASIL PRODUKSI ---
        function recalculateRecipeQty(tbody, multiplierInput) {
            if (!tbody || !multiplierInput) return;
            const multiplier = parseFloat(multiplierInput.value) || 0;
            
            const rows = tbody.querySelectorAll("tr");
            rows.forEach(tr => {
                const qtyInput = tr.querySelector(".field-qty");
                if (qtyInput && qtyInput.hasAttribute("data-qty-standar")) {
                    const standar = parseFloat(qtyInput.getAttribute("data-qty-standar")) || 0;
                    if (standar > 0) {
                        const calculated = (standar * multiplier);
                        // Menggunakan round 2 desimal atau hapus desimal jika bulat
                        qtyInput.value = parseFloat(calculated.toFixed(2));
                    } else {
                        qtyInput.value = 0;
                    }
                }
            });
        }

        const inputHasilAdd = document.querySelector('#modalTambahProduksi input[name="hasil_produksi"]');
        if (inputHasilAdd && tabelBahanAdd) {
            inputHasilAdd.addEventListener("input", function() {
                recalculateRecipeQty(tabelBahanAdd, this);
            });
        }

        const inputHasilEdit = document.getElementById("edit_hasil_produksi");
        if (inputHasilEdit && tabelBahanEdit) {
            inputHasilEdit.addEventListener("input", function() {
                recalculateRecipeQty(tabelBahanEdit, this);
            });
        }

        // --- FETCH KOMPOSISI RESEP DARI API ---
        function fetchRecipe(productId, tbody, multiplierInput) {
            tbody.innerHTML = '<tr><td colspan="3" class="text-center py-3">Memuat komposisi produk...</td></tr>';
            
            fetch(`/api/resep-produk/${productId}`)
                .then(res => {
                    if(!res.ok) throw new Error("Network response error");
                    return res.json();
                })
                .then(data => {
                    tbody.innerHTML = '';
                    if (!data || data.length === 0) {
                        tbody.innerHTML = '<tr><td colspan="3" class="text-center text-muted py-3">Produk ini tidak memiliki resep/komposisi bahan.</td></tr>';
                        return;
                    }
                    
                    const multiplier = multiplierInput ? (parseFloat(multiplierInput.value) || 0) : 0;
                    
                    data.forEach(item => {
                        const tr = document.createElement("tr");
                        const standarQty = parseFloat(item.qty_standar) || 0;
                        const qtyCalculated = parseFloat((standarQty * multiplier).toFixed(2));
                        const liveStok = parseFloat(item.sisa_stok_live) || 0;

                        tr.innerHTML = `
                            <td>
                                <select name="bahan_id[]" class="form-select select-bahan bg-light" required style="pointer-events: none;" tabindex="-1">
                                    ${optionBahanBaku}
                                </select>
                            </td>
                            <td><input type="text" class="form-control field-satuan bg-light" readonly value="${item.satuan_bahan || '-'}" tabindex="-1"></td>
                            <td><input type="number" step="any" name="qty_dipakai[]" class="form-control field-qty bg-light" data-qty-standar="${standarQty}" readonly tabindex="-1" required value="${qtyCalculated}" max="${liveStok}" placeholder="Maksimal ${formatCleanJS(liveStok)}"></td>
                        `;
                        
                        const select = tr.querySelector("select");
                        select.value = item.bahan_id;
                        tbody.appendChild(tr);
                    });
                })
                .catch(err => {
                    console.error("Gagal mengambil resep:", err);
                    tbody.innerHTML = '<tr><td colspan="3" class="text-center text-danger py-3">Gagal memuat resep produk!</td></tr>';
                });
        }

        // --- UPDATE ADDON SATUAN & KONVERSI PRODUKSI ---
        function updateProduksiUnit(mode) {
            const selectEl = document.getElementById(mode === 'add' ? 'produk_jadi_id' : 'edit_produk_jadi_id');
            const addonEl = document.getElementById(mode === 'add' ? 'addon_satuan_produksi_add' : 'addon_satuan_produksi_edit');

            if (!selectEl || !addonEl) return;

            const selectedOption = selectEl.options[selectEl.selectedIndex];
            if (selectedOption && selectedOption.value) {
                const satuan = selectedOption.getAttribute('data-satuan') || 'Unit';
                const konversiAttr = selectedOption.getAttribute('data-konversi');
                const konversi = konversiAttr !== null ? parseFloat(konversiAttr) : null;

                if (konversi !== null && !isNaN(konversi) && konversi > 0) {
                    const konversiFormatted = formatCleanJS(konversi);
                    addonEl.innerText = `${satuan} (${konversiFormatted} Kg)`;
                } else {
                    addonEl.innerText = satuan;
                }
            } else {
                addonEl.innerText = '-';
            }
        }

        const selectAdd = document.getElementById("produk_jadi_id");
        if (selectAdd) {
            selectAdd.addEventListener("change", function() {
                updateProduksiUnit('add');
                if (this.value) {
                    fetchRecipe(this.value, tabelBahanAdd, inputHasilAdd);
                }
            });
        }

        const selectEdit = document.getElementById("edit_produk_jadi_id");
        if (selectEdit) {
            selectEdit.addEventListener("change", function() {
                updateProduksiUnit('edit');
                if (this.value) {
                    fetchRecipe(this.value, tabelBahanEdit, inputHasilEdit);
                }
            });
        }

        const modalTambahEl = document.getElementById('modalTambahProduksi');
        if (modalTambahEl) {
            modalTambahEl.addEventListener('show.bs.modal', function() {
                updateProduksiUnit('add');
            });
        }

        // --- EVENT DELEGATION: BUTTON DETAIL & EDIT ---
        document.body.addEventListener("click", function(e) {
            
            // 1. DETAIL PRODUKSI
            const btnDetail = e.target.closest(".btn-detail");
            if (btnDetail) {
                const id = btnDetail.getAttribute('data-id');
                
                document.getElementById("view_kode").innerText = "Memuat...";
                document.getElementById("view_tanggal").innerText = "Memuat...";
                document.getElementById("view_produk_jadi").innerText = "Memuat...";
                document.getElementById("view_hasil").innerText = "Memuat...";
                document.getElementById("view_status").innerText = "Memuat...";
                document.getElementById("view_approved_by").innerText = "Memuat...";
                document.getElementById("detail-bahan-list").innerHTML = '<tr><td colspan="2" class="text-center py-3">Memuat data komposisi...</td></tr>';

                fetch(`/produksi/${id}`)
                    .then(res => res.json())
                    .then(data => {
                        document.getElementById("view_kode").innerText = data.kode_produksi || '-';
                        document.getElementById("view_tanggal").innerText = data.tanggal_produksi || '-';
                        document.getElementById("view_produk_jadi").innerText = data.produk_jadi ? data.produk_jadi.nama_produk : '-';
                        document.getElementById("view_hasil").innerText = `${formatCleanJS(data.hasil_produksi)} ${data.produk_jadi ? data.produk_jadi.satuan : ''}`;
                        
                        // Status badge rendering
                        let badgeHtml = '';
                        if (data.status === 'Terverifikasi' || data.status === 'Disetujui') {
                            badgeHtml = '<span class="badge bg-success-subtle text-success border border-success-subtle px-2 py-1"><i class="bi bi-patch-check-fill me-1"></i> Terverifikasi</span>';
                        } else if (data.status === 'Disetujui Gudang') {
                            badgeHtml = '<span class="badge bg-info-subtle text-info border border-info-subtle px-2 py-1"><i class="bi bi-box-seam me-1"></i> Disetujui Gudang</span>';
                        } else if (data.status === 'Ditolak') {
                            badgeHtml = '<span class="badge bg-danger-subtle text-danger border border-danger-subtle px-2 py-1"><i class="bi bi-x-circle-fill me-1"></i> Ditolak</span>';
                        } else {
                            badgeHtml = '<span class="badge bg-warning-subtle text-warning border border-warning-subtle px-2 py-1"><i class="bi bi-clock-history me-1"></i> Menunggu Gudang</span>';
                        }
                        document.getElementById("view_status").innerHTML = badgeHtml;

                        // Approved by (Gudang)
                        let approvedText = '-';
                        if (data.approved_by && data.approved_by.name) {
                            const tglApp = data.approved_at ? ` (${data.approved_at.substring(0, 10)})` : '';
                            approvedText = `${data.approved_by.name}${tglApp}`;
                        }
                        document.getElementById("view_approved_by").innerText = approvedText;

                        // Verified by (Manajer)
                        let verifiedText = '-';
                        if (data.verified_by && data.verified_by.name) {
                            const tglVer = data.verified_at ? ` (${data.verified_at.substring(0, 10)})` : '';
                            verifiedText = `${data.verified_by.name}${tglVer}`;
                        }
                        document.getElementById("view_verified_by").innerText = verifiedText;
                        
                        let htmlRows = '';
                        if (data.details && data.details.length > 0) {
                            data.details.forEach(det => {
                                htmlRows += `<tr>
                                    <td>${det.bahan ? det.bahan.nama_bahan : 'Bahan Terhapus'}</td>
                                    <td class="text-center fw-bold">${formatCleanJS(det.qty_dipakai)} ${det.bahan ? det.bahan.satuan_bahan : ''}</td>
                                </tr>`;
                            });
                        } else {
                            htmlRows = '<tr><td colspan="2" class="text-center text-muted">Tidak ada rincian bahan.</td></tr>';
                        }
                        document.getElementById("detail-bahan-list").innerHTML = htmlRows;

                        // Konfigurasi Tombol Aksi Bertingkat di Footer Modal
                        const gudangBox = document.getElementById("action-gudang-box");
                        const manajerBox = document.getElementById("action-manajer-box");
                        const lockedBox = document.getElementById("locked-info-box");

                        if (gudangBox) gudangBox.classList.add("d-none");
                        if (manajerBox) manajerBox.classList.add("d-none");
                        if (lockedBox) lockedBox.classList.add("d-none");

                        if (data.status === 'Menunggu') {
                            if (gudangBox) {
                                gudangBox.classList.remove("d-none");
                                const formGudangApp = document.getElementById("formGudangApprove");
                                const formGudangRej = document.getElementById("formGudangReject");
                                if (formGudangApp) formGudangApp.setAttribute('action', `/produksi/${id}/approve-gudang`);
                                if (formGudangRej) formGudangRej.setAttribute('action', `/produksi/${id}/reject`);
                            }
                        } else if (data.status === 'Disetujui Gudang') {
                            if (manajerBox) {
                                manajerBox.classList.remove("d-none");
                                const formManajerVer = document.getElementById("formManajerVerify");
                                const formManajerRej = document.getElementById("formManajerReject");
                                if (formManajerVer) formManajerVer.setAttribute('action', `/produksi/${id}/verify-manajer`);
                                if (formManajerRej) formManajerRej.setAttribute('action', `/produksi/${id}/reject`);
                            }
                        } else if (data.status === 'Terverifikasi' || data.status === 'Disetujui') {
                            if (lockedBox) lockedBox.classList.remove("d-none");
                        }
                    })
                    .catch(err => {
                        console.error("Gagal memuat detail:", err);
                        document.getElementById("detail-bahan-list").innerHTML = '<tr><td colspan="2" class="text-center text-danger py-3">Gagal memuat data!</td></tr>';
                    });
                return;
            }

            // 2. EDIT PRODUKSI
            const btnEdit = e.target.closest(".btn-edit");
            if (btnEdit) {
                const id = btnEdit.getAttribute('data-id');
                const formEdit = document.getElementById('formEditProduksi');
                if (formEdit) formEdit.setAttribute('action', `/produksi/${id}`);
                
                if (tabelBahanEdit) tabelBahanEdit.innerHTML = '<tr><td colspan="3" class="text-center py-3">Memuat data...</td></tr>';
                
                fetch(`/produksi/${id}`)
                    .then(res => res.json())
                    .then(data => {
                        const hasilProduksiCurrent = parseFloat(data.hasil_produksi) || 1;

                        document.getElementById("edit_kode_produksi").value = data.kode_produksi || '';
                        document.getElementById("edit_tanggal_produksi").value = data.tanggal_produksi || '';
                        document.getElementById("edit_produk_jadi_id").value = data.produk_jadi_id || '';
                        document.getElementById("edit_hasil_produksi").value = hasilProduksiCurrent;
                        document.getElementById("edit_catatan").value = data.catatan || '';
                        
                        updateProduksiUnit('edit');

                        if (tabelBahanEdit) {
                            tabelBahanEdit.innerHTML = '';
                            if (data.details && data.details.length > 0) {
                                data.details.forEach(det => {
                                    const tr = document.createElement("tr");
                                    const currentQty = parseFloat(det.qty_dipakai) || 0;
                                    
                                    // Hitung nilai standar resep per 1 unit hasil produksi
                                    const qtyStandar = hasilProduksiCurrent > 0 ? (currentQty / hasilProduksiCurrent) : currentQty;

                                    // Pasang data-qty-standar agar event kalkulasi otomatis dapat bekerja secara real-time
                                    tr.innerHTML = `
                                        <td>
                                            <select name="bahan_id[]" class="form-select select-bahan bg-light" required style="pointer-events: none;" tabindex="-1">
                                                ${optionBahanBaku}
                                            </select>
                                        </td>
                                        <td><input type="text" class="form-control field-satuan bg-light" readonly value="${det.bahan ? det.bahan.satuan_bahan : '-'}" tabindex="-1"></td>
                                        <td><input type="number" step="any" name="qty_dipakai[]" class="form-control field-qty bg-light" data-qty-standar="${qtyStandar}" readonly tabindex="-1" required value="${currentQty}"></td>
                                    `;
                                    
                                    const select = tr.querySelector("select");
                                    select.value = det.bahan_id;
                                    tabelBahanEdit.appendChild(tr);
                                    
                                    updateQtyPlaceholderAndMax(select, currentQty);
                                });
                            } else {
                                tabelBahanEdit.innerHTML = '<tr><td colspan="3" class="text-center text-muted py-3">Tidak ada bahan baku.</td></tr>';
                            }
                        }
                    })
                    .catch(err => {
                        console.error("Gagal memuat data edit:", err);
                        if (tabelBahanEdit) tabelBahanEdit.innerHTML = '<tr><td colspan="3" class="text-center text-danger py-3">Gagal mengambil data dari server!</td></tr>';
                    });
                return;
            }
        });
    });
</script>
@endpush
@endsection