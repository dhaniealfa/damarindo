@extends('layouts.app')

@section('content')
<div class="container-fluid">
    {{-- Header Section --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="fw-bold text-dark mb-1">Cetak Laporan</h4>
            <p class="text-muted small mb-0">Beranda / Cetak Laporan</p>
        </div>
    </div>

    {{-- Notification System --}}
    @if (session('error'))
        <div class="alert alert-danger alert-dismissible fade show rounded-3 shadow-sm" role="alert">
            <i class="bi bi-exclamation-triangle-fill me-2"></i> {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    {{-- Main Filter Card --}}
    <div class="card border-0 shadow-sm rounded-3">
        <div class="card-body p-4">
            <h5 class="fw-bold text-dark mb-4">Cetak Laporan Integrasi</h5>

            <form action="{{ route('laporan.cetakPdf') }}" method="GET" target="_blank">
                
                {{-- Checklist/Radio Box Pilihan Jenis Laporan --}}
                <div class="mb-4">
                    <label class="fw-bold text-dark mb-3">Pilih Jenis Laporan:</label>
                    <div class="d-flex flex-column gap-2">
                        <div class="form-check">
                            <input class="form-check-input" type="radio" name="jenis" id="laporan_pengadaan" value="pengadaan" checked>
                            <label class="form-check-label text-dark" for="laporan_pengadaan">Pengadaan</label>
                        </div>
                        <div class="form-check">
                            <input class="form-check-input" type="radio" name="jenis" id="laporan_masuk" value="barang_masuk">
                            <label class="form-check-label text-dark" for="laporan_masuk">Barang Masuk</label>
                        </div>
                        <div class="form-check">
                            <input class="form-check-input" type="radio" name="jenis" id="laporan_stok" value="stok">
                            <label class="form-check-label text-dark" for="laporan_stok">Stok Bahan Baku (Real-time Mutasi)</label>
                        </div>
                        <div class="form-check">
                            <input class="form-check-input" type="radio" name="jenis" id="laporan_stok_barang_jadi" value="stok_barang_jadi">
                            <label class="form-check-label text-dark" for="laporan_stok_barang_jadi">Stok Barang Jadi (Real-time Mutasi)</label>
                        </div>
                        <div class="form-check">
                            <input class="form-check-input" type="radio" name="jenis" id="laporan_produksi" value="produksi">
                            <label class="form-check-label text-dark" for="laporan_produksi">Produksi</label>
                        </div>
                        <div class="form-check">
                            <input class="form-check-input" type="radio" name="jenis" id="laporan_pengeluaran" value="pengeluaran">
                            <label class="form-check-label text-dark" for="laporan_pengeluaran">Pengeluaran Barang Jadi</label>
                        </div>
                    </div>
                </div>

                {{-- Input Rentang Tanggal --}}
                <div class="mb-4">
                    <label class="fw-bold text-dark mb-3">Pilih Rentang Tanggal:</label>
                    <div class="row g-3">
                        <div class="col-md-6 col-lg-5">
                            <div class="form-floating">
                                <input type="date" name="dari_tanggal" id="dari_tanggal" class="form-control text-dark fw-bold border-danger" style="border-width: 1.5px;" required>
                                <label for="dari_tanggal" class="text-danger fw-bold small">Dari Tanggal</label>
                            </div>
                        </div>
                        <div class="col-md-6 col-lg-5">
                            <div class="form-floating">
                                <input type="date" name="sampai_tanggal" id="sampai_tanggal" class="form-control text-dark fw-bold border-danger" style="border-width: 1.5px;" required>
                                <label for="sampai_tanggal" class="text-danger fw-bold small">Sampai Tanggal</label>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Button Cetak Laporan --}}
                <div class="mt-4 pt-2">
                    <button type="submit" class="btn btn-danger fw-bold px-4 py-2 shadow-sm rounded-3">
                        <i class="bi bi-printer-fill me-2"></i> Cetak Laporan
                    </button>
                </div>

            </form>
        </div>
    </div>
</div>
@endsection