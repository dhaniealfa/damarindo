<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Rekapitulasi Barang Masuk - PT Damarindo Reka Kimia</title>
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
                <p class="title">Rekapitulasi Barang Masuk</p>
                <p style="font-size: 9.5px; color: #64748b; margin: 3px 0 0 0;">Laporan Logistik Masuk Terfilter</p>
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
            <td class="info-value"><strong>{{ $dataMasuk->count() }} Data</strong></td>
            <td class="info-label">Petugas Logistik:</td>
            <td class="info-value">{{ $petugas }}</td>
        </tr>
    </table>

    <table class="content-table">
        <thead>
            <tr>
                <th class="text-center" style="width: 4%;">No</th>
                <th style="width: 13%;">Kode Pesanan</th>
                <th style="width: 16%;">Supplier</th>
                <th style="width: 22%;">Rincian Item Masuk</th>
                <th class="text-right" style="width: 13%;">Total Nilai Pesanan</th>
                <th class="text-center" style="width: 10%;">Tgl Terima</th>
                <th style="width: 11%;">Penerima</th>
                <th class="text-center" style="width: 11%;">Status Logistik</th>
            </tr>
        </thead>
        <tbody>
            @php $grandTotalAll = 0; @endphp
            @forelse($dataMasuk as $index => $item)
                @php
                    $totalHarga = 0;
                    foreach($item->details as $d) {
                        $qty = $d->qty_konfirmasi ?? $d->qty_permintaan;
                        $totalHarga += ($d->harga_satuan_pengadaan * $qty);
                    }
                    $grandTotalAll += $totalHarga;
                @endphp
                <tr>
                    <td class="text-center">{{ $index + 1 }}</td>
                    <td><strong>{{ $item->kode_pengadaan }}</strong></td>
                    <td>{{ $item->supplier->nama_supplier ?? '-' }}</td>
                    <td>
                        @foreach($item->details as $det)
                            • {{ $det->bahan->nama_bahan ?? '-' }} ({{ number_format($det->qty_konfirmasi ?? $det->qty_permintaan, 0, ',', '.') }} {{ $det->bahan->satuan_bahan ?? '' }})<br>
                        @endforeach
                    </td>
                    <td class="text-right fw-bold">Rp {{ number_format($totalHarga, 0, ',', '.') }}</td>
                    <td class="text-center">
                        {{ $item->barangMasuk ? \Carbon\Carbon::parse($item->barangMasuk->tanggal_terima)->format('d/m/Y') : '-' }}
                    </td>
                    <td>{{ $item->barangMasuk->penerima ?? '-' }}</td>
                    <td class="text-center">
                        @if($item->barangMasuk)
                            Sudah Diterima
                        @else
                            Menunggu Datang
                        @endif
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="8" class="text-center" style="color: #94a3b8; padding: 15px 0;">
                        Tidak ada data barang masuk yang sesuai dengan filter yang dipilih.
                    </td>
                </tr>
            @endforelse
            @if($dataMasuk->count() > 0)
                <tr class="grand-total-row">
                    <td colspan="4" class="text-right" style="text-transform: uppercase;">Total Nilai Keseluruhan:</td>
                    <td class="text-right" style="color: #2d6a4f;">Rp {{ number_format($grandTotalAll, 0, ',', '.') }}</td>
                    <td colspan="3"></td>
                </tr>
            @endif
        </tbody>
    </table>

    <table class="footer-table">
        <tr>
            <td>
                <div class="signature-section-left">
                    <p>Diterima & Diperiksa Oleh,</p>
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
