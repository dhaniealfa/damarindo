@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="mb-4">
        <h4 class="fw-bold text-dark mb-3">Kelola Pengeluaran Barang Jadi</h4>
        <button type="button" class="btn btn-success fw-bold px-3 shadow-sm" data-bs-toggle="modal" data-bs-target="#modalTambahPengeluaran">
            <i class="bi bi-plus-circle-fill me-2"></i> Input Pengeluaran Baru
        </button>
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

    {{-- INJECT SEARCH & ENTRIES HEADER --}}
    @include('layouts.datatable-header', ['collection' => $pengeluaran])

    <div class="card border-0 shadow-sm rounded-3">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0" style="table-layout: fixed; width: 100%;">
                    <thead class="table-light text-muted small fw-bold">
                        <tr>
                            <th class="ps-4 py-3" style="width: 50px;">NO</th>
                            <th class="py-3" style="width: 110px;">TGL KELUAR</th>
                            <th class="py-3" style="width: 140px;">NO. FAKTUR</th>
                            <th class="py-3" style="width: 150px;">CLIENT / KONSUMEN</th>
                            <th class="py-3" style="width: 160px;">PRODUK JADI</th>
                            <th class="py-3" style="width: 90px;">QTY</th>
                            <th class="py-3" style="width: 90px;">SATUAN</th>
                            <th class="py-3" style="width: 130px;">STATUS</th>
                            <th class="py-3 text-center" style="width: 100px;">AKSI</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($pengeluaran as $index => $row)
                        <tr>
                            <td class="ps-4 text-muted small fw-bold">{{ $pengeluaran->firstItem() + $index }}</td>
                            <td>{{ \Carbon\Carbon::parse($row->tanggal_keluar)->format('d/m/Y') }}</td>
                            <td><span class="badge bg-light text-dark border">{{ $row->no_faktur_penjualan }}</span></td>
                            <td>
                                <div class="fw-bold text-dark text-truncate" title="{{ $row->nama_client }}">{{ $row->nama_client }}</div>
                            </td>
                            <td>
                                <div class="fw-bold text-dark text-truncate" title="{{ $row->produkJadi->nama_produk ?? '-' }}">
                                    {{ $row->produkJadi->nama_produk ?? '-' }}
                                </div>
                            </td>
                            <td>{{ number_format($row->qty_keluar, 0, ',', '.') }}</td>
                            <td>{{ $row->satuan }}</td>
                            <td>
                                @if($row->status_transaksi == 'Selesai / Terkirim')
                                    <span class="badge bg-success-subtle text-success border border-success-subtle px-2">Selesai</span>
                                @elseif($row->status_transaksi == 'Dibatalkan')
                                    <span class="badge bg-danger-subtle text-danger border border-danger-subtle px-2">Dibatalkan</span>
                                @else
                                    <span class="badge bg-warning-subtle text-warning border border-warning-subtle px-2">Proses</span>
                                @endif
                            </td>
                            <td>
                                <div class="d-flex justify-content-center gap-2">
                                    {{-- Tombol Edit Modal --}}
                                    <button type="button" class="btn btn-sm btn-outline-warning btn-edit" 
                                        data-bs-toggle="modal" 
                                        data-bs-target="#modalEditPengeluaran"
                                        data-id="{{ $row->id }}"
                                        data-faktur="{{ $row->no_faktur_penjualan }}"
                                        data-tanggal="{{ $row->tanggal_keluar }}"
                                        data-client="{{ $row->nama_client }}"
                                        data-produk="{{ $row->produk_jadi_id }}"
                                        data-qty="{{ $row->qty_keluar }}"
                                        data-status="{{ $row->status_transaksi }}">
                                        <i class="bi bi-pencil-square"></i>
                                    </button>

                                    {{-- Tombol Hapus --}}
                                    <button type="button" class="btn btn-sm btn-outline-danger btn-delete" data-id="{{ $row->id }}">
                                        <i class="bi bi-trash-fill"></i>
                                    </button>
                                    <form id="delete-form-{{ $row->id }}" action="{{ route('pengeluaran-barang-jadi.destroy', $row->id) }}" method="POST" class="d-none">
                                        @csrf
                                        @method('DELETE')
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="9" class="text-center py-5 text-muted">
                                <i class="bi bi-box-seam d-block display-6 mb-2 text-secondary"></i>
                                Belum ada data produk jadi yang terdaftar di sistem.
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

