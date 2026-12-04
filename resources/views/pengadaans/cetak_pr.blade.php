<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Permintaan Pembelian - {{ $pengadaan->kode_pengadaan }}</title>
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
            background-color: #27ae60;
            color: #ffffff;
            padding: 8px 10px;
            font-weight: bold;
            text-align: left;
            border: 1px solid #27ae60;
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
        .grand-total-row td {
            font-weight: bold;
            background-color: #eaeaea !important;
            border-top: 2px solid #27ae60;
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
                <p class="title">Permintaan Pembelian</p>
            </td>
        </tr>
    </table>

    <hr style="border: 1px solid #2c3e50; margin-top: -10px; margin-bottom: 20px;">

    <table class="info-table">
        <tr>
            <td class="info-label">No. Pengadaan:</td>
            <td class="info-value"><strong>{{ $pengadaan->kode_pengadaan }}</strong></td>
            <td class="info-label">Supplier:</td>
            <td class="info-value">{{ $pengadaan->supplier->nama_supplier ?? '-' }}</td>
        </tr>
        <tr>
            <td class="info-label">Tgl. Pengajuan:</td>
            <td class="info-value">{{ \Carbon\Carbon::parse($pengadaan->tanggal_pengajuan)->format('d/m/Y') }}</td>
            <td class="info-label">Staf Pembuat:</td>
            <td class="info-value">{{ $pengadaan->user->name ?? 'Ahmad Sober' }}</td>
        </tr>
        <tr>
            <td class="info-label">Status Dokumen:</td>
            <td class="info-value" style="color: #27ae60; font-weight: bold;">PERMINTAAN DITERBITKAN</td>
            <td class="info-label">Status Kepala Gudang:</td>
            <td class="info-value">{{ $pengadaan->status_manajer ?? 'Menunggu' }}</td>
        </tr>
    </table>

    <h3 style="color: #2c3e50; margin-bottom: 10px; font-size: 12px;">Daftar Bahan Baku Yang Dipesan:</h3>
    <table class="content-table">
        <thead>
            <tr>
                <th class="text-center" style="width: 5%;">No</th>
                <th>Nama Bahan Baku</th>
                <th class="text-right" style="width: 18%;">Harga</th>
                <th class="text-right" style="width: 15%;">Jumlah Permintaan</th>
                <th style="width: 12%;">Satuan</th>
                <th class="text-right" style="width: 20%;">Subtotal</th>
            </tr>
        </thead>
        <tbody>
            @php $grandTotal = 0; @endphp
            @forelse($pengadaan->details as $index => $detail)
                @php
                    $harga = $detail->harga_satuan_pengadaan ?? 0;
                    $qty = $detail->qty_permintaan ?? 0;
                    $subtotal = $harga * $qty;
                    $grandTotal += $subtotal;
                @endphp
                <tr>
                    <td class="text-center">{{ $index + 1 }}</td>
                    <td><strong>{{ $detail->bahan->nama_bahan ?? '-' }}</strong></td>
                    <td class="text-right">Rp {{ number_format($harga, 0, ',', '.') }}</td>
                    <td class="text-right">{{ number_format($qty, 0, ',', '.') }}</td>
                    <td>{{ $detail->bahan->satuan_bahan ?? '-' }}</td>
                    <td class="text-right"><strong>Rp {{ number_format($subtotal, 0, ',', '.') }}</strong></td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="text-center" style="color: #999;">Tidak ada item bahan baku dalam pengadaan ini.</td>
                </tr>
            @endforelse
            
            @if($pengadaan->details->count() > 0)
                <tr class="grand-total-row">
                    <td colspan="5" class="text-right" style="text-transform: uppercase;">Total Keseluruhan:</td>
                    <td class="text-right" style="color: #27ae60;">Rp {{ number_format($grandTotal, 0, ',', '.') }}</td>
                </tr>
            @endif
        </tbody>
    </table>

    <table class="footer-table">
        <tr>
            <td>
                <p>Diajukan Oleh,</p>
                <p class="signature-name" style="margin: 0;">{{ $pengadaan->user->name ?? 'Ahmad Sober' }}</p>
                <p style="font-size: 10px; color: #7f8c8d; margin-top: 3px;">Staf Gudang/Inventaris</p>
            </td>
        </tr>
    </table>
    

</body>
</html>