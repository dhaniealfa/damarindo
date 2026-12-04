<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Stok Bulanan - Periode {{ $namaBulanIndo }}</title>
    <style>
        body {
            font-family: 'Helvetica', 'Arial', sans-serif;
            font-size: 11px;
            color: #333;
            line-height: 1.4;
        }
        .header-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }
        .header-table td {
            vertical-align: top;
        }
        .title {
            font-size: 18px;
            font-weight: bold;
            color: #2c3e50;
            text-transform: uppercase;
            margin: 0;
            letter-spacing: 1px;
        }
        .company-name {
            font-size: 14px;
            font-weight: bold;
            margin: 0;
        }
        .company-info {
            font-size: 11px;
            color: #7f8c8d;
            margin: 3px 0 0 0;
        }
        .info-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 25px;
            background-color: #fafafa;
        }
        .info-table td {
            padding: 6px 10px;
            border: 1px solid #e0e0e0;
        }
        .info-label {
            font-weight: bold;
            color: #555;
            width: 20%;
        }
        .info-value {
            width: 30%;
        }
        .content-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }
        .content-table th {
            background-color: #2c3e50;
            color: #ffffff;
            padding: 8px 10px;
            font-weight: bold;
            text-align: left;
            border: 1px solid #2c3e50;
        }
        .content-table td {
            padding: 8px 10px;
            border: 1px solid #e0e0e0;
            vertical-align: middle;
        }
        .content-table tr:nth-child(even) {
            background-color: #f9f9f9;
        }
        .text-right {
            text-align: right;
        }
        .text-center {
            text-align: center;
        }
        .text-danger {
            color: #c0392b;
        }
        .text-success {
            color: #27ae60;
        }
        .text-dark {
            color: #333;
        }
        .footer-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 40px;
        }
        .footer-table td {
            width: 100%;
            text-align: right;
            padding-right: 40px;
        }
        .signature-name {
            font-weight: bold;
            text-decoration: underline;
            margin-top: 60px;
            margin-bottom: 0;
        }
    </style>
</head>
<body>

    <table class="header-table">
        <tr>
            <td>
                <p class="company-name">PT. Damarindo Reka Kimia</p>
                <p class="company-info">JLN. RAYA IBU TIEN SOEHARTO KM 9, INDRAMAYU<br>0856-1005-842</p>
            </td>
            <td class="text-right">
                <p class="title">Laporan Stok Bulanan</p>
            </td>
        </tr>
    </table>

    <hr style="border: 1px solid #2c3e50; margin-top: -10px; margin-bottom: 20px;">

    <table class="info-table">
        <tr>
            <td class="info-label">Periode Laporan:</td>
            <td class="info-value"><strong>{{ $namaBulanIndo }}</strong></td>
            <td class="info-label">Sifat Dokumen:</td>
            <td class="info-value" style="color: #2c3e50; font-weight: bold;">{{ $statusData }}</td>
        </tr>
        <tr>
            <td class="info-label">Tgl. Cetak Arsip:</td>
            <td class="info-value">{{ now()->translatedFormat('d F Y H:i') }} WIB</td>
            <td class="info-label">Penanggung Jawab:</td>
            <td class="info-value">Candra Wijaya</td>
        </tr>
    </table>

    <h3 style="color: #2c3e50; margin-bottom: 10px; font-size: 12px;">Rincian Mutasi dan Hasil Stock Opname Bahan Baku:</h3>
    <table class="content-table">
        <thead>
            <tr>
                <th class="text-center" style="width: 4%;">No</th>
                <th>Nama Bahan Baku</th>
                <th class="text-center" style="width: 8%;">Satuan</th>
                <th class="text-right" style="width: 12%;">Stok Awal</th>
                <th class="text-right" style="width: 12%;">Total Masuk</th>
                <th class="text-right" style="width: 12%;">Total Pakai</th>
                <th class="text-right" style="width: 13%;">Stok Sistem</th>
                <th class="text-right" style="width: 13%;">Stok Fisik</th>
                <th class="text-right" style="width: 12%;">Selisih</th>
            </tr>
        </thead>
        <tbody>
            @forelse($dataReport as $index => $row)
                @php
                    // Deteksi nama dan satuan bahan
                    $namaBahan = $row->nama_bahan ?? ($row->bahan->nama_bahan ?? '-');
                    $satuanBahan = $row->satuan_bahan ?? ($row->bahan->satuan_bahan ?? '-');
                    
                    // Deteksi nilai mutasi stok
                    $stokAwal = $row->stok_awal ?? ($row->calculated_stok_awal ?? 0);
                    $totalMasuk = $row->total_masuk ?? ($row->calculated_total_masuk ?? 0);
                    $totalProduksi = $row->total_produksi ?? ($row->calculated_total_produksi ?? 0);
                    $stokSistem = $row->stok_akhir_sistem ?? ($row->calculated_stok_akhir ?? 0);
                    
                    // FIX: Ambil langsung dari object property dengan fallback aman
                    $stokFisik = $row->stok_akhir_fisik ?? null;
                    $selisih = $row->selisih_opname ?? null;
                @endphp
                <tr>
                    <td class="text-center">{{ $index + 1 }}</td>
                    <td><strong>{{ $namaBahan }}</strong></td>
                    <td class="text-center">{{ $satuanBahan }}</td>
                    <td class="text-right">{{ number_format((float)$stokAwal, 0, ',', '.') }}</td>
                    <td class="text-right" style="color: #27ae60;">+{{ number_format((float)$totalMasuk, 0, ',', '.') }}</td>
                    <td class="text-right" style="color: #c0392b;">-{{ number_format((float)$totalProduksi, 0, ',', '.') }}</td>
                    <td class="text-right"><strong>{{ number_format((float)$stokSistem, 0, ',', '.') }}</strong></td>
                    
                    <!-- FIX: Logika Tampilan Stok Fisik -->
                    <td class="text-right" style="font-weight: bold; color: #2980b9;">
                        {{ ($stokFisik === null || $stokFisik === '-') ? '-' : number_format((float)$stokFisik, 0, ',', '.') }}
                    </td>
                    
                    <!-- FIX: Logika Tampilan Warna dan Tanda Selisih -->
                    <td class="text-right" style="font-weight: bold;">
                        @if($selisih === null || $selisih === '-')
                            <span class="text-dark">-</span>
                        @elseif((int)$selisih === 0)
                            <span class="text-dark">0</span>
                        @elseif((int)$selisih > 0)
                            <span class="text-success">+{{ number_format((float)$selisih, 0, ',', '.') }}</span>
                        @else
                            <span class="text-danger">{{ number_format((float)$selisih, 0, ',', '.') }}</span>
                        @endif
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="9" class="text-center" style="color: #999; padding: 20px;">Tidak ada rekaman data mutasi bahan baku untuk periode ini.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <table class="footer-table">
        <tr>
            <td>
                <p>Disahkan Oleh,</p>
                <p class="signature-name">{{ auth()->user()->name ?? 'Kepala Gudang' }}</p>
                <p style="font-size: 10px; color: #7f8c8d; margin-top: 3px;">Supervisor Inventaris & Gudang</p>
            </td>
        </tr>
    </table>

</body>
</html>