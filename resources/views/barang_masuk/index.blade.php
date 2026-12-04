@extends('layouts.app')

    @section('content')
    <div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
        <div>
            <h4 class="fw-bold text-dark mb-1">Integrasi Logistik Barang Masuk</h4>
            <p class="text-muted small mb-0">Kelola berkas, dokumen invoice, dan bukti kedatangan fisik barang dari pengadaan terverifikasi.</p>
        </div>
        <div>
            <a href="{{ route('barang-masuk.cetak', request()->all()) }}" target="_blank" class="btn btn-outline-danger fw-bold px-3 shadow-sm d-flex align-items-center">
                <i class="bi bi-printer-fill me-2"></i> Cetak Data
            </a>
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
    @include('layouts.datatable-header', ['collection' => $dataMasuk])

    <div class="card border-0 shadow-sm rounded-3">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light text-muted small fw-bold">
                        <tr>
                            <th class="ps-4 py-3" style="width: 50px;">NO</th>
                            <th class="py-3" style="width: 140px;">KODE PENGADAAN</th>

                            {{-- FILTER NAMA SUPPLIER --}}
                            <th class="py-3" style="width: 180px;">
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
                            <th class="py-3" style="width: 150px;">TOTAL HARGA (PESANAN)</th>

                            {{-- FILTER TANGGAL MASUK --}}
                            <th class="py-3" style="width: 160px;">
                                <div class="dropdown">
                                    <a class="th-filter-btn {{ request('date_filter') ? 'active-filter' : '' }}" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                                        <span>TGL MASUK</span>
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

                            <th class="py-3" style="width: 140px;">PENERIMA GUDANG</th>

                            {{-- FILTER STATUS LOGISTIK --}}
                            <th class="py-3" style="width: 160px;">
                                <div class="dropdown">
                                    <a class="th-filter-btn {{ request('status_logistik') ? 'active-filter' : '' }}" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                                        <span>STATUS LOGISTIK</span>
                                        <i class="bi bi-chevron-down"></i>
                                        @if(request('status_logistik'))
                                            <span class="th-filter-badge">✓</span>
                                        @endif
                                    </a>
                                    <ul class="dropdown-menu dropdown-menu-filter shadow-sm">
                                        <li><a class="dropdown-item {{ !request('status_logistik') ? 'active' : '' }}" href="{{ request()->fullUrlWithQuery(['status_logistik' => null]) }}">Semua Status</a></li>
                                        <li><a class="dropdown-item {{ request('status_logistik') == 'sudah_diterima' ? 'active' : '' }}" href="{{ request()->fullUrlWithQuery(['status_logistik' => 'sudah_diterima']) }}">Sudah Diterima</a></li>
                                        <li><a class="dropdown-item {{ request('status_logistik') == 'menunggu_datang' ? 'active' : '' }}" href="{{ request()->fullUrlWithQuery(['status_logistik' => 'menunggu_datang']) }}">Menunggu Datang</a></li>
                                    </ul>
                                </div>
                            </th>

                            <th class="py-3 text-center" style="width: 140px;">AKSI</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($dataMasuk as $index => $item)
                        @php
                            $totalHargaPO = 0;
                            foreach($item->details as $detail) {
                                $qtyFinal = $detail->qty_konfirmasi ?? $detail->qty_permintaan;
                                $totalHargaPO += ($detail->harga_satuan_pengadaan * $qtyFinal);
                            }
                        @endphp
                        <tr>
                            <td class="ps-4 text-muted small fw-bold">{{ $dataMasuk->firstItem() + $index }}</td>
                            <td><strong>{{ $item->kode_pengadaan }}</strong></td>
                            <td>{{ $item->supplier->nama_supplier ?? '-' }}</td>
                            <td class="text-center">
                                <span class="badge bg-light text-dark border">{{ $item->details_count }} Item</span>
                            </td>
                            <td class="fw-bold text-success">Rp {{ number_format($totalHargaPO, 0, ',', '.') }}</td>
                            <td>
                                {{ $item->barangMasuk ? \Carbon\Carbon::parse($item->barangMasuk->tanggal_terima)->format('d-m-Y') : '-' }}
                            </td>
                            <td>{{ $item->barangMasuk->penerima ?? '-' }}</td>
                            <td>
                                @if($item->barangMasuk)
                                    <span class="badge bg-success-subtle text-success border border-success-subtle px-2">Sudah Diterima</span>
                                @else
                                    <span class="badge bg-warning-subtle text-warning border border-warning-subtle px-2">Menunggu Datang</span>
                                @endif
                            </td>
                            <td class="text-end pe-4">
                                <div class="d-flex justify-content-end gap-2">
                                    {{-- Perubahan data attribute id_barang_masuk ditambahkan agar terbaca oleh JS baru --}}
                                    <button type="button" class="btn btn-sm btn-outline-primary btn-detail-masuk"
                                        data-bs-toggle="modal"
                                        data-bs-target="#modalDetailBarangMasuk"
                                        data-id-masuk="{{ $item->barangMasuk->id_barang_masuk ?? '' }}"
                                        data-kode="{{ $item->kode_pengadaan }}"
                                        data-supplier="{{ $item->supplier->nama_supplier ?? '-' }}"
                                        data-penerima="{{ $item->barangMasuk->penerima ?? '-' }}"
                                        data-tanggal="{{ $item->barangMasuk ? \Carbon\Carbon::parse($item->barangMasuk->tanggal_terima)->format('d-m-Y') : '-' }}"
                                        data-catatan="{{ $item->barangMasuk->catatan ?? '-' }}"
                                        data-has-invoice="{{ $item->barangMasuk && $item->barangMasuk->invoice ? '1' : '0' }}"
                                        data-has-bukti="{{ $item->barangMasuk && $item->barangMasuk->bukti_barang ? '1' : '0' }}"
                                        data-json-details="{{ json_encode($item->details) }}"
                                        data-grand-total="Rp {{ number_format($totalHargaPO, 0, ',', '.') }}"
                                        title="Detail Penerimaan">
                                        <i class="bi bi-eye"></i>
                                    </button>
                                    
                                    @can('manage-barang-masuk')
                                    <button type="button" class="btn btn-sm btn-outline-warning btn-edit-masuk" 
                                        data-bs-toggle="modal" 
                                        data-bs-target="#modalEditBarangMasuk"
                                        data-id-pengadaan="{{ $item->id_pengadaan }}"
                                        data-tanggal-raw="{{ $item->barangMasuk ? \Carbon\Carbon::parse($item->barangMasuk->tanggal_terima)->format('Y-m-d') : date('Y-m-d') }}"
                                        data-penerima="{{ $item->barangMasuk->penerima ?? '' }}"
                                        data-catatan="{{ $item->barangMasuk->catatan ?? '' }}"
                                        data-has-invoice="{{ $item->barangMasuk && $item->barangMasuk->invoice ? '1' : '0' }}"
                                        data-has-bukti="{{ $item->barangMasuk && $item->barangMasuk->bukti_barang ? '1' : '0' }}"
                                        title="Input / Perbarui Data Masuk">
                                        <i class="bi bi-pencil-square"></i>
                                    </button>
                                    @endcan
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="9" class="text-center py-5 text-muted">Belum ada data pengadaan berstatus Selesai (Pesanan Pembelian) yang siap diterima.</td>
                        </tr>
                        @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        {{-- LINK PAGINATION --}}
        <div class="d-flex justify-content-end mt-3 px-1">
            @if ($dataMasuk->hasPages())
                {{ $dataMasuk->withQueryString()->links('pagination::bootstrap-5') }}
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

    {{-- MODAL EDIT --}}
    <div class="modal fade" id="modalEditBarangMasuk" data-bs-backdrop="static" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow">
                <div class="modal-header bg-warning text-dark">
                    <h5 class="modal-title fw-bold"><i class="bi bi-pencil-square me-2"></i>Input Berkas Realisasi</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form id="formEditBarangMasuk" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="modal-body row g-3">
                        <div class="col-12">
                            <label class="form-label fw-bold small">Tanggal Terima / Kedatangan</label>
                            <input type="date" name="tanggal_terima" id="edit_tanggal_terima" class="form-control" required>
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-bold small">Petugas Penerima Gudang</label>
                            <input type="text" name="penerima" id="edit_penerima" class="form-control" required placeholder="Masukkan nama petugas gudang">
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-bold small">Upload File Invoice <span class="text-muted text-xs">(PDF/JPG/PNG)</span></label>
                            <input type="file" name="invoice" class="form-control">
                            <small id="edit_info_invoice" class="text-success d-none"><i class="bi bi-check-circle-fill"></i> File invoice sudah pernah diunggah.</small>
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-bold small">Upload Bukti Fisik Barang <span class="text-muted text-xs">(JPG/PNG)</span></label>
                            <input type="file" name="bukti_barang" class="form-control">
                            <small id="edit_info_bukti" class="text-success d-none"><i class="bi bi-check-circle-fill"></i> Foto bukti barang sudah pernah diunggah.</small>
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-bold small">Catatan Tambahan Masuk Logistik</label>
                            <textarea name="catatan" id="edit_catatan" class="form-control" rows="3" placeholder="Contoh: Jumlah karung pas, kemasan luar aman..."></textarea>
                        </div>
                    </div>
                    <div class="modal-footer bg-light">
                        <button type="button" class="btn btn-secondary fw-bold" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-warning fw-bold px-4">Simpan Berkas</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    {{-- MODAL DETAIL --}}
    <div class="modal fade" id="modalDetailBarangMasuk" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content border-0 shadow">
                <div class="modal-header bg-primary text-white">
                    <h5 class="modal-title fw-bold"><i class="bi bi-eye me-2"></i>Rincian Komponen Kedatangan Barang</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body row g-3">
                    <div class="col-md-6">
                        <table class="table table-sm table-borderless small mb-0">
                            <tr><td class="fw-bold text-muted" style="width: 150px;">Kode Pesanan</td><td>: <span id="det_kode" class="fw-bold"></span></td></tr>
                            <tr><td class="fw-bold text-muted">Nama Supplier</td><td>: <span id="det_supplier"></span></td></tr>
                            <tr><td class="fw-bold text-muted">Tanggal Terima</td><td>: <span id="det_tanggal"></span></td></tr>
                        </table>
                    </div>
                    <div class="col-md-6">
                        <table class="table table-sm table-borderless small mb-0">
                            <tr><td class="fw-bold text-muted" style="width: 150px;">Penerima Gudang</td><td>: <span id="det_penerima"></span></td></tr>
                            <tr><td class="fw-bold text-muted">Catatan Logistik</td><td>: <span id="det_catatan"></span></td></tr>
                        </table>
                    </div>
                    
                    <div class="col-12 mt-3">
                        <h6 class="fw-bold text-dark small border-bottom pb-2 mb-2"><i class="bi bi-box-seam me-1"></i>Komponen Bahan Baku Hasil Konfirmasi</h6>
                        <div class="table-responsive">
                            <table class="table table-bordered align-middle mb-0 small">
                                <thead class="table-light text-muted fw-bold">
                                    <tr>
                                        <th>BAHAN YANG DIPESAN</th>
                                        <th class="text-center" style="width: 110px;">QTY REQ</th>
                                        <th class="text-center text-primary" style="width: 130px;">QTY KONFIRMASI</th>
                                        <th style="width: 90px;">SATUAN</th>
                                        <th class="text-end" style="width: 120px;">HARGA</th>
                                        <th class="text-end" style="width: 140px;">SUBTOTAL</th>
                                    </tr>
                                </thead>
                                <tbody id="det_table_body"></tbody>
                                <tfoot>
                                    <tr class="table-light fw-bold text-dark">
                                        <td colspan="5" class="text-end">TOTAL HARGA (PESANAN PEMBELIAN) :</td>
                                        <td class="text-end text-success fs-6" id="det_grand_total"></td>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>
                    </div>

                    <div class="col-12 border-top pt-3 d-flex gap-2 justify-content-start small" id="det_wrapper_links"></div>
                </div>
                <div class="modal-footer bg-light">
                    <button type="button" class="btn btn-secondary fw-bold" data-bs-dismiss="modal">Tutup Rincian</button>
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            // --- JAVASCRIPT BINDING UNTUK MODAL EDIT BARANG MASUK ---
            const editButtons = document.querySelectorAll('.btn-edit-masuk');
            editButtons.forEach(button => {
                button.addEventListener('click', function() {
                    const idPengadaan = this.getAttribute('data-id-pengadaan');
                    document.getElementById('formEditBarangMasuk').setAttribute('action', `/barang-masuk/save/${idPengadaan}`);
                    document.getElementById('edit_tanggal_terima').value = this.getAttribute('data-tanggal-raw');
                    document.getElementById('edit_penerima').value = this.getAttribute('data-penerima');
                    document.getElementById('edit_catatan').value = this.getAttribute('data-catatan');

                    if(this.getAttribute('data-has-invoice') === '1') {
                        document.getElementById('edit_info_invoice').classList.remove('d-none');
                    } else {
                        document.getElementById('edit_info_invoice').classList.add('d-none');
                    }

                    if(this.getAttribute('data-has-bukti') === '1') {
                        document.getElementById('edit_info_bukti').classList.remove('d-none');
                    } else {
                        document.getElementById('edit_info_bukti').classList.add('d-none');
                    }
                });
            });

            // --- JAVASCRIPT BINDING UNTUK MODAL DETAIL KOMPONEN APPROVED ---
            const detailButtons = document.querySelectorAll('.btn-detail-masuk');
            detailButtons.forEach(button => {
                button.addEventListener('click', function() {
                    document.getElementById('det_kode').innerText = this.getAttribute('data-kode');
                    document.getElementById('det_supplier').innerText = this.getAttribute('data-supplier');
                    document.getElementById('det_tanggal').innerText = this.getAttribute('data-tanggal');
                    document.getElementById('det_penerima').innerText = this.getAttribute('data-penerima');
                    document.getElementById('det_catatan').innerText = this.getAttribute('data-catatan');
                    document.getElementById('det_grand_total').innerText = this.getAttribute('data-grand-total');

                    // Render Item Bahan Baku
                    const detailsData = JSON.parse(this.getAttribute('data-json-details'));
                    const tableBody = document.getElementById('det_table_body');
                    tableBody.innerHTML = ''; 

                    if (detailsData.length === 0) {
                        tableBody.innerHTML = `<tr><td colspan="6" class="text-center py-3 text-muted">Tidak ada item bahan baku yang disetujui.</td></tr>`;
                    } else {
                        detailsData.forEach(det => {
                            const qtyFinal = det.qty_konfirmasi !== null ? det.qty_konfirmasi : det.qty_permintaan;
                            const subtotal = det.harga_satuan_pengadaan * qtyFinal;
                            
                            const fmtHarga = new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR', minimumFractionDigits: 0 }).format(det.harga_satuan_pengadaan).replace("IDR", "Rp");
                            const fmtSub = new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR', minimumFractionDigits: 0 }).format(subtotal).replace("IDR", "Rp");

                            const tr = document.createElement('tr');
                            tr.innerHTML = `
                                <td class="fw-bold text-dark">${det.bahan ? det.bahan.nama_bahan : '-'}</td>
                                <td class="text-center">${Number(det.qty_permintaan).toLocaleString('id-ID')}</td>
                                <td class="text-center text-primary fw-bold">${Number(qtyFinal).toLocaleString('id-ID')}</td>
                                <td>${det.bahan && det.bahan.satuan_bahan ? det.bahan.satuan_bahan : 'Kg'}</td>
                                <td class="text-end">${fmtHarga}</td>
                                <td class="text-end fw-bold text-dark">${fmtSub}</td>
                            `;
                            tableBody.appendChild(tr);
                        });
                    }

                    // ==========================================
                    // PERUBAHAN UTAMA DI SINI (LOGIKA LINK BARU)
                    // ==========================================
                    const linkWrapper = document.getElementById('det_wrapper_links');
                    linkWrapper.innerHTML = '';
                    
                    const idMasuk = this.getAttribute('data-id-masuk');
                    const hasInvoice = this.getAttribute('data-has-invoice');
                    const hasBukti = this.getAttribute('data-has-bukti');

                    // Jika file invoice terdeteksi ada di DB, arahkan ke route Controller baru kita
                    if(hasInvoice === '1' && idMasuk) {
                        linkWrapper.innerHTML += `<a href="/barang-masuk/invoice/${idMasuk}" target="_blank" class="btn btn-xs btn-outline-secondary px-2 py-1"><i class="bi bi-file-earmark-pdf me-1"></i> Buka Invoice</a>`;
                    }
                    // Jika file bukti terdeteksi ada di DB, arahkan ke route Controller baru kita
                    if(hasBukti === '1' && idMasuk) {
                        linkWrapper.innerHTML += `<a href="/barang-masuk/bukti/${idMasuk}" target="_blank" class="btn btn-xs btn-outline-secondary px-2 py-1"><i class="bi bi-image me-1"></i> Buka Foto Bukti Fisik</a>`;
                    }
                    // Jika dua-duanya belum diupload
                    if(hasInvoice !== '1' && hasBukti !== '1') {
                        linkWrapper.innerHTML = `<span class="text-muted font-monospace italic small"><i class="bi bi-exclamation-circle me-1"></i> Dokumen invoice & bukti fisik belum diunggah oleh staf gudang.</span>`;
                    }
                });
            });
        });
    </script>
    @endpush
    @endsection