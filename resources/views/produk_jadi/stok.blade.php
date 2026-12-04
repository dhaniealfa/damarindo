@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
        <div>
            <h4 class="fw-bold text-dark mb-1">Data Stok Real-Time Barang Jadi</h4>
            <p class="text-muted small mb-0">Monitoring sirkulasi produksi masuk, penjualan keluar, dan ketersediaan stok fisik barang jadi.</p>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('produk-jadi.cetak', request()->all()) }}" target="_blank" class="btn btn-outline-danger fw-bold px-3 shadow-sm d-flex align-items-center">
                <i class="bi bi-printer-fill me-2"></i> Cetak Data
            </a>
            @can('manage-master-produk')
            <button type="button" class="btn btn-success fw-bold px-3 shadow-sm d-flex align-items-center" data-bs-toggle="modal" data-bs-target="#modalTambahProduk">
                <i class="bi bi-plus-circle-fill me-2"></i> Tambah Master Produk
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

    {{-- INJECT SEARCH & ENTRIES HEADER --}}
    @include('layouts.datatable-header', ['collection' => $produk])

    <div class="card border-0 shadow-sm rounded-3">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0" style="table-layout: fixed; width: 100%;">
                    <thead class="table-light text-muted small fw-bold">
                        <tr>
                            <th class="ps-4 py-3" style="width: 50px;">NO</th>
                            <th class="py-3" style="width: 200px;">NAMA PRODUK JADI</th>
                            <th class="py-3" style="width: 140px;">HARGA SATUAN</th>
                            <th class="py-3" style="width: 140px;">KONVERSI (KG)</th>
                            <th class="py-3" style="width: 180px;">STOK MASUK (PRODUKSI)</th>
                            <th class="py-3" style="width: 180px;">STOK KELUAR (PENGELUARAN)</th>
                            <th class="py-3" style="width: 180px;">STOK AKHIR / SISA STOK</th>
                            <th class="py-3" style="width: 100px;">KOMPOSISI</th>
                            <th class="py-3 text-center" style="width: 140px;">AKSI</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($produk as $index => $item)
                        <tr>
                            <td class="ps-4 text-muted small fw-bold">{{ $produk->firstItem() + $index }}</td>
                            <td>
                                <div class="fw-bold text-dark text-truncate" title="{{ $item->nama_produk }}">{{ $item->nama_produk }}</div>
                            </td>
                            <td>
                                <span class="fw-bold text-dark">
                                    Rp {{ number_format($item->harga_satuan ?? 0, 0, ',', '.') }}
                                </span>
                                <div class="small text-muted">/ {{ $item->satuan }}</div>
                            </td>
                            <td>
                                <span class="badge bg-secondary-subtle text-dark border px-2">
                                    1 {{ $item->satuan }} = {{ $item->formatted_konversi_kg ?? 1 }} Kg
                                </span>
                            </td>
                            <td>
                                <span class="badge bg-primary-subtle text-primary border border-primary-subtle px-2 fs-6">
                                    {{ $item->formatted_stok_masuk ?? ('0 ' . $item->satuan . ' (0 Kg)') }}
                                </span>
                            </td>
                            <td>
                                <span class="badge bg-warning-subtle text-warning border border-warning-subtle px-2 fs-6">
                                    {{ $item->formatted_stok_keluar ?? '0 ' . $item->satuan . ' (0 Kg)' }}
                                </span>
                            </td>
                            <td>
                                <span class="badge bg-success-subtle text-success border border-success-subtle px-2 fs-6">
                                    {{ $item->formatted_stok_akhir }}
                                </span>
                            </td>
                            <td>
                                <span class="badge bg-info-subtle text-info border border-info-subtle px-2 fs-6">
                                    {{ $item->resep_count ?? 0 }} Item
                                </span>
                            </td>
                            <td>
                                <div class="d-flex justify-content-center gap-1">
                                    {{-- Tombol Komposisi --}}
                                    <button type="button" class="btn btn-sm btn-outline-info btn-resep" 
                                        data-bs-toggle="modal" 
                                        data-bs-target="#modalResep"
                                        data-id="{{ $item->id }}"
                                        data-nama="{{ $item->nama_produk }}"
                                        title="Kelola Komposisi/BOM">
                                        <i class="bi bi-list-task"></i>
                                    </button>

                                    @can('manage-master-produk')
                                    {{-- Tombol Edit (data-harga diganti menjadi data-harga_satuan) --}}
                                    <button type="button" class="btn btn-sm btn-outline-warning btn-edit" 
                                        data-bs-toggle="modal" 
                                        data-bs-target="#modalEditProduk"
                                        data-id="{{ $item->id }}"
                                        data-nama="{{ $item->nama_produk }}"
                                        data-satuan="{{ $item->satuan }}"
                                        data-konversi="{{ $item->konversi_kg ?? 1 }}"
                                        data-harga_satuan="{{ $item->harga_satuan ?? 0 }}"
                                        title="Ubah Master Produk">
                                        <i class="bi bi-pencil-square"></i>
                                    </button>
                                    
                                    {{-- Tombol Hapus --}}
                                    <button type="button" class="btn btn-sm btn-outline-danger btn-delete" data-id="{{ $item->id }}" title="Hapus Master Produk">
                                        <i class="bi bi-trash-fill"></i>
                                    </button>
                                    <form id="delete-form-{{ $item->id }}" action="{{ route('produk-jadi.destroy', $item->id) }}" method="POST" class="d-none">
                                        @csrf
                                        @method('DELETE')
                                    </form>
                                    @endcan
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="9" class="text-center py-5 text-muted">
                                <i class="bi bi-boxes d-block display-6 mb-2 text-secondary"></i>
                                Belum ada data stok barang jadi terdaftar di sistem.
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
        @if ($produk->hasPages())
            {{ $produk->withQueryString()->links('pagination::bootstrap-5') }}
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

