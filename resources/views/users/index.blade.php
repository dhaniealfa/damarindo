@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
        <div>
            <h4 class="fw-bold text-dark mb-1">Kelola Pengguna Sistem</h4>
            <p class="text-muted small mb-0">Manajemen akun otorisasi, hak akses operasional, dan status keaktifan staf.</p>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('users.cetak', request()->all()) }}" target="_blank" class="btn btn-outline-danger fw-bold px-3 shadow-sm d-flex align-items-center">
                <i class="bi bi-printer-fill me-2"></i> Cetak Data
            </a>
            @can('manage-users')
            <button type="button" class="btn btn-success fw-bold px-3 shadow-sm d-flex align-items-center" data-bs-toggle="modal" data-bs-target="#modalTambahUser">
                <i class="bi bi-person-plus-fill me-2"></i> Tambah User Baru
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

    {{--  INJECT SEARCH & ENTRIES HEADER DI SINI --}}
    @include('layouts.datatable-header', ['collection' => $users])

    <div class="card border-0 shadow-sm rounded-3">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light text-muted small fw-bold">
                        <tr>
                            <th class="ps-4 py-3" style="width: 50px;">NO</th>
                            <th class="py-3" style="width: 150px;">NAMA LENGKAP</th>
                            <th class="py-3" style="width: 130px;">USERNAME</th>
                            <th class="py-3" style="width: 150px;">EMAIL</th>
                            <th class="py-3" style="width: 130px;">NO. HP</th>

                            {{-- FILTER ROLE --}}
                            <th class="py-3" style="width: 180px;">
                                <div class="dropdown">
                                    <a class="th-filter-btn {{ request('role') ? 'active-filter' : '' }}" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                                        <span>ROLE</span>
                                        <i class="bi bi-chevron-down"></i>
                                        @if(request('role'))
                                            <span class="th-filter-badge">✓</span>
                                        @endif
                                    </a>
                                    <ul class="dropdown-menu dropdown-menu-filter shadow-sm">
                                        <li><a class="dropdown-item {{ !request('role') ? 'active' : '' }}" href="{{ request()->fullUrlWithQuery(['role' => null]) }}">Semua Role</a></li>
                                        <li><a class="dropdown-item {{ request('role') == 'bagian_gudang' ? 'active' : '' }}" href="{{ request()->fullUrlWithQuery(['role' => 'bagian_gudang']) }}">Staf Logistik / Gudang</a></li>
                                        <li><a class="dropdown-item {{ request('role') == 'kepala_bagian_gudang' ? 'active' : '' }}" href="{{ request()->fullUrlWithQuery(['role' => 'kepala_bagian_gudang']) }}">Kepala Bagian Gudang</a></li>
                                        <li><a class="dropdown-item {{ request('role') == 'bagian_produksi' ? 'active' : '' }}" href="{{ request()->fullUrlWithQuery(['role' => 'bagian_produksi']) }}">Staf Produksi</a></li>
                                        <li><a class="dropdown-item {{ request('role') == 'manajer_produksi' ? 'active' : '' }}" href="{{ request()->fullUrlWithQuery(['role' => 'manajer_produksi']) }}">Manajer Produksi</a></li>
                                        <li><a class="dropdown-item {{ request('role') == 'direktur_utama' ? 'active' : '' }}" href="{{ request()->fullUrlWithQuery(['role' => 'direktur_utama']) }}">Direktur Utama</a></li>
                                    </ul>
                                </div>
                            </th>

                            {{-- FILTER STATUS --}}
                            <th class="py-3" style="width: 140px;">
                                <div class="dropdown">
                                    <a class="th-filter-btn {{ request('status') !== null && request('status') !== '' ? 'active-filter' : '' }}" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                                        <span>STATUS</span>
                                        <i class="bi bi-chevron-down"></i>
                                        @if(request('status') !== null && request('status') !== '')
                                            <span class="th-filter-badge">✓</span>
                                        @endif
                                    </a>
                                    <ul class="dropdown-menu dropdown-menu-filter shadow-sm">
                                        <li><a class="dropdown-item {{ request('status') === null || request('status') === '' ? 'active' : '' }}" href="{{ request()->fullUrlWithQuery(['status' => null]) }}">Semua Status</a></li>
                                        <li><a class="dropdown-item {{ request('status') === '1' ? 'active' : '' }}" href="{{ request()->fullUrlWithQuery(['status' => '1']) }}">Aktif</a></li>
                                        <li><a class="dropdown-item {{ request('status') === '0' ? 'active' : '' }}" href="{{ request()->fullUrlWithQuery(['status' => '0']) }}">Tidak Aktif</a></li>
                                    </ul>
                                </div>
                            </th>

                            <th class="py-3" style="width: 140px;">MULAI BEKERJA</th>
                            <th class="py-3 text-center" style="width: 120px;">AKSI</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($users as $index => $user)
                        <tr>
                            <td class="ps-4 text-muted small fw-bold">{{ $users->firstItem() + $index }}</td>
                            <td class="ps-4">
                                <div class="fw-bold text-dark">{{ $user->name }}</div>
                            </td>
                            <td><span class="badge bg-light text-dark border">{{ $user->username }}</span></td>
                            <td>{{ $user->email }}</td>
                            <td>{{ $user->phone_number ?? '-' }}</td>
                            <td>
                                <span class="badge @if($user->role === 'direktur_utama') bg-danger @elseif($user->role === 'manajer_produksi' || $user->role === 'kepala_bagian_gudang') bg-primary @else bg-secondary @endif">
                                    {{ $user->role_label }}
                                </span>
                            </td>
                            <td>
                                @if($user->status === 1)
                                    <span class="badge bg-success-subtle text-success border border-success-subtle px-2">Aktif</span>
                                @else
                                    <span class="badge bg-danger-subtle text-danger border border-danger-subtle px-2">Tidak Aktif</span>
                                @endif
                            </td>
                            <td>{{ $user->employed_at ? $user->employed_at->format('d-m-Y') : '-' }}</td>
                            <td class="text-end pe-4">
                                @can('manage-users')
                                <div class="d-flex justify-content-end gap-2">
                                    <button type="button" class="btn btn-sm btn-outline-warning btn-edit" 
                                        data-bs-toggle="modal" 
                                        data-bs-target="#modalEditUser"
                                        data-id="{{ $user->id }}"
                                        data-name="{{ $user->name }}"
                                        data-username="{{ $user->username }}"
                                        data-email="{{ $user->email }}"
                                        data-phone="{{ $user->phone_number }}"
                                        data-role="{{ $user->role }}"
                                        data-status="{{ $user->status }}"
                                        data-employed="{{ $user->employed_at ? $user->employed_at->format('Y-m-d') : '' }}">
                                        <i class="bi bi-pencil-square"></i>
                                    </button>
                                    
                                    <button type="button" class="btn btn-sm btn-outline-danger btn-delete" data-id="{{ $user->id }}">
                                        <i class="bi bi-trash-fill"></i>
                                    </button>
                                    <form id="delete-form-{{ $user->id }}" action="{{ route('users.destroy', $user->id) }}" method="POST" class="d-none">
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
                                Belum ada data pengguna yang tersimpan.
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
        @if ($users->hasPages())
            {{-- Muncul otomatis via Laravel jika data lebih dari batas page --}}
            {{ $users->withQueryString()->links('pagination::bootstrap-5') }}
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

