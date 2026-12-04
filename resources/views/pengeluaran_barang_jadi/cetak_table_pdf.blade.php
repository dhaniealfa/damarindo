<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Rekapitulasi Pengeluaran Barang Jadi - PT Damarindo Reka Kimia</title>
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
                <p class="title">Rekapitulasi Pengeluaran</p>
                <p style="font-size: 9.5px; color: #64748b; margin: 3px 0 0 0;">Laporan Distribusi Barang Jadi Terfilter</p>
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
                    Semua Data (Tanpa Filter Tambahan)
                @endif
            </td>
            <td class="info-label">Waktu Cetak:</td>
            <td class="info-value">{{ $tanggalCetak }}</td>
        </tr>
        <tr>
            <td class="info-label">Total Data Ditemukan:</td>
            <td class="info-value"><strong>{{ $pengeluarans->count() }} Data</strong></td>
            <td class="info-label">Petugas Gudang:</td>
            <td class="info-value">{{ $petugas }}</td>
        </tr>
    </table>

    <table class="content-table">
        <thead>
            <tr>
                <th class="text-center" style="width: 4%;">No</th>
                <th style="width: 14%;">No Faktur</th>
                <th class="text-center" style="width: 10%;">Tgl Keluar</th>
                <th style="width: 18%;">Nama Client / Tujuan</th>
                <th style="width: 20%;">Produk Jadi</th>
                <th class="text-right" style="width: 11%;">Qty Keluar</th>
                <th style="width: 11%;">Ekspedisi</th>
                <th class="text-center" style="width: 12%;">Status</th>
            </tr>
        </thead>
        <tbody>
            @php $totalQtyKeluarAll = 0; @endphp
            @forelse($pengeluarans as $index => $item)
                @php
                    $totalQtyKeluarAll += $item->qty_keluar;
                @endphp
                <tr>
                    <td class="text-center">{{ $index + 1 }}</td>
                    <td><strong>{{ $item->no_faktur_penjualan }}</strong></td>
                    <td class="text-center">{{ \Carbon\Carbon::parse($item->tanggal_keluar)->format('d/m/Y') }}</td>
                    <td>{{ $item->nama_client }}</td>
                    <td><strong>{{ $item->produkJadi->nama_produk ?? '-' }}</strong></td>
                    <td class="text-right fw-bold" style="color: #2d6a4f;">
                        {{ \App\Models\ProdukJadi::formatCleanNumber($item->qty_keluar) }} {{ $item->produkJadi->satuan ?? '' }}
                    </td>
                    <td>{{ $item->metode_pengiriman ?? '-' }}</td>
                    <td class="text-center">
                        {{ $item->status }}
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="8" class="text-center" style="color: #94a3b8; padding: 15px 0;">
                        Tidak ada data pengeluaran barang jadi yang sesuai dengan filter yang dipilih.
                    </td>
                </tr>
            @endforelse
            @if($pengeluarans->count() > 0)
                <tr class="grand-total-row">
                    <td colspan="5" class="text-right" style="text-transform: uppercase;">Total Kuantitas Keluar:</td>
                    <td class="text-right" style="color: #2d6a4f;">{{ \App\Models\ProdukJadi::formatCleanNumber($totalQtyKeluarAll) }} Unit</td>
                    <td colspan="2"></td>
                </tr>
            @endif
        </tbody>
    </table>

    <table class="footer-table">
        <tr>
            <td>
                <div class="signature-section-left">
                    <p>Petugas Pengeluaran,</p>
                    <p class="signature-name">{{ $petugas }}</p>
                    <p style="font-size: 9px; color: #64748b; margin-top: 2px;">Staf Gudang & Distribusi</p>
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