{{-- MODAL TAMBAH MASTER PRODUK --}}
<div class="modal fade" id="modalTambahProduk" data-bs-backdrop="static" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <div class="modal-header bg-success text-white">
                <h5 class="modal-title fw-bold"><i class="bi bi-plus-circle-fill me-2"></i>Tambah Master Produk Jadi</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('produk-jadi.store') }}" method="POST">
                @csrf
                <div class="modal-body row g-3">
                    <div class="col-12">
                        <label class="form-label fw-bold small">Nama Produk Jadi</label>
                        <input type="text" name="nama_produk" class="form-control" required placeholder="Contoh: Alkyd Resin Short Oil 70%">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-bold small">Tipe Satuan</label>
                        <select name="satuan" id="tambah_satuan" class="form-select" required>
                            <option value="Drum" selected>Drum (1 Drum = 200 Kg)</option>
                            <option value="Pail">Pail (1 Pail = 20 Kg)</option>
                            <option value="Liter">Liter (1 Liter = 1 Kg)</option>
                            <option value="Kg">Kg (1 Kg = 1 Kg)</option>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-bold small">Konversi (Kg)</label>
                        <input type="number" step="any" name="konversi_kg" id="tambah_konversi_kg" class="form-control" value="200" min="0.01" required placeholder="200">
                    </div>
                    <div class="col-12">
                        <label class="form-label fw-bold small">Harga Satuan (Rp)</label>
                        <div class="input-group">
                            <span class="input-group-text fw-bold">Rp</span>
                            {{-- Diganti dari name="harga_jual" & id="tambah_harga_jual" --}}
                            <input type="number" step="any" name="harga_satuan" id="tambah_harga_satuan" class="form-control" min="0" placeholder="0" required>
                        </div>
                    </div>
                    <div class="col-12 mt-2">
                        <div class="alert alert-info py-2 px-3 mb-0 small" id="tambah_preview_konversi">
                            <i class="bi bi-info-circle me-1"></i> Standar Konversi: <strong>1 Drum = 200 Kg</strong>. (Stok awal barang jadi = 0 Kg, bertambah otomatis via modul Produksi).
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