<div class="modal fade" id="modalTambahUser" data-bs-backdrop="static" tabindex="-1" aria-labelledby="modalTambahUserLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <div class="modal-header bg-success text-white">
                <h5 class="modal-title fw-bold" id="modalTambahUserLabel"><i class="bi bi-person-plus-fill me-2"></i>Tambah Pengguna Baru</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('users.store') }}" method="POST">
                @csrf
                <div class="modal-body row g-3">
                    <div class="col-12">
                        <label class="form-label fw-bold small">Nama Lengkap</label>
                        <input type="text" name="name" class="form-control" required placeholder="Contoh: Ahmad Subarjo">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-bold small">Username</label>
                        <input type="text" name="username" class="form-control" required placeholder="ahmad123">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-bold small">Email</label>
                        <input type="email" name="email" class="form-control" required placeholder="ahmad@damarindo.com">
                    </div>
                    <div class="col-12">
                        <label class="form-label fw-bold small">Nomor HP/WhatsApp</label>
                        <input type="text" name="phone_number" class="form-control" placeholder="0812xxxxxx">
                    </div>
                    <div class="col-12">
                        <label class="form-label fw-bold small">Kata Sandi Akun</label>
                        <input type="password" name="password" class="form-control" required placeholder="Minimal 6 karakter">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-bold small">Jabatan / Role</label>
                        <select name="role" class="form-select" required>
                            <option value="bagian_gudang">Bagian Gudang</option>
                            <option value="kepala_bagian_gudang">Kepala Bagian Gudang</option>
                            <option value="bagian_produksi">Bagian Produksi</option>
                            <option value="manajer_produksi">Manajer Produksi</option>
                            <option value="direktur_utama">Direktur Utama</option>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-bold small">Status Akun</label>
                        <select name="status" class="form-select" required>
                            <option value="1">Aktif</option>
                            <option value="0">Tidak Aktif (Blokir)</option>
                        </select>
                    </div>
                    <div class="col-12">
                        <label class="form-label fw-bold small">Tanggal Mulai Bekerja</label>
                        <input type="date" name="employed_at" class="form-control">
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

