<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Faktur Penjualan - {{ $pengeluaran->no_faktur_penjualan }}</title>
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
            background-color: #16a085; /* Tema aksen Teal/Hijau Faktur Penjualan */
            color: #ffffff;
            padding: 8px 10px;
            font-weight: bold;
            text-align: left;
            border: 1px solid #16a085;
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
        .footer-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 40px;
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
                <p class="title">Faktur Penjualan (Invoice)</p>
            </td>
        </tr>
    </table>

    <hr style="border: 1px solid #2c3e50; margin-top: -10px; margin-bottom: 20px;">

    <table class="info-table">
        <tr>
            <td class="info-label">No. Faktur:</td>
            <td class="info-value"><strong>{{ $pengeluaran->no_faktur_penjualan }}</strong></td>
            <td class="info-label">Klien / Konsumen:</td>
            <td class="info-value"><strong>{{ $pengeluaran->nama_client }}</strong></td>
        </tr>
        <tr>
            <td class="info-label">Tgl. Keluar / Pesanan:</td>
            <td class="info-value">{{ \Carbon\Carbon::parse($pengeluaran->tanggal_keluar)->format('d/m/Y') }}</td>
            <td class="info-label">Petugas Gudang:</td>
            <td class="info-value">{{ $pengeluaran->petugas ?? 'Petugas Gudang' }}</td>
        </tr>
        <tr>
            <td class="info-label">Status Transaksi:</td>
            <td class="info-value" style="color: #16a085; font-weight: bold;">{{ strtoupper($pengeluaran->status) }}</td>
            <td class="info-label">Metode Pengiriman:</td>
            <td class="info-value"><strong>{{ $pengeluaran->metode_pengiriman ?? 'Pengiriman Internal (Tim Logistik Damarindo)' }}</strong></td>
        </tr>
    </table>

    <h3 style="color: #2c3e50; margin-bottom: 10px; font-size: 12px;">Daftar Item Barang Jadi yang Dikirim:</h3>
    <table class="content-table">
        <thead>
            <tr>
                <th class="text-center" style="width: 5%;">No</th>
                <th style="width: 35%;">Nama Barang Jadi</th>
                <th class="text-center" style="width: 10%;">Satuan</th>
                <th class="text-right" style="width: 12%;">Qty</th>
                <th class="text-right" style="width: 18%;">Harga Satuan</th>
                <th class="text-right" style="width: 20%;">Total Harga</th>
            </tr>
        </thead>
        <tbody>
            @php
                $hargaSatuan = $pengeluaran->harga_satuan ?? $pengeluaran->produkJadi->harga_jual ?? 0;
                $totalHarga = $pengeluaran->total_harga ?? ($pengeluaran->qty_keluar * $hargaSatuan);
            @endphp
            <tr>
                <td class="text-center">1</td>
                <td><strong>{{ $produk->nama_produk ?? $pengeluaran->produkJadi->nama_produk ?? '-' }}</strong></td>
                <td class="text-center">{{ $pengeluaran->satuan }}</td>
                <td class="text-right"><strong>{{ number_format($pengeluaran->qty_keluar, 0, ',', '.') }}</strong></td>
                <td class="text-right">Rp {{ number_format($hargaSatuan, 0, ',', '.') }}</td>
                <td class="text-right"><strong>Rp {{ number_format($totalHarga, 0, ',', '.') }}</strong></td>
            </tr>
        </tbody>
        <tfoot>
            <tr>
                <td colspan="5" class="text-right" style="font-weight: bold; background-color: #fafafa;">TOTAL PEMBAYARAN:</td>
                <td class="text-right" style="font-weight: bold; color: #16a085; background-color: #fafafa; font-size: 12px;">
                    Rp {{ number_format($totalHarga, 0, ',', '.') }}
                </td>
            </tr>
        </tfoot>
    </table>

    <table class="footer-table">
        <tr>
            <td>
                <div class="signature-section-left">
                    <p>Penerima / Klien,</p>
                    <p class="signature-name">{{ $pengeluaran->nama_client }}</p>
                    <p style="font-size: 10px; color: #7f8c8d; margin-top: 3px;">Penerima Barang</p>
                </div>
            </td>
            <td>
                <div class="signature-section-right">
                    <p>Hormat Kami,</p>
                    <p class="signature-name">{{ $pengeluaran->petugas ?? 'Petugas Gudang' }}</p>
                    <p style="font-size: 10px; color: #7f8c8d; margin-top: 3px;">Bagian Logistik & Gudang</p>
                </div>
            </td>
        </tr>
    </table>

</body>
</html>