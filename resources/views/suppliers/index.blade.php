@extends('layouts.app')

@section('content')
<div class="container-fluid">
    {{-- --- HEADER HALAMAN --- --}}
    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
        <div>
            <h4 class="fw-bold text-dark mb-1">Kelola Data Supplier</h4>
            <p class="text-muted small mb-0">Manajemen vendor rekanan, kontak resmi, dan katalog harga bahan baku.</p>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('suppliers.cetak', request()->all()) }}" target="_blank" class="btn btn-outline-danger fw-bold px-3 shadow-sm d-flex align-items-center">
                <i class="bi bi-printer-fill me-2"></i> Cetak Data
            </a>
            @can('manage-supplier')
            <button type="button" class="btn btn-success fw-bold px-3 shadow-sm d-flex align-items-center" data-bs-toggle="modal" data-bs-target="#modalTambahSupplier">
                <i class="bi bi-plus-circle-fill me-2"></i> Tambah Supplier Baru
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

    {{--  INJECT SEARCH & ENTRIES HEADER DI SINI --}}
    @include('layouts.datatable-header', ['collection' => $suppliers])

    {{-- --- TABEL DATA SUPPLIER --- --}}
    <div class="card border-0 shadow-sm rounded-3">
        <div class="card-body p-0">
            <div class="table-responsive w-full">
                <table class="table table-hover align-middle mb-0 w-100">
                    <thead class="table-light text-muted small fw-bold">
                        <tr>
                            <th class="ps-4 py-3" style="width: 60px;">NO</th>
                            <th class="py-3" style="width: 140px;">KODE SUPPLIER</th>
                            <th class="py-3" style="width: 180px;">NAMA SUPPLIER</th>
                            <th class="py-3" style="width: 130px;">NO HP</th>
                            <th class="py-3" style="width: 180px;">EMAIL SUPPLIER</th>
                            <th class="py-3" style="width: 220px;">ALAMAT</th>
                            <th class="py-3" style="width: 220px;">BAHAN TERKAIT</th>
                            <th class="py-3" style="width: 180px;">KETERANGAN</th>
                            <th class="py-3 text-center" style="width: 120px;">AKSI</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($suppliers as $index => $sup)
                        <tr>
                             {{--  DISESUAIKAN: NOMOR URUT AGAR BERLANJUT SAAT PINDAH PAGE --}}
                             <td class="ps-4 text-muted small fw-bold">{{ $suppliers->firstItem() + $index }}</td>
                            <td><span class="badge bg-light text-dark border">{{ $sup->kode_supplier }}</span></td>
                            <td>
                                <div class="fw-bold text-dark text-truncate" title="{{ $sup->nama_supplier }}">{{ $sup->nama_supplier }}</div>
                            </td>
                            <td>{{ $sup->no_hp }}</td>
                            <td><span class="text-primary">{{ $sup->email_supplier ?? '-' }}</span></td>
                            <td class="text-wrap" style="word-break: break-word;">{{ $sup->alamat }}</td>
                            <td>
                                <div class="d-flex flex-column align-items-start gap-1">
                                    @foreach($sup->detailBahan as $detail)
                                        <span class="badge bg-secondary border-0 p-1 px-2 fw-normal small text-start d-inline-block" style="font-size: 0.75rem;">
                                        {{ $detail->bahan->nama_bahan ?? 'Bahan Terhapus' }} 
                                        <span class="opacity-75">(Rp{{ number_format($detail->harga_supplier, 0, ',', '.') }})</span>
                                        </span>
                                     @endforeach
                                </div>
                             </td>
                            <td class="text-wrap" style="word-break: break-word;">{{ $sup->keterangan }}</td>
                            <td>
                                @can('manage-supplier')
                                <div class="d-flex justify-content-center gap-2">
                                    {{-- Tombol Edit --}}
                                    <button type="button" class="btn btn-sm btn-outline-warning btn-edit" 
                                    data-bs-toggle="modal" 
                                    data-bs-target="#modalEditSupplier"
                                    data-id="{{ $sup->id_supplier }}"
                                    data-kode="{{ $sup->kode_supplier }}"
                                    data-nama="{{ $sup->nama_supplier }}"
                                    data-no_hp="{{ $sup->no_hp }}"
                                    data-email="{{ $sup->email_supplier }}"
                                    data-alamat="{{ $sup->alamat }}"
                                    data-keterangan="{{ $sup->keterangan }}"
                                    data-bahans="{{ json_encode($sup->detailBahan) }}"> 
                                    <i class="bi bi-pencil-square"></i>
                                    </button>
                                                                                
                                    {{-- Tombol Hapus --}}
                                    <button type="button" class="btn btn-sm btn-outline-danger btn-delete" data-id="{{ $sup->id_supplier }}">
                                        <i class="bi bi-trash-fill"></i>
                                    </button>
                                    <form id="delete-form-{{ $sup->id_supplier }}" action="{{ route('suppliers.destroy', $sup->id_supplier) }}" method="POST" class="d-none">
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
                            <td colspan="9" class="text-center py-5 text-muted">
                                <i class="bi bi-person-x d-block display-6 mb-2 text-secondary"></i>
                                Belum ada data supplier yang terdaftar di sistem.
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                 </table>
            </div>
        </div>
    </div>

    {{-- LINK PAGINATION DI BAWAH KARTU TABEL (SELALU MUNCUL DI KANAN) --}}
    <div class="d-flex justify-content-end mt-3 px-1">
        @if ($suppliers->hasPages())
            {{-- Muncul otomatis via Laravel jika data lebih dari batas page --}}
            {{ $suppliers->withQueryString()->links('pagination::bootstrap-5') }}
        @else
            {{-- Dipaksa muncul manual jika data masih sedikit --}}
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