<div class="modal fade" id="modalEditUser" data-bs-backdrop="static" tabindex="-1" aria-labelledby="modalEditUserLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <div class="modal-header bg-warning text-dark">
                <h5 class="modal-title fw-bold" id="modalEditUserLabel"><i class="bi bi-pencil-square me-2"></i>Ubah Data Pengguna</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="formEditUser" method="POST">
                @csrf
                @method('PUT')
                <div class="modal-body row g-3">
                    <div class="col-12">
                        <label class="form-label fw-bold small">Nama Lengkap</label>
                        <input type="text" name="name" id="edit_name" class="form-control" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-bold small">Username</label>
                        <input type="text" name="username" id="edit_username" class="form-control" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-bold small">Email</label>
                        <input type="email" name="email" id="edit_email" class="form-control" required>
                    </div>
                    <div class="col-12">
                        <label class="form-label fw-bold small">Nomor HP/WhatsApp</label>
                        <input type="text" name="phone_number" id="edit_phone_number" class="form-control">
                    </div>
                    <div class="col-12">
                        <label class="form-label fw-bold small">Kata Sandi Baru <span class="text-muted text-xs font-monospace">(Kosongkan jika tidak diubah)</span></label>
                        <input type="password" name="password" class="form-control" placeholder="Isi hanya jika ingin mengubah kata sandi">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-bold small">Jabatan / Role</label>
                        <select name="role" id="edit_role" class="form-select" required>
                            <option value="bagian_gudang">Bagian Gudang</option>
                            <option value="kepala_bagian_gudang">Kepala Bagian Gudang</option>
                            <option value="bagian_produksi">Bagian Produksi</option>
                            <option value="manajer_produksi">Manajer Produksi</option>
                            <option value="direktur_utama">Direktur Utama</option>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-bold small">Status Akun</label>
                        <select name="status" id="edit_status" class="form-select" required>
                            <option value="1">Aktif</option>
                            <option value="0">Tidak Aktif (Blokir)</option>
                        </select>
                    </div>
                    <div class="col-12">
                        <label class="form-label fw-bold small">Tanggal Mulai Bekerja</label>
                        <input type="date" name="employed_at" id="edit_employed_at" class="form-control">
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
        // --- JAVASCRIPT INJEKSI BINDING DATA KE MODAL EDIT ---
        const editButtons = document.querySelectorAll('.btn-edit');
        editButtons.forEach(button => {
            button.addEventListener('click', function() {
                const id = this.getAttribute('data-id');
                
                // Set URL Action Form secara dinamis mengarah ke ID user terpilih
                document.getElementById('formEditUser').setAttribute('action', `/users/${id}`);
                
                // Injeksi nilai data-attribute ke form modal input masing-masing
                document.getElementById('edit_name').value = this.getAttribute('data-name');
                document.getElementById('edit_username').value = this.getAttribute('data-username');
                document.getElementById('edit_email').value = this.getAttribute('data-email');
                document.getElementById('edit_phone_number').value = this.getAttribute('data-phone');
                document.getElementById('edit_role').value = this.getAttribute('data-role');
                document.getElementById('edit_status').value = this.getAttribute('data-status');
                document.getElementById('edit_employed_at').value = this.getAttribute('data-employed');
            });
        });
    });
</script>
@endpush
@endsection