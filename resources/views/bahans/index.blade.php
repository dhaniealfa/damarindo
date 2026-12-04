@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
        <div>
            <h4 class="fw-bold text-dark mb-1">Kelola Master Bahan Baku</h4>
            <p class="text-muted small mb-0">Katalog master bahan baku kimia dan penetapan batas minimum persediaan.</p>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('bahans.cetak', request()->all()) }}" target="_blank" class="btn btn-outline-danger fw-bold px-3 shadow-sm d-flex align-items-center">
                <i class="bi bi-printer-fill me-2"></i> Cetak Data
            </a>
            @can('manage-bahan')
            <button type="button" class="btn btn-success fw-bold px-3 shadow-sm d-flex align-items-center" data-bs-toggle="modal" data-bs-target="#modalTambahBahan">
                <i class="bi bi-plus-circle-fill me-2"></i> Tambah Bahan Baru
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
    @include('layouts.datatable-header', ['collection' => $bahans])

    <div class="card border-0 shadow-sm rounded-3">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0" style="table-layout: fixed; width: 100%;">
                    <thead class="table-light text-muted small fw-bold">
                        <tr>
                            <th class="ps-4 py-3" style="width: 50px;">NO</th>
                            <th class="py-3" style="width: 140px;">KODE BAHAN</th>
                            <th class="py-3" style="width: 180px;">NAMA BAHAN</th>
                            <th class="py-3" style="width: 120px;">SATUAN</th>
                            <th class="py-3" style="width: 130px;">STOK MINIMAL</th>

                            {{-- FILTER STATUS BAHAN --}}
                            <th class="py-3" style="width: 140px;">
                                <div class="dropdown">
                                    <a class="th-filter-btn {{ request('status_bahan') !== null && request('status_bahan') !== '' ? 'active-filter' : '' }}" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                                        <span>STATUS</span>
                                        <i class="bi bi-chevron-down"></i>
                                        @if(request('status_bahan') !== null && request('status_bahan') !== '')
                                            <span class="th-filter-badge">✓</span>
                                        @endif
                                    </a>
                                    <ul class="dropdown-menu dropdown-menu-filter shadow-sm">
                                        <li><a class="dropdown-item {{ request('status_bahan') === null || request('status_bahan') === '' ? 'active' : '' }}" href="{{ request()->fullUrlWithQuery(['status_bahan' => null]) }}">Semua Status</a></li>
                                        <li><a class="dropdown-item {{ request('status_bahan') === '1' ? 'active' : '' }}" href="{{ request()->fullUrlWithQuery(['status_bahan' => '1']) }}">Aktif</a></li>
                                        <li><a class="dropdown-item {{ request('status_bahan') === '0' ? 'active' : '' }}" href="{{ request()->fullUrlWithQuery(['status_bahan' => '0']) }}">Tidak Aktif</a></li>
                                    </ul>
                                </div>
                            </th>

                            <th class="py-3 text-center" style="width: 120px;">AKSI</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($bahans as $index => $bahan)
                        <tr>
                            <td class="ps-4 text-muted small fw-bold">{{ $bahans->firstItem() + $index }}</td>
                            <td><span class="badge bg-light text-dark border">{{ $bahan->kode_bahan }}</span></td>
                            <td>
                                <div class="fw-bold text-dark text-truncate" title="{{ $bahan->nama_bahan }}">{{ $bahan->nama_bahan }}</div>
                            </td>
                            <td>{{ $bahan->satuan_bahan }}</td>
                            <td>{{ number_format($bahan->stokmin_bahan, 0, ',', '.') }}</td>
                            <td>
                                @if($bahan->status_bahan == 1)
                                    <span class="badge bg-success-subtle text-success border border-success-subtle px-2">Aktif</span>
                                @else
                                    <span class="badge bg-danger-subtle text-danger border border-danger-subtle px-2">Tidak Aktif</span>
                                @endif
                            </td>
                            <td class="text-center">
                                @can('manage-bahan')
                                <div class="d-flex justify-content-center gap-2">
                                    {{-- Tombol Edit --}}
                                    <button type="button" class="btn btn-sm btn-outline-warning btn-edit" 
                                        data-bs-toggle="modal" 
                                        data-bs-target="#modalEditBahan"
                                        data-id="{{ $bahan->id }}"
                                        data-kode="{{ $bahan->kode_bahan }}"
                                        data-nama="{{ $bahan->nama_bahan }}"
                                        data-satuan="{{ $bahan->satuan_bahan }}"
                                        data-stokmin="{{ $bahan->stokmin_bahan }}"
                                        data-status="{{ $bahan->status_bahan ? '1' : '0' }}">
                                        <i class="bi bi-pencil-square"></i>
                                    </button>
                                    
                                    {{-- Tombol Hapus (Otomatis ditangkap script global app.blade.php) --}}
                                    <button type="button" class="btn btn-sm btn-outline-danger btn-delete" data-id="{{ $bahan->id }}">
                                        <i class="bi bi-trash-fill"></i>
                                    </button>
                                    <form id="delete-form-{{ $bahan->id }}" action="{{ route('bahans.destroy', $bahan->id) }}" method="POST" class="d-none">
                                        @csrf
                                        @method('DELETE')
                                    </form>
                                </div>
                                @else
                                <span class="badge bg-light text-muted border px-2 py-1"><i class="bi bi-eye me-1"></i>Read-Only</span>
                                @endcan
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="7" class="text-center py-5 text-muted">
                                <i class="bi bi-box-seam d-block display-6 mb-2 text-secondary"></i>
                                Belum ada data bahan yang terdaftar di sistem.
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    {{-- LINK PAGINATION DI BAWAH KARTU TABEL --}}
    <div class="d-flex justify-content-end mt-3 px-1">
        @if ($bahans->hasPages())
            {{ $bahans->withQueryString()->links('pagination::bootstrap-5') }}
        @else
            <nav>
                <ul class="pagination pagination-sm mb-0">
                    <li class="page-item disabled" aria-disabled="true">
                        <span class="page-link">Sebelumnya</span>
                    </li>
                    <li class="page-item active" aria-current="page">
                        <span class="page-link">1</span>
                    </li>
                    <li class="page-item disabled" aria-disabled="true">
                        <span class="page-link">Selanjutnya</span>
                    </li>
                </ul>
            </nav>
        @endif
    </div>
