<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan {{ ucfirst(str_replace('_', ' ', $jenis)) }} - PT Damarindo Reka Kimia</title>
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
            font-size: 16px;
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
                <p class="title">
                    @if($jenis == 'pengadaan') Laporan Pengadaan @elseif($jenis == 'barang_masuk') Laporan Barang Masuk @elseif($jenis == 'produksi') Laporan Produksi @elseif($jenis == 'pengeluaran') Laporan Pengeluaran Barang Jadi @else Laporan Mutasi Stok @endif
                </p>
                <p style="font-size: 11px; margin: 5px 0 0 0; color: #7f8c8d;">
                    @if($jenis == 'stok') Bahan Baku (Real-time) @else Aktivitas Terpilih @endif
                </p>
            </td>
        </tr>
    </table>

    <hr style="border: 1px solid #2c3e50; margin-top: -10px; margin-bottom: 20px;">

    <table class="info-table">
        <tr>
            <td class="info-label">Jenis Laporan</td>
            <td class="info-value">
                <strong>
                    @if($jenis == 'pengadaan') Pengadaan Bahan Baku
                    @elseif($jenis == 'barang_masuk') Logistik Barang Masuk
                    @elseif($jenis == 'produksi') Aktivitas Produksi (Keluar)
                    @elseif($jenis == 'pengeluaran') Pengeluaran Barang Jadi (Keluar)
                    @else Stok Bahan Baku (Mutasi) @endif
                </strong>
            </td>
            <td class="info-label">Periode Cetak</td>
            <td class="info-value">
                {{ \Carbon\Carbon::parse($dariTanggal)->format('d/m/Y') }} s/d {{ \Carbon\Carbon::parse($sampaiTanggal)->format('d/m/Y') }}
            </td>
        </tr>
        <tr>
            <td class="info-label">Tgl. Unduh Laporan</td>
            <td class="info-value">{{ \Carbon\Carbon::now()->timezone('Asia/Jakarta')->format('d/m/Y H:i') }} WIB</td>
            <td class="info-label">Petugas</td>
            <td class="info-value">{{ auth()->user()->name ?? 'Staf Gudang' }}</td>
        </tr>
    </table>

    <h3 style="color: #2c3e50; margin-bottom: 10px; font-size: 12px;">Data Transaksi Detail Laporan:</h3>
    
    <table class="content-table">
        {{-- ==================== 1. STRUKTUR LAPORAN PENGADAAN ==================== --}}
        @if($jenis == 'pengadaan')
            <thead>
                <tr>
                    <th class="text-center" style="width: 4%;">No</th>
                    <th style="width: 12%;">Kode Pengadaan</th>
                    <th class="text-center" style="width: 8%;">Tanggal</th>
                    <th style="width: 14%;">Supplier</th>
                    <th style="width: 15%;">Nama Bahan</th>
                    <th class="text-center" style="width: 6%;">Satuan</th>
                    <th class="text-right" style="width: 10%;">Harga Satuan</th>
                    <th class="text-right" style="width: 7%;">Qty Minta</th>
                    <th class="text-right" style="width: 7%;">Qty Konf</th>
                    <th class="text-right" style="width: 11%;">Subtotal</th>
                    <th class="text-center" style="width: 6%;">Status</th>
                </tr>
            </thead>
            <tbody>
                @php $grandTotal = 0; @endphp
                @forelse($data->groupBy('kode_pengadaan') as $kodePengadaan => $items)
                    <tr>
                        <td class="text-center">{{ $loop->iteration }}</td>
                        <td><strong>{{ $kodePengadaan }}</strong></td>
                        <td class="text-center">{{ \Carbon\Carbon::parse($items->first()->tanggal_pengajuan)->format('d/m/Y') }}</td>
                        <td>{{ $items->first()->nama_supplier ?? '-' }}</td>
                        <td>
                            @foreach($items as $item)
                                • {{ $item->nama_bahan }}<br>
                            @endforeach
                        </td>
                        <td class="text-center">
                            @foreach($items as $item)
                                {{ $item->satuan_bahan ?? '-' }}<br>
                            @endforeach
                        </td>
                        <td class="text-right">
                            @foreach($items as $item)
                                Rp {{ number_format($item->harga_satuan_pengadaan ?? 0, 0, ',', '.') }}<br>
                            @endforeach
                        </td>
                        <td class="text-right">
                            @foreach($items as $item)
                                {{ number_format($item->qty_permintaan, 0, ',', '.') }}<br>
                            @endforeach
                        </td>
                        <td class="text-right">
                            @foreach($items as $item)
                                {{ number_format($item->qty_konfirmasi ?? 0, 0, ',', '.') }}<br>
                            @endforeach
                        </td>
                        <td class="text-right">
                            @foreach($items as $item)
                                @php
                                    $qtyEffective = ($item->qty_konfirmasi > 0) ? $item->qty_konfirmasi : $item->qty_permintaan;
                                    $subtotalItem = $qtyEffective * ($item->harga_satuan_pengadaan ?? 0);
                                    $grandTotal += $subtotalItem;
                                @endphp
                                Rp {{ number_format($subtotalItem, 0, ',', '.') }}<br>
                            @endforeach
                        </td>
                        <td class="text-center">{{ $items->first()->status_pengadaan }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="11" class="text-center" style="color: #999; padding: 20px 0;">
                            Tidak ada data pengadaan pada rentang tanggal ini.
                        </td>
                    </tr>
                @endforelse
            </tbody>
            @if($data->isNotEmpty())
                <tfoot>
                    <tr style="background-color: #f2f2f2; font-weight: bold;">
                        <td colspan="9" class="text-right" style="padding: 8px 10px; border: 1px solid #e0e0e0;">TOTAL PEMBELIAN:</td>
                        <td class="text-right" style="padding: 8px 10px; border: 1px solid #e0e0e0; color: #27ae60;">
                            Rp {{ number_format($grandTotal, 0, ',', '.') }}
                        </td>
                        <td style="border: 1px solid #e0e0e0;"></td>
                    </tr>
                </tfoot>
            @endif

       {{-- ==================== 2. STRUKTUR LAPORAN BARANG MASUK ==================== --}}
@elseif($jenis == 'barang_masuk')
    <thead>
        <tr>
            <th class="text-center" style="width: 5%;">No</th>
            <th style="width: 10%;">Tgl Terima</th>
            <th style="width: 12%;">Kode Pengadaan</th>
            <th style="width: 18%;">Nama Bahan</th>
            <th class="text-right" style="width: 8%;">Qty</th>
            <th style="width: 15%;">Invoice</th>
            <th style="width: 12%;">Bukti Barang</th>
            <th style="width: 12%;">Catatan</th>
            <th style="width: 8%;">Penerima</th>
        </tr>
    </thead>
    <tbody>
        @forelse($data->groupBy('invoice') as $invoice => $items)
            <tr>
                <td class="text-center">{{ $loop->iteration }}</td>
                <td>{{ \Carbon\Carbon::parse($items->first()->tanggal_terima)->format('d/m/Y') }}</td>
                <td>{{ $items->first()->kode_pengadaan }}</td>
                <td>
                    @foreach($items as $item)
                        • {{ $item->nama_bahan }}<br>
                    @endforeach
                </td>
                <td class="text-right">
                    @foreach($items as $item)
                        {{ number_format($item->qty_konfirmasi, 0, ',', '.') }}<br>
                    @endforeach
                </td>
                
                {{-- KOLOM INVOICE: Dibikin Link Aktif yang Bisa Diklik --}}
                <td>
                    @if($invoice)
                        @php
                            // Mengambil nama file asli dari path (misal: INV-1783490850.pdf)
                            $namaFileInvoice = basename($invoice);
                            
                            // Karena file ada di storage/app/private/public/invoice, 
                            // pastikan route atau symlink public/storage/invoice/ lu mengarah kesini.
                            // Kita pakai url() supaya link-nya bisa diklik di browser/PDF reader
                            $linkInvoice = url('storage/invoice/' . $namaFileInvoice);
                        @endphp
                        
                        <a href="{{ $linkInvoice }}" target="_blank" style="color: #c0392b; text-decoration: none; font-weight: bold;">
                            📄 Lihat Invoice
                        </a>
                        <br>
                        <small style="font-size: 9px; color: #7f8c8d; display: block; word-break: break-all;">
                            {{ $namaFileInvoice }}
                        </small>
                    @else
                        -
                    @endif
                </td>

                {{-- KOLOM BUKTI BARANG: Menggunakan storage_path() agar langsung terbaca dari folder private --}}
                <td class="text-center">
                    @if($items->first()->bukti_barang)
                        @php
                            $bukti = $items->first()->bukti_barang;
                            $namaFileBukti = basename($bukti);
                            
                            // Menembak langsung path absolut lokal Windows agar Dompdf tidak diblokir permission
                            $absolutePathBukti = storage_path('app/private/public/bukti/' . $namaFileBukti);
                        @endphp

                        @if(file_exists($absolutePathBukti))
                            <img src="{{ $absolutePathBukti }}" style="max-width: 65px; max-height: 65px; border: 1px solid #ddd; padding: 2px;">
                        @else
                            <small style="color: #7f8c8d; font-size: 9px;">File tidak ditemukan</small>
                        @endif
                    @else
                        -
                    @endif
                </td>

                <td>{{ $items->first()->catatan ?? '-' }}</td>
                <td>{{ $items->first()->penerima }}</td>
            </tr>
        @empty
            <tr>
                <td colspan="9" class="text-center" style="color: #999; padding: 20px 0;">Tidak ada data barang masuk.</td>
            </tr>
        @endforelse
    </tbody>

    {{-- ==================== 3. STRUKTUR LAPORAN PRODUKSI (DIPERBAIKI GROUPING) ==================== --}}
    @elseif($jenis == 'produksi')
        <thead>
            <tr>
                <th class="text-center" style="width: 5%;">No</th>
                <th style="width: 15%;">Kode Produksi</th>
                <th style="width: 10%;">Tanggal</th>
                <th style="width: 15%;">Hasil Produksi</th>
                <th style="width: 20%;">Bahan Digunakan</th>
                <th class="text-right" style="width: 10%;">Qty Keluar</th>
                <th style="width: 15%;">Catatan</th>
            </tr>
        </thead>
        <tbody>
            @forelse($data->groupBy('kode_produksi') as $kodeProduksi => $items)
                <tr>
                    <td class="text-center">{{ $loop->iteration }}</td>
                    <td><strong>{{ $kodeProduksi }}</strong></td>
                    <td>{{ \Carbon\Carbon::parse($items->first()->tanggal_produksi)->format('d/m/Y') }}</td>
                    <td>{{ \App\Models\ProdukJadi::formatCleanNumber($items->first()->hasil_produksi) }} {{ $items->first()->satuan_produk ?? '' }}</td>
                    <td>
                        @foreach($items as $item)
                            • {{ $item->nama_bahan }}<br>
                        @endforeach
                    </td>
                    <td class="text-right">
                        @foreach($items as $item)
                            {{ \App\Models\ProdukJadi::formatCleanNumber($item->qty_dipakai) }} {{ $item->satuan_bahan ?? '' }}<br>
                        @endforeach
                    </td>
                    <td>
                        @foreach($items as $item)
                            {{ $item->catatan ?? '-' }}<br>
                        @endforeach
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" class="text-center" style="color: #999; padding: 20px 0;">Tidak ada data aktivitas produksi.</td>
                </tr>
            @endforelse
        </tbody>

        {{-- ==================== 4. STRUKTUR LAPORAN MUTASI STOK ==================== --}}
        @elseif($jenis == 'stok')
            <thead>
                <tr>
                    <th class="text-center" style="width: 5%;">No</th>
                    <th>Nama Bahan Baku</th>
                    <th class="text-right" style="width: 15%;">Stok Awal</th>
                    <th class="text-right" style="width: 15%;">Total Masuk</th>
                    <th class="text-right" style="width: 15%;">Total Keluar</th>
                    <th class="text-right" style="width: 15%;">Stok Akhir</th>
                    <th class="text-center" style="width: 12%;">Satuan</th>
                </tr>
            </thead>
            <tbody>
                @forelse($data as $index => $bahan)
                    <tr>
                        <td class="text-center">{{ $index + 1 }}</td>
                        <td><strong>{{ $bahan->nama_bahan ?? '-' }}</strong></td>
                        <td class="text-right">{{ number_format($bahan->stok_awal ?? 0, 0, ',', '.') }}</td>
                        <td class="text-right" style="color: #27ae60;">+{{ number_format($bahan->barang_masuk ?? 0, 0, ',', '.') }}</td>
                        <td class="text-right" style="color: #c0392b;">-{{ number_format($bahan->produksi ?? 0, 0, ',', '.') }}</td>
                        <td class="text-right" style="font-weight: bold; background-color: #f5f5f5;">
                            {{ number_format($bahan->stok_akhir ?? 0, 0, ',', '.') }}
                        </td>
                        <td class="text-center" style="color: #666;">{{ $bahan->satuan_bahan ?? '-' }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center" style="color: #999; padding: 20px 0;">
                            Tidak ada data sirkulasi mutasi stok pada rentang tanggal ini.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        @elseif($jenis == 'stok_barang_jadi')
            <thead>
                <tr>
                    <th class="text-center" style="width: 5%;">No</th>
                    <th style="width: 25%;">Nama Barang Jadi</th>
                    <th class="text-center" style="width: 20%;">Satuan (Konversi)</th>
                    <th class="text-right" style="width: 16%;">Masuk (Produksi)</th>
                    <th class="text-right" style="width: 16%;">Keluar (Pengeluaran)</th>
                    <th class="text-right" style="width: 18%;">Stok Akhir</th>
                </tr>
            </thead>
            <tbody>
                @forelse($data as $index => $produk)
                    <tr>
                        <td class="text-center">{{ $index + 1 }}</td>
                        <td><strong>{{ $produk->nama_produk ?? '-' }}</strong></td>
                        <td class="text-center" style="color: #444;">{{ $produk->satuan ?? '-' }} ({{ \App\Models\ProdukJadi::formatCleanNumber($produk->konversi_kg) }} Kg)</td>
                        <td class="text-right" style="color: #27ae60;">+{{ \App\Models\ProdukJadi::formatCleanNumber($produk->produksi) }} ({{ \App\Models\ProdukJadi::formatCleanNumber($produk->produksi_kg) }} Kg)</td>
                        <td class="text-right" style="color: #c0392b;">-{{ \App\Models\ProdukJadi::formatCleanNumber($produk->pengeluaran) }} ({{ \App\Models\ProdukJadi::formatCleanNumber($produk->pengeluaran_kg) }} Kg)</td>
                        <td class="text-right" style="font-weight: bold; background-color: #f5f5f5;">
                            {{ \App\Models\ProdukJadi::formatCleanNumber($produk->stok_akhir) }} ({{ \App\Models\ProdukJadi::formatCleanNumber($produk->stok_akhir_kg) }} Kg)
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center" style="color: #999; padding: 20px 0;">
                            Tidak ada data mutasi stok barang jadi pada rentang tanggal ini.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        @elseif($jenis == 'pengeluaran')
            <thead>
                <tr>
                    <th class="text-center" style="width: 4%;">No</th>
                    <th style="width: 14%;">No. Faktur</th>
                    <th class="text-center" style="width: 9%;">Tgl Keluar</th>
                    <th style="width: 16%;">Klien / Konsumen</th>
                    <th style="width: 15%;">Produk Jadi</th>
                    <th class="text-right" style="width: 7%;">Qty</th>
                    <th class="text-center" style="width: 6%;">Satuan</th>
                    <th class="text-right" style="width: 14%;">Harga Satuan</th>
                    <th class="text-right" style="width: 15%;">Total Harga</th>
                </tr>
            </thead>
            <tbody>
                @php
                    $totalQtyKeluar = 0;
                    $grandTotalHarga = 0;
                @endphp
                @forelse($data as $index => $row)
                    @php
                        $hargaSatuan = (float)($row->harga_satuan ?? $row->produk_harga_satuan ?? 0);
                        $totalHarga = (float)($row->total_harga ?? ($row->qty_keluar * $hargaSatuan));
                        $totalQtyKeluar += (float)$row->qty_keluar;
                        $grandTotalHarga += $totalHarga;
                    @endphp
                    <tr>
                        <td class="text-center">{{ $index + 1 }}</td>
                        <td><strong>{{ $row->no_faktur_penjualan }}</strong></td>
                        <td class="text-center">{{ \Carbon\Carbon::parse($row->tanggal_keluar)->format('d/m/Y') }}</td>
                        <td>{{ $row->nama_client }}</td>
                        <td>{{ $row->nama_produk_jadi }}</td>
                        <td class="text-right">{{ number_format($row->qty_keluar, 0, ',', '.') }}</td>
                        <td class="text-center">{{ $row->satuan }}</td>
                        <td class="text-right">Rp {{ number_format($hargaSatuan, 0, ',', '.') }}</td>
                        <td class="text-right">Rp {{ number_format($totalHarga, 0, ',', '.') }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="9" class="text-center" style="color: #999; padding: 20px 0;">
                            Tidak ada data pengeluaran barang jadi pada rentang tanggal ini.
                        </td>
                    </tr>
                @endforelse
            </tbody>
            @if($data->isNotEmpty())
                <tfoot>
                    <tr style="background-color: #f2f2f2; font-weight: bold;">
                        <td colspan="5" class="text-right" style="padding: 8px 10px; border: 1px solid #e0e0e0;">GRAND TOTAL:</td>
                        <td class="text-right" style="padding: 8px 10px; border: 1px solid #e0e0e0;">{{ number_format($totalQtyKeluar, 0, ',', '.') }}</td>
                        <td style="border: 1px solid #e0e0e0;"></td>
                        <td style="border: 1px solid #e0e0e0;"></td>
                        <td class="text-right" style="padding: 8px 10px; border: 1px solid #e0e0e0; color: #27ae60;">
                            Rp {{ number_format($grandTotalHarga, 0, ',', '.') }}
                        </td>
                    </tr>
                </tfoot>
            @endif
        @endif
    </table>

    <table class="footer-table">
        <tr>
            <td>
                <p>Dicetak Oleh,</p>
                <p class="signature-name" style="margin: 0;">{{ auth()->user()->name ?? 'Staf' }}</p>
                <p style="font-size: 10px; color: #7f8c8d; margin-top: 3px;">{{ auth()->user()->role_label ?? 'Staf' }}</p>
            </td>
        </tr>
    </table>

</body>
</html>