{{-- MODAL EDIT PRODUK --}}
<div class="modal fade" id="modalEditProduk" data-bs-backdrop="static" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <div class="modal-header bg-warning text-dark">
                <h5 class="modal-title fw-bold"><i class="bi bi-pencil-square me-2"></i>Ubah Master Produk</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="formEditProduk" method="POST">
                @csrf
                @method('PUT')
                <div class="modal-body row g-3">
                    <div class="col-12">
                        <label class="form-label fw-bold small">Nama Produk Jadi</label>
                        <input type="text" name="nama_produk" id="edit_nama_produk" class="form-control" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-bold small">Tipe Satuan</label>
                        <select name="satuan" id="edit_satuan" class="form-select" required>
                            <option value="Drum">Drum (1 Drum = 200 Kg)</option>
                            <option value="Pail">Pail (1 Pail = 20 Kg)</option>
                            <option value="Liter">Liter (1 Liter = 1 Kg)</option>
                            <option value="Kg">Kg (1 Kg = 1 Kg)</option>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-bold small">Konversi (Kg)</label>
                        <input type="number" step="any" name="konversi_kg" id="edit_konversi_kg" class="form-control" min="0.01" required>
                    </div>
                    <div class="col-12">
                        <label class="form-label fw-bold small">Harga Satuan (Rp)</label>
                        <div class="input-group">
                            <span class="input-group-text fw-bold">Rp</span>
                            {{-- Diganti dari name="harga_jual" & id="edit_harga_jual" --}}
                            <input type="number" step="any" name="harga_satuan" id="edit_harga_satuan" class="form-control" min="0" required>
                        </div>
                    </div>
                    <div class="col-12 mt-2">
                        <div class="alert alert-warning py-2 px-3 mb-0 small" id="edit_preview_konversi">
                            <i class="bi bi-info-circle me-1"></i> Standar Konversi: <strong>1 Drum = 200 Kg</strong>.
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