</div>

{{-- MODAL TAMBAH BAHAN --}}
<div class="modal fade" id="modalTambahBahan" data-bs-backdrop="static" tabindex="-1" aria-labelledby="modalTambahBahanLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <div class="modal-header bg-success text-white">
                <h5 class="modal-title fw-bold" id="modalTambahBahanLabel"><i class="bi bi-plus-circle-fill me-2"></i>Tambah Bahan Baru</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('bahans.store') }}" method="POST">
                @csrf
                <div class="modal-body row g-3">
                    <div class="col-12">
                        <label class="form-label fw-bold small">Nama Bahan</label>
                        <input type="text" name="nama_bahan" class="form-control" required placeholder="Contoh: Polymer">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-bold small">Satuan</label>
                        <input type="text" name="satuan_bahan" class="form-control" required placeholder="Contoh: Kg, Pcs, Liter">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-bold small">Stok Minimal</label>
                        <input type="number" step="any" name="stokmin_bahan" class="form-control" required placeholder="0">
                    </div>
                    <div class="col-12">
                        <label class="form-label fw-bold small">Status Bahan</label>
                        <select name="status_bahan" class="form-select" required>
                            <option value="1">Aktif</option>
                            <option value="0">Tidak Aktif</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer bg-light">
                    <button type="button" class="btn btn-secondary fw-bold" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-success fw-bold px-4">Simpan Data</button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- MODAL EDIT BAHAN --}}
<div class="modal fade" id="modalEditBahan" data-bs-backdrop="static" tabindex="-1" aria-labelledby="modalEditBahanLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <div class="modal-header bg-warning text-dark">
                <h5 class="modal-title fw-bold" id="modalEditBahanLabel"><i class="bi bi-pencil-square me-2"></i>Ubah Data Bahan</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="formEditBahan" method="POST">
                @csrf
                @method('PUT')
                <div class="modal-body row g-3">
                    <div class="col-md-6">
                        <label class="form-label fw-bold small">Kode Bahan</label>
                        <input type="text" id="edit_kode_bahan" class="form-control bg-light" readonly disabled>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-bold small">Satuan</label>
                        <input type="text" name="satuan_bahan" id="edit_satuan_bahan" class="form-control" required>
                    </div>
                    <div class="col-12">
                        <label class="form-label fw-bold small">Nama Bahan</label>
                        <input type="text" name="nama_bahan" id="edit_nama_bahan" class="form-control" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-bold small">Stok Minimal</label>
                        <input type="number" step="any" name="stokmin_bahan" id="edit_stokmin_bahan" class="form-control" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-bold small">Status Bahan</label>
                        <select name="status_bahan" id="edit_status_bahan" class="form-select" required>
                            <option value="1">Aktif</option>
                            <option value="0">Tidak Aktif</option>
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
        // --- DATA BINDING UNTUK MODAL EDIT (LOKAL & SPESIFIK) ---
        const editButtons = document.querySelectorAll('.btn-edit');
        editButtons.forEach(button => {
            button.addEventListener('click', function() {
                const id = this.getAttribute('data-id');
                
                // Set URL form action secara dinamis
                document.getElementById('formEditBahan').setAttribute('action', `/bahans/${id}`);
                
                // Injeksi data attribute ke form input modal edit
                document.getElementById('edit_kode_bahan').value = this.getAttribute('data-kode') || '';
                document.getElementById('edit_nama_bahan').value = this.getAttribute('data-nama') || '';
                document.getElementById('edit_satuan_bahan').value = this.getAttribute('data-satuan') || '';
                document.getElementById('edit_stokmin_bahan').value = this.getAttribute('data-stokmin') || '';
                document.getElementById('edit_status_bahan').value = this.getAttribute('data-status') || '1';
            });
        });
    });
</script>
@endpush
@endsection