{{-- --- MODAL TAMBAH SUPPLIER --- --}}
<div class="modal fade" id="modalTambahSupplier" data-bs-backdrop="static" tabindex="-1" aria-labelledby="modalTambahSupplierLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <div class="modal-header bg-success text-white">
                <h5 class="modal-title fw-bold" id="modalTambahSupplierLabel"><i class="bi bi-plus-circle-fill me-2"></i>Tambah Supplier Baru</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('suppliers.store') }}" method="POST">
                @csrf
                <div class="modal-body row g-3">
                    <div class="col-12">
                        <label class="form-label fw-bold small">Nama Supplier</label>
                        <input type="text" name="nama_supplier" class="form-control" required placeholder="Nama Perusahaan / Perorangan">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-bold small">No HP</label>
                        <input type="text" name="no_hp" class="form-control" required placeholder="08xxxxxxxxxx">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-bold small">Email Supplier</label>
                        <input type="email" name="email_supplier" class="form-control" placeholder="contoh@supplier.com">
                    </div>
                    <div class="col-12">
                        <label class="form-label fw-bold small">Alamat</label>
                        <input type="text" name="alamat" class="form-control" required placeholder="Alamat Lengkap Kantor">
                    </div>
                    <div class="col-12">
                        <label class="form-label fw-bold small">Keterangan</label>
                        <textarea name="keterangan" class="form-control" rows="2" placeholder="Catatan opsional mengenai supplier..."></textarea>
                    </div>

                    <div class="col-12">
                        <hr class="text-muted my-3">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <h6 class="fw-bold m-0"><i class="bi bi-tags-fill me-2"></i>DAFTAR BAHAN SUPPLIER</h6>
                            <button type="button" class="btn btn-sm btn-primary fw-bold" id="btn-tambah-baris">
                                <i class="bi bi-plus-circle me-1"></i> Tambah Bahan
                            </button>
                        </div>

                        <div class="table-responsive">
                            <table class="table table-bordered align-middle mb-0" id="tabel-bahan-dinamis">
                                <thead class="table-light text-muted small fw-bold">
                                    <tr>
                                        <th width="50%">NAMA BAHAN</th>
                                        <th width="40%">HARGA SUPPLIER</th>
                                        <th width="10%" class="text-center">AKSI</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td>
                                            <select name="bahan_id[]" class="form-select select-bahan-dinamis" required>
                                                <option value="" disabled selected>-- Pilih Bahan --</option>
                                                @foreach($listBahan as $b)
                                                    <option value="{{ $b->id }}">{{ $b->nama_bahan }}</option>
                                                @endforeach
                                            </select>
                                        </td>
                                        <td>
                                            <input type="number" name="harga_supplier[]" class="form-control" placeholder="0" required>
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
                    <button type="submit" class="btn btn-success fw-bold px-4">Simpan Data</button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- --- MODAL EDIT SUPPLIER --- --}}
