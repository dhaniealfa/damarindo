<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Rekapitulasi Produksi Barang Jadi - PT Damarindo Reka Kimia</title>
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
                <p class="title">Rekapitulasi Produksi</p>
                <p style="font-size: 9.5px; color: #64748b; margin: 3px 0 0 0;">Laporan Aktivitas Produksi Terfilter</p>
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
            <td class="info-value"><strong>{{ $produksis->count() }} Data</strong></td>
            <td class="info-label">Petugas Produksi:</td>
            <td class="info-value">{{ $petugas }}</td>
        </tr>
    </table>

    <table class="content-table">
        <thead>
            <tr>
                <th class="text-center" style="width: 4%;">No</th>
                <th style="width: 13%;">Kode Produksi</th>
                <th class="text-center" style="width: 9%;">Tgl Produksi</th>
                <th style="width: 18%;">Produk Jadi</th>
                <th style="width: 22%;">Komposisi Bahan Dipakai</th>
                <th class="text-right" style="width: 12%;">Qty Terpakai</th>
                <th class="text-right" style="width: 11%;">Hasil Jadi</th>
                <th class="text-center" style="width: 11%;">Status</th>
            </tr>
        </thead>
        <tbody>
            @php 
                $totalHasilAll = 0; 
                $totalBahanDipakaiAll = 0;
            @endphp
            @forelse($produksis as $index => $prod)
                @php
                    $qtyDipakai = $prod->details->sum('qty_dipakai');
                    $totalHasilAll += $prod->hasil_produksi;
                    $totalBahanDipakaiAll += $qtyDipakai;
                @endphp
                <tr>
                    <td class="text-center">{{ $index + 1 }}</td>
                    <td><strong>{{ $prod->kode_produksi }}</strong></td>
                    <td class="text-center">{{ \Carbon\Carbon::parse($prod->tanggal_produksi)->format('d/m/Y') }}</td>
                    <td><strong>{{ $prod->produkJadi->nama_produk ?? '-' }}</strong></td>
                    <td>
                        @foreach($prod->details as $det)
                            • {{ $det->bahan->nama_bahan ?? '-' }} ({{ \App\Models\ProdukJadi::formatCleanNumber($det->qty_dipakai) }} Kg)<br>
                        @endforeach
                    </td>
                    <td class="text-right">{{ \App\Models\ProdukJadi::formatCleanNumber($qtyDipakai) }} Kg</td>
                    <td class="text-right fw-bold" style="color: #2d6a4f;">
                        {{ \App\Models\ProdukJadi::formatCleanNumber($prod->hasil_produksi) }} {{ $prod->produkJadi->satuan ?? '' }}
                    </td>
                    <td class="text-center">
                        {{ $prod->status }}
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="8" class="text-center" style="color: #94a3b8; padding: 15px 0;">
                        Tidak ada data produksi yang sesuai dengan filter yang dipilih.
                    </td>
                </tr>
            @endforelse
            @if($produksis->count() > 0)
                <tr class="grand-total-row">
                    <td colspan="5" class="text-right" style="text-transform: uppercase;">Total Akumulasi:</td>
                    <td class="text-right">{{ \App\Models\ProdukJadi::formatCleanNumber($totalBahanDipakaiAll) }} Kg</td>
                    <td class="text-right" style="color: #2d6a4f;">{{ \App\Models\ProdukJadi::formatCleanNumber($totalHasilAll) }} Unit</td>
                    <td></td>
                </tr>
            @endif
        </tbody>
    </table>

    <table class="footer-table">
        <tr>
            <td>
                <div class="signature-section-left">
                    <p>Diajukan Oleh,</p>
                    <p class="signature-name">{{ $petugas }}</p>
                    <p style="font-size: 9px; color: #64748b; margin-top: 2px;">Staf Produksi / Formulasi</p>
                </div>
            </td>
            <td>
                <div class="signature-section-right">
                    <p>Diverifikasi Oleh,</p>
                    <p class="signature-name">Manajer Produksi</p>
                    <p style="font-size: 9px; color: #64748b; margin-top: 2px;">PT. Damarindo Reka Kimia</p>
                </div>
            </td>
        </tr>
    </table>

</body>
</html>