{{-- MODAL KOMPOSISI --}}
<div class="modal fade" id="modalResep" data-bs-backdrop="static" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content border-0 shadow-lg">
            <div class="modal-header bg-info text-white">
                <h5 class="modal-title fw-bold"><i class="bi bi-list-task me-2"></i><span id="resep_modal_title">Komposisi Produk</span></h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close" id="btn-close-resep"></button>
            </div>
            <div class="modal-body">
                @can('manage-resep-produk')
                {{-- Form Tambah Bahan --}}
                <div class="card bg-light border-0 mb-4 rounded-3">
                    <div class="card-body">
                        <h6 class="fw-bold text-dark mb-3"><i class="bi bi-plus-circle-fill text-success me-2"></i>Tambah Komposisi Bahan Baku</h6>
                        <form id="formTambahResep">
                            <div class="row g-2 align-items-end">
                                <div class="col-md-6">
                                    <label class="form-label fw-bold small text-muted">Bahan Baku</label>
                                    <select id="resep_bahan_id" class="form-select" required>
                                        <option value="" disabled selected>-- Pilih Bahan Baku --</option>
                                    </select>
                                </div>
                                <div class="col-md-3">
                                    <label class="form-label fw-bold small text-muted">Qty Standar</label>
                                    <div class="input-group">
                                        <input type="number" step="any" id="resep_qty_standar" class="form-control" placeholder="0.00" min="0.01" required>
                                        <span class="input-group-text small" id="resep_satuan_label">-</span>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <button type="submit" class="btn btn-success fw-bold w-100 shadow-sm">
                                        <i class="bi bi-plus-lg me-1"></i> Tambah
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
                @endcan

                {{-- Tabel Komposisi --}}
                <h6 class="fw-bold text-dark mb-2"><i class="bi bi-grid-3x3-gap-fill text-primary me-2"></i>Komposisi Bahan Saat Ini</h6>
                <div class="table-responsive">
                    <table class="table table-hover align-middle border mb-0">
                        <thead class="table-light small fw-bold">
                            <tr>
                                <th style="width: 45%;">Bahan Baku</th>
                                <th style="width: 25%;" class="text-center">Qty Standar</th>
                                <th style="width: 15%;" class="text-center">Satuan</th>
                                <th style="width: 15%;" class="text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody id="tabel-komposisi-body">
                            <tr>
                                <td colspan="4" class="text-center text-muted">Memuat data komposisi...</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="modal-footer bg-light">
                <button type="button" class="btn btn-secondary fw-bold px-4" data-bs-dismiss="modal" id="btn-close-resep-footer">Tutup</button>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    document.addEventListener("DOMContentLoaded", function() {
        const defaultConversions = {
            'Drum': 200,
            'Pail': 20,
            'Liter': 1,
            'Kg': 1
        };

        function formatCleanNumberJS(num) {
            if (isNaN(num) || num === null || num === undefined) return '0';
            let parsed = Math.round(num * 100) / 100;
            return parsed.toLocaleString('id-ID', { maximumFractionDigits: 2 });
        }

        function setupRealtimeConversion(modalId, selectId, konversiId, previewId) {
            const modalEl = document.getElementById(modalId);
            if (!modalEl) return;

            const selectEl = modalEl.querySelector(selectId);
            const konversiEl = modalEl.querySelector(konversiId);
            const previewEl = modalEl.querySelector(previewId);

            function updatePreview() {
                if (!selectEl || !konversiEl) return;
                const unit = selectEl.value;
                const konversiVal = parseFloat(konversiEl.value) || 0;

                if (previewEl) {
                    previewEl.innerHTML = `<i class="bi bi-info-circle me-1"></i> Standar Konversi: <strong>1 ${unit} = ${formatCleanNumberJS(konversiVal)} Kg</strong>.`;
                }
            }

            if (selectEl) {
                selectEl.addEventListener('change', function() {
                    const selectedUnit = this.value;
                    if (defaultConversions.hasOwnProperty(selectedUnit)) {
                        konversiEl.value = defaultConversions[selectedUnit];
                    }
                    updatePreview();
                });
            }

            if (konversiEl) konversiEl.addEventListener('input', updatePreview);

            modalEl.addEventListener('shown.bs.modal', updatePreview);
        }

        setupRealtimeConversion('modalTambahProduk', '#tambah_satuan', '#tambah_konversi_kg', '#tambah_preview_konversi');
        setupRealtimeConversion('modalEditProduk', '#edit_satuan', '#edit_konversi_kg', '#edit_preview_konversi');

        // EVENT LISTENER TOMBOL EDIT
        const editButtons = document.querySelectorAll('.btn-edit');
        editButtons.forEach(button => {
            button.addEventListener('click', function() {
                const id = this.getAttribute('data-id');
                document.getElementById('formEditProduk').setAttribute('action', `/produk-jadi/${id}`);
                document.getElementById('edit_nama_produk').value = this.getAttribute('data-nama') || '';
                document.getElementById('edit_satuan').value = this.getAttribute('data-satuan') || 'Drum';
                document.getElementById('edit_konversi_kg').value = this.getAttribute('data-konversi') || '1';
                
                const inputHargaEdit = document.getElementById('edit_harga_satuan');
                if (inputHargaEdit) {
                    inputHargaEdit.value = this.getAttribute('data-harga_satuan') || '0';
                }
                
                const modalEdit = document.getElementById('modalEditProduk');
                const event = new Event('shown.bs.modal');
                modalEdit.dispatchEvent(event);
            });
        });

        let activeProductId = null;
        let changeDetected = false;
        const allBahanList = [];

        // Load Resep Data
        function loadResepData(productId) {
            const tbody = document.getElementById('tabel-komposisi-body');
            const selectBahan = document.getElementById('resep_bahan_id');
            tbody.innerHTML = '<tr><td colspan="4" class="text-center text-muted">Memuat data komposisi...</td></tr>';
            
            if (selectBahan) {
                selectBahan.innerHTML = '<option value="" disabled selected>-- Pilih Bahan Baku --</option>';
            }

            fetch(`/produk-jadi/${productId}/resep`)
                .then(res => res.json())
                .then(data => {
                    tbody.innerHTML = '';
                    const resep = data.resep;
                    const allBahans = data.all_bahans;
                    
                    allBahanList.length = 0;
                    allBahanList.push(...allBahans);

                    if (resep.length === 0) {
                        tbody.innerHTML = '<tr><td colspan="4" class="text-center text-muted py-3">Belum ada komposisi bahan baku untuk produk ini.</td></tr>';
                    } else {
                        resep.forEach(item => {
                            const tr = document.createElement('tr');
                            tr.innerHTML = `
                                <td class="fw-bold text-dark">${item.nama_bahan}</td>
                                <td>
                                    @can('manage-resep-produk')
                                    <div class="input-group input-group-sm justify-content-center m-auto" style="width: 120px;">
                                        <input type="number" step="any" min="0.01" class="form-control text-center field-qty-resep" value="${parseFloat(item.qty_standar)}" data-bahan-id="${item.id}">
                                        <button class="btn btn-warning btn-update-resep" type="button" data-bahan-id="${item.id}"><i class="bi bi-check-lg"></i></button>
                                    </div>
                                    @else
                                    <div class="text-center fw-bold">${parseFloat(item.qty_standar)}</div>
                                    @endcan
                                </td>
                                <td class="text-center text-muted small">${item.satuan_bahan}</td>
                                <td class="text-center">
                                    @can('manage-resep-produk')
                                    <button type="button" class="btn btn-sm btn-outline-danger btn-delete-resep" data-bahan-id="${item.id}">
                                        <i class="bi bi-trash-fill"></i>
                                    </button>
                                    @else
                                    -
                                    @endcan
                                </td>
                            `;
                            tbody.appendChild(tr);
                        });
                    }

                    if (selectBahan) {
                        const existingBahanIds = resep.map(item => item.id);
                        allBahans.forEach(bahan => {
                            if (!existingBahanIds.includes(bahan.id)) {
                                const opt = document.createElement('option');
                                opt.value = bahan.id;
                                opt.text = `${bahan.nama_bahan} (${bahan.satuan_bahan})`;
                                opt.dataset.satuan = bahan.satuan_bahan;
                                selectBahan.appendChild(opt);
                            }
                        });
                    }
                }).catch(err => {
                    console.error("Gagal load komposisi:", err);
                    tbody.innerHTML = '<tr><td colspan="4" class="text-center text-danger">Gagal mengambil data komposisi!</td></tr>';
                });
        }

        // Event listener button Komposisi
        const resepButtons = document.querySelectorAll('.btn-resep');
        resepButtons.forEach(button => {
            button.addEventListener('click', function() {
                activeProductId = this.getAttribute('data-id');
                const nama = this.getAttribute('data-nama');
                document.getElementById('resep_modal_title').innerText = `Komposisi Produk: ${nama}`;
                changeDetected = false;
                loadResepData(activeProductId);
            });
        });

        // Event listener select bahan change
        const resepSelectBahan = document.getElementById('resep_bahan_id');
        if (resepSelectBahan) {
            resepSelectBahan.addEventListener('change', function() {
                const selectedOption = this.options[this.selectedIndex];
                const satuan = selectedOption.dataset.satuan || '-';
                document.getElementById('resep_satuan_label').innerText = satuan;
            });
        }

        // Add item to komposisi
        const formTambahResep = document.getElementById('formTambahResep');
        if (formTambahResep) {
            formTambahResep.addEventListener('submit', function(e) {
                e.preventDefault();
                const bahanId = document.getElementById('resep_bahan_id').value;
                const qtyStandar = document.getElementById('resep_qty_standar').value;

                if (!bahanId || !qtyStandar) return;

                fetch(`/produk-jadi/${activeProductId}/resep`, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    body: JSON.stringify({
                        bahan_baku_id: bahanId,
                        qty_standar: qtyStandar
                    })
                }).then(res => res.json())
                  .then(data => {
                      if (data.success) {
                          changeDetected = true;
                          document.getElementById('resep_qty_standar').value = '';
                          document.getElementById('resep_satuan_label').innerText = '-';
                          loadResepData(activeProductId);
                      } else {
                          Swal.fire('Gagal!', data.message || 'Gagal menambahkan bahan baku', 'error');
                      }
                  }).catch(err => {
                      console.error("Gagal tambah komposisi:", err);
                      Swal.fire('Error!', 'Gagal memproses data!', 'error');
                  });
            });
        }

        // Event delegation inside resep table body
        const tbodyKomposisi = document.getElementById('tabel-komposisi-body');
        if (tbodyKomposisi) {
            tbodyKomposisi.addEventListener('click', function(e) {
                // Update komposisi
                const btnUpdate = e.target.closest('.btn-update-resep');
                if (btnUpdate) {
                    const bahanId = btnUpdate.getAttribute('data-bahan-id');
                    const input = tbodyKomposisi.querySelector(`input[data-bahan-id="${bahanId}"]`);
                    const qty = input.value;
                    
                    if (!qty || qty <= 0) {
                        Swal.fire('Peringatan', 'Kuantitas standar harus lebih dari 0!', 'warning');
                        return;
                    }

                    fetch(`/produk-jadi/${activeProductId}/resep/${bahanId}`, {
                        method: 'PUT',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': '{{ csrf_token() }}'
                        },
                        body: JSON.stringify({
                            qty_standar: qty
                        })
                    }).then(res => res.json())
                      .then(data => {
                          if (data.success) {
                              changeDetected = true;
                              loadResepData(activeProductId);
                          } else {
                              Swal.fire('Gagal!', data.message || 'Gagal memperbarui kuantitas', 'error');
                          }
                      }).catch(err => {
                          console.error("Gagal update komposisi:", err);
                          Swal.fire('Error!', 'Gagal memproses data!', 'error');
                      });
                }

                // Delete komposisi dengan SweetAlert2
                const btnDelete = e.target.closest('.btn-delete-resep');
                if (btnDelete) {
                    const bahanId = btnDelete.getAttribute('data-bahan-id');
                    
                    Swal.fire({
                        title: 'Hapus Komposisi?',
                        text: "Bahan baku ini akan dihapus dari komposisi produk!",
                        icon: 'warning',
                        showCancelButton: true,
                        confirmButtonColor: '#dc3545',
                        cancelButtonColor: '#6c757d',
                        confirmButtonText: 'Ya, Hapus!',
                        cancelButtonText: 'Batal'
                    }).then((result) => {
                        if (result.isConfirmed) {
                            fetch(`/produk-jadi/${activeProductId}/resep/${bahanId}`, {
                                method: 'DELETE',
                                headers: {
                                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                                }
                            }).then(res => res.json())
                              .then(data => {
                                  if (data.success) {
                                      changeDetected = true;
                                      loadResepData(activeProductId);
                                  } else {
                                      Swal.fire('Gagal!', data.message || 'Gagal menghapus bahan baku', 'error');
                                  }
                              }).catch(err => {
                                  console.error("Gagal hapus komposisi:", err);
                                  Swal.fire('Error!', 'Gagal memproses data!', 'error');
                              });
                        }
                    });
                }
            });
        }

        // Reload halaman jika modal resep ditutup setelah ada perubahan
        const modalResepEl = document.getElementById('modalResep');
        if (modalResepEl) {
            modalResepEl.addEventListener('hidden.bs.modal', function () {
                if (changeDetected) {
                    window.location.reload();
                }
            });
        }

        // Hapus Master Produk Utama menggunakan SweetAlert2 (Hapus konfirmasi ganda)
        const deleteButtons = document.querySelectorAll('.btn-delete');
        deleteButtons.forEach(button => {
            button.addEventListener('click', function(e) {
                e.preventDefault();
                const id = this.getAttribute('data-id');
                const deleteForm = document.getElementById(`delete-form-${id}`);

                Swal.fire({
                    title: 'Apakah Anda yakin?',
                    text: "Data ini beserta relasi terkait akan dihapus permanen dari sistem!",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#dc3545',
                    cancelButtonColor: '#6c757d',
                    confirmButtonText: 'Ya, Hapus!',
                    cancelButtonText: 'Batal'
                }).then((result) => {
                    if (result.isConfirmed && deleteForm) {
                        deleteForm.submit();
                    }
                });
            });
        });
    });
</script>
@endpush
@endsection