{{-- MODAL TAMBAH PENGELUARAN --}}
<div class="modal fade" id="modalTambahPengeluaran" data-bs-backdrop="static" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content border-0 shadow">
            <div class="modal-header bg-success text-white">
                <h5 class="modal-title fw-bold"><i class="bi bi-plus-circle-fill me-2"></i>Input Pengeluaran Barang Jadi</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('pengeluaran-barang-jadi.store') }}" method="POST">
                @csrf
                <div class="modal-body row g-3">
                    <div class="col-md-6">
                        <label class="form-label fw-bold small">Tanggal Keluar</label>
                        <input type="date" name="tanggal_keluar" class="form-control" value="{{ date('Y-m-d') }}" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-bold small">Nama Client / Konsumen</label>
                        <input type="text" name="nama_client" class="form-control" required placeholder="Nama PT / Toko / Client">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-bold small">Pilih Barang Jadi</label>
                        <select name="produk_jadi_id" class="form-select" required>
                            <option value="">-- Pilih Barang --</option>
                            @foreach($produkMaster as $p)
                                <option value="{{ $p->id }}">{{ $p->nama_produk }} (Stok: {{ $p->stok }} {{ $p->satuan }})</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-bold small">Jumlah (Qty) Keluar</label>
                        <input type="number" name="qty_keluar" class="form-control" min="1" required placeholder="0">
                    </div>
                    <div class="col-12">
                        <label class="form-label fw-bold small">Status Transaksi</label>
                        <select name="status_transaksi" class="form-select" required>
                            <option value="Selesai / Terkirim">Selesai / Terkirim</option>
                            <option value="Proses Pengiriman">Proses Pengiriman</option>
                            <option value="Menunggu Pengecekan">Menunggu Pengecekan</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer bg-light">
                    <button type="button" class="btn btn-secondary fw-bold" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-success fw-bold px-4">Simpan & Potong Stok</button>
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
                <h5 class="modal-title fw-bold"><i class="bi bi-pencil-square me-2"></i>Ubah Data Pengeluaran</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="formEditPengeluaran" method="POST">
                @csrf
                @method('PUT')
                <div class="modal-body row g-3">
                    <div class="col-md-6">
                        <label class="form-label fw-bold small">No. Faktur Penjualan</label>
                        <input type="text" id="edit_faktur" class="form-control bg-light" readonly disabled>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-bold small">Tanggal Keluar</label>
                        <input type="date" name="tanggal_keluar" id="edit_tanggal" class="form-control" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-bold small">Nama Client / Konsumen</label>
                        <input type="text" name="nama_client" id="edit_client" class="form-control" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-bold small">Pilih Barang Jadi</label>
                        <select name="produk_jadi_id" id="edit_produk_id" class="form-select" required>
                            @foreach($produkMaster as $p)
                                <option value="{{ $p->id }}">{{ $p->nama_produk }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-bold small">Jumlah (Qty) Keluar</label>
                        <input type="number" name="qty_keluar" id="edit_qty" class="form-control" min="1" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-bold small">Status Transaksi</label>
                        <select name="status_transaksi" id="edit_status" class="form-select" required>
                            <option value="Selesai / Terkirim">Selesai / Terkirim</option>
                            <option value="Proses Pengiriman">Proses Pengiriman</option>
                            <option value="Menunggu Pengecekan">Menunggu Pengecekan</option>
                            <option value="Dibatalkan">Dibatalkan</option>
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
        const editButtons = document.querySelectorAll('.btn-edit');
        editButtons.forEach(button => {
            button.addEventListener('click', function() {
                const id = this.getAttribute('data-id');
                document.getElementById('formEditPengeluaran').setAttribute('action', `/pengeluaran-barang-jadi/${id}`);
                
                document.getElementById('edit_faktur').value = this.getAttribute('data-faktur') || '';
                document.getElementById('edit_tanggal').value = this.getAttribute('data-tanggal') || '';
                document.getElementById('edit_client').value = this.getAttribute('data-client') || '';
                document.getElementById('edit_produk_id').value = this.getAttribute('data-produk') || '';
                document.getElementById('edit_qty').value = this.getAttribute('data-qty') || '0';
                document.getElementById('edit_status').value = this.getAttribute('data-status') || '';
            });
        });
    });
</script>
@endpush
@endsection