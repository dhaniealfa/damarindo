<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Rekapitulasi Stok Bahan Baku - PT Damarindo Reka Kimia</title>
    <style>
        body {
            font-family: 'Helvetica', 'Arial', sans-serif;
            font-size: 10px;
            color: #333;
            line-height: 1.3;
        }
        .header-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 12px;
        }
        .header-table td {
            vertical-align: top;
        }
        .title {
            font-size: 15px;
            font-weight: bold;
            color: #1e293b;
            text-transform: uppercase;
            margin: 0;
            letter-spacing: 0.5px;
        }
        .company-name {
            font-size: 13px;
            font-weight: bold;
            color: #2d6a4f;
            margin: 0;
        }
        .company-info {
            font-size: 9.5px;
            color: #64748b;
            margin: 2px 0 0 0;
        }
        .info-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 15px;
            background-color: #f8fafc;
        }
        .info-table td {
            padding: 5px 8px;
            border: 1px solid #e2e8f0;
            font-size: 9.5px;
        }
        .info-label {
            font-weight: bold;
            color: #475569;
            width: 18%;
        }
        .info-value {
            width: 32%;
        }
        .content-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 15px;
        }
        .content-table th {
            background-color: #1e293b;
            color: #ffffff;
            padding: 6px 8px;
            font-weight: bold;
            font-size: 9px;
            text-align: left;
            border: 1px solid #1e293b;
            text-transform: uppercase;
        }
        .content-table td {
            padding: 6px 8px;
            border: 1px solid #e2e8f0;
            vertical-align: middle;
            font-size: 9.5px;
        }
        .content-table tr:nth-child(even) {
            background-color: #f8fafc;
        }
        .text-right {
            text-align: right;
        }
        .text-center {
            text-align: center;
        }
        .grand-total-row td {
            font-weight: bold;
            background-color: #e2e8f0 !important;
            border-top: 2px solid #2d6a4f;
        }
        .footer-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 25px;
        }
        .footer-table td {
            width: 50%;
            vertical-align: top;
        }
        .signature-section-left {
            text-align: left;
            padding-left: 20px;
        }
        .signature-section-right {
            text-align: right;
            padding-right: 30px;
        }
        .signature-name {
            font-weight: bold;
            text-decoration: underline;
            margin-top: 50px;
            margin-bottom: 0;
        }
    </style>
</head>
<body>

    <table class="header-table">
        <tr>
            <td style="width: 60%;">
                <p class="company-name">PT. DAMARINDO REKA KIMIA</p>
                <p class="company-info">Jln. Raya Ibu Tien Soeharto KM 9, Indramayu | Telp: 0856-1005-842<br>Sistem Informasi Manajemen Inventaris & Logistik Terpadu</p>
            </td>
            <td class="text-right" style="width: 40%;">
                <p class="title">Rekapitulasi Stok Bahan</p>
                <p style="font-size: 9.5px; color: #64748b; margin: 3px 0 0 0;">Laporan Posisi Stok Live Terfilter</p>
            </td>
        </tr>
    </table>

    <hr style="border: 1px solid #1e293b; margin-top: -5px; margin-bottom: 12px;">

    <table class="info-table">
        <tr>
            <td class="info-label">Filter Aktif:</td>
            <td class="info-value">
                @if(!empty($filterInfo))
                    {{ implode(' | ', $filterInfo) }}
                @else
                    Semua Data (Tanpa Filter Status)
                @endif
            </td>
            <td class="info-label">Waktu Cetak:</td>
            <td class="info-value">{{ $tanggalCetak }}</td>
        </tr>
        <tr>
            <td class="info-label">Total Jenis Bahan:</td>
            <td class="info-value"><strong>{{ $bahans->count() }} Bahan Baku</strong></td>
            <td class="info-label">Petugas Gudang:</td>
            <td class="info-value">{{ $petugas }}</td>
        </tr>
    </table>

    <table class="content-table">
        <thead>
            <tr>
                <th class="text-center" style="width: 4%;">No</th>
                <th style="width: 14%;">Kode Bahan</th>
                <th style="width: 24%;">Nama Bahan Baku</th>
                <th class="text-right" style="width: 13%;">Stok Awal Bulan</th>
                <th class="text-right" style="width: 13%;">Total Masuk (+)</th>
                <th class="text-right" style="width: 13%;">Total Produksi (-)</th>
                <th class="text-right" style="width: 13%;">Stok Akhir Live</th>
                <th class="text-center" style="width: 10%;">Status</th>
            </tr>
        </thead>
        <tbody>
            @php
                $totalAwal = 0;
                $totalMasuk = 0;
                $totalProduksi = 0;
                $totalAkhir = 0;
            @endphp
            @forelse($bahans as $index => $b)
                @php
                    $totalAwal += $b->calculated_stok_awal;
                    $totalMasuk += $b->calculated_total_masuk;
                    $totalProduksi += $b->calculated_total_produksi;
                    $totalAkhir += $b->calculated_stok_akhir;
                @endphp
                <tr>
                    <td class="text-center">{{ $index + 1 }}</td>
                    <td><strong>{{ $b->kode_bahan }}</strong></td>
                    <td>{{ $b->nama_bahan }}</td>
                    <td class="text-right">{{ number_format($b->calculated_stok_awal, 0, ',', '.') }} {{ $b->satuan_bahan }}</td>
                    <td class="text-right" style="color: #0284c7;">+ {{ number_format($b->calculated_total_masuk, 0, ',', '.') }} {{ $b->satuan_bahan }}</td>
                    <td class="text-right" style="color: #dc2626;">- {{ number_format($b->calculated_total_produksi, 0, ',', '.') }} {{ $b->satuan_bahan }}</td>
                    <td class="text-right fw-bold" style="color: #2d6a4f;">{{ number_format($b->calculated_stok_akhir, 0, ',', '.') }} {{ $b->satuan_bahan }}</td>
                    <td class="text-center">
                        {{ $b->status_stok_live }}
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="8" class="text-center" style="color: #94a3b8; padding: 15px 0;">
                        Tidak ada data stok bahan baku yang sesuai dengan filter.
                    </td>
                </tr>
            @endforelse
            @if($bahans->count() > 0)
                <tr class="grand-total-row">
                    <td colspan="3" class="text-right" style="text-transform: uppercase;">Total Akumulasi Kuantitas:</td>
                    <td class="text-right">{{ number_format($totalAwal, 0, ',', '.') }}</td>
                    <td class="text-right" style="color: #0284c7;">+ {{ number_format($totalMasuk, 0, ',', '.') }}</td>
                    <td class="text-right" style="color: #dc2626;">- {{ number_format($totalProduksi, 0, ',', '.') }}</td>
                    <td class="text-right" style="color: #2d6a4f;">{{ number_format($totalAkhir, 0, ',', '.') }}</td>
                    <td></td>
                </tr>
            @endif
        </tbody>
    </table>

    <table class="footer-table">
        <tr>
            <td>
                <div class="signature-section-left">
                    <p>Dibuat Oleh,</p>
                    <p class="signature-name">{{ $petugas }}</p>
                    <p style="font-size: 9px; color: #64748b; margin-top: 2px;">Staf Gudang & Logistik</p>
                </div>
            </td>
            <td>
                <div class="signature-section-right">
                    <p>Mengetahui,</p>
                    <p class="signature-name">Kepala Bagian Gudang</p>
                    <p style="font-size: 9px; color: #64748b; margin-top: 2px;">PT. Damarindo Reka Kimia</p>
                </div>
            </td>
        </tr>
    </table>

</body>
</html>