<div class="modal fade" id="modalEditSupplier" data-bs-backdrop="static" tabindex="-1" aria-labelledby="modalEditSupplierLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg"> 
        <div class="modal-content border-0 shadow">
            <div class="modal-header bg-warning text-dark">
                <h5 class="modal-title fw-bold" id="modalEditSupplierLabel"><i class="bi bi-pencil-square me-2"></i>Ubah Data Supplier</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="formEditSupplier" method="POST">
                @csrf
                @method('PUT')
                <div class="modal-body row g-3">
                    <div class="col-md-6">
                        <label class="form-label fw-bold small">Kode Supplier</label>
                        <input type="text" id="edit_kode_supplier" class="form-control bg-light" readonly disabled>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-bold small">Nama Supplier</label>
                        <input type="text" name="nama_supplier" id="edit_nama_supplier" class="form-control" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-bold small">No HP</label>
                        <input type="text" name="no_hp" id="edit_no_hp" class="form-control" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-bold small">Email Supplier</label>
                        <input type="email" name="email_supplier" id="edit_email_supplier" class="form-control">
                    </div>
                    <div class="col-12">
                        <label class="form-label fw-bold small">Alamat</label>
                        <input type="text" name="alamat" id="edit_alamat" class="form-control" required>
                    </div>
                    <div class="col-12">
                        <label class="form-label fw-bold small">Keterangan</label>
                        <textarea name="keterangan" id="edit_keterangan" class="form-control" rows="2"></textarea>
                    </div>
                    
                    <div class="col-12">
                        <hr class="text-muted my-3">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <h6 class="fw-bold m-0"><i class="bi bi-tags-fill me-2"></i>DAFTAR BAHAN SUPPLIER</h6>
                            <button type="button" class="btn btn-sm btn-primary fw-bold" id="btn-tambah-baris-edit">
                                <i class="bi bi-plus-circle me-1"></i> Tambah Bahan
                            </button>
                        </div>
                        <div class="table-responsive">
                            <table class="table table-bordered align-middle mb-0" id="tabel-bahan-edit-dinamis">
                                <thead class="table-light text-muted small fw-bold">
                                    <tr>
                                        <th width="50%">NAMA BAHAN</th>
                                        <th width="40%">HARGA SUPPLIER</th>
                                        <th width="10%" class="text-center">AKSI</th>
                                    </tr>
                                </thead>
                                <tbody>
                                </tbody>
                            </table>
                        </div>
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
        // Ambil template select options secara konstan dari modal tambah yang sudah ter-render blade
        const masterSelect = document.querySelector('#tabel-bahan-dinamis .select-bahan-dinamis');
        const masterOptionsHTML = masterSelect ? masterSelect.innerHTML : '';

        // --- 1. DATA BINDING & AUTO-LOAD UNTUK MODAL EDIT ---
        const editButtons = document.querySelectorAll('.btn-edit');
        editButtons.forEach(button => {
            button.addEventListener('click', function() {
                const id = this.getAttribute('data-id');
                
                // Set URL form action secara dinamis
                document.getElementById('formEditSupplier').setAttribute('action', `/suppliers/${id}`);
                
                // Injeksi data attribute teks ke input modal edit
                document.getElementById('edit_kode_supplier').value = this.getAttribute('data-kode') || '';
                document.getElementById('edit_nama_supplier').value = this.getAttribute('data-nama') || '';
                document.getElementById('edit_no_hp').value = this.getAttribute('data-no_hp') || '';
                document.getElementById('edit_email_supplier').value = this.getAttribute('data-email') || '';
                document.getElementById('edit_alamat').value = this.getAttribute('data-alamat') || '';
                document.getElementById('edit_keterangan').value = this.getAttribute('data-keterangan') || '';

                // --- PROSES AUTO-LOAD DATA BAHAN SUPPLIER ---
                const tbodyEdit = document.querySelector('#tabel-bahan-edit-dinamis tbody');
                tbodyEdit.innerHTML = ''; // Reset/bersihkan baris lama di modal edit

                // Parsing JSON bahan yang dikirim dari tombol
                const dataBahans = JSON.parse(this.getAttribute('data-bahans') || '[]');
                
                if (dataBahans.length > 0) {
                    // Jika ada data di database, looping dan load semuanya ke tabel edit
                    dataBahans.forEach((item, index) => {
                        const isFirstRow = (index === 0); 
                        const hargaBulat = item.harga_supplier ? parseInt(item.harga_supplier) : '';
                        
                        tambahBarisBahan(tbodyEdit, item.bahan_id, hargaBulat, isFirstRow);
                    });
                } else {
                    // Jika data bahan kosong di db, kasih 1 baris kosong default yang tidak bisa dihapus
                    tambahBarisBahan(tbodyEdit, '', '', true);
                }
            });
        });

        // --- 2. FUNGSI GABUNGAN MANAJEMEN BARIS BAHAN ---
        function tambahBarisBahan(tbodyElement, bahanId = '', harga = '', isDisabledDelete = false) {
            if (!masterOptionsHTML) {
                alert('Gagal memuat template daftar bahan, mohon hubungi admin!');
                return;
            }

            const newRow = tbodyElement.insertRow();
            newRow.innerHTML = `
                <td>
                    <select name="bahan_id[]" class="form-select select-bahan-dinamis" required>
                        ${masterOptionsHTML}
                    </select>
                </td>
                <td>
                    <input type="number" name="harga_supplier[]" class="form-control" value="${harga}" placeholder="0" required>
                </td>
                <td class="text-center">
                    <button type="button" class="btn btn-sm ${isDisabledDelete ? 'btn-outline-secondary' : 'btn-danger btn-hapus-baris'}" ${isDisabledDelete ? 'disabled' : ''}>
                        <i class="bi bi-trash"></i>
                    </button>
                </td>
            `;

            // Auto-select option nilai value terpilih
            const selectEl = newRow.querySelector('select');
            if (bahanId) {
                selectEl.value = bahanId;
            } else {
                selectEl.value = "";
            }
        }

        // Trigger tambah baris manual di Modal TAMBAH
        const btnTambah = document.getElementById('btn-tambah-baris');
        if(btnTambah) {
            btnTambah.addEventListener('click', function() {
                const tbodyTambah = document.querySelector('#tabel-bahan-dinamis tbody');
                tambahBarisBahan(tbodyTambah, '', '', false);
            });
        }

        // Trigger tambah baris manual di Modal EDIT
        const btnTambahEdit = document.getElementById('btn-tambah-baris-edit');
        if(btnTambahEdit) {
            btnTambahEdit.addEventListener('click', function() {
                const tbodyEdit = document.querySelector('#tabel-bahan-edit-dinamis tbody');
                tambahBarisBahan(tbodyEdit, '', '', false);
            });
        }

        // Event Listener Hapus Baris Global (Untuk kedua modal sekaligus)
        document.body.addEventListener('click', function(e) {
            const btnHapus = e.target.closest('.btn-hapus-baris');
            if (btnHapus) {
                const row = btnHapus.closest('tr');
                if (row) row.remove();
            }
        });

        // --- 3. VALIDASI ANTI DUPLIKAT REAL-TIME ---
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
                        text: 'Bahan ini sudah terdaftar di baris sebelumnya. Pilih bahan yang berbeda.',
                        icon: 'error',
                        confirmButtonColor: '#f0ad4e'
                    });
                    currentSelect.value = "";
                }
            }
        });
    });
</script>
@endpush
@endsection