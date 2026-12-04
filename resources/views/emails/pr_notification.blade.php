<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Permintaan Pembelian Resmi</title>
</head>
<body style="margin: 0; padding: 0; background-color: #f4f6f9; font-family: 'Segoe UI', Helvetica, Arial, sans-serif; -webkit-font-smoothing: antialiased;">

    <table width="100%" border="0" cellspacing="0" cellpadding="0" style="background-color: #f4f6f9; padding: 30px 0;">
        <tr>
            <td align="center">
                <!-- Main Container Card -->
                <table width="650" border="0" cellspacing="0" cellpadding="0" style="background-color: #ffffff; border-radius: 8px; overflow: hidden; box-shadow: 0 4px 10px rgba(0,0,0,0.05); border: 1px solid #e1e8ed;">
                    
                    <!-- KOP SURAT SECTION -->
                    <tr>
                        <td style="padding: 30px 40px 15px 40px;">
                            <table width="100%" border="0" cellspacing="0" cellpadding="0">
                                <tr>
                                    <!-- Info Perusahaan (Kiri) -->
                                    <td width="55%" style="vertical-align: top;">
                                        <h2 style="margin: 0; font-size: 18px; color: #111827; font-weight: 700; letter-spacing: 0.5px;">PT. Damarindo Reka Kimia</h2>
                                        <p style="margin: 5px 0 0 0; font-size: 11px; color: #64748b; line-height: 1.4; text-transform: uppercase;">
                                            JLN. RAYA IBU TIEN SOEHARTO KM 9, INDRAMAYU
                                        </p>
                                        <p style="margin: 2px 0 0 0; font-size: 11px; color: #64748b;">
                                            0856-1005-842
                                        </p>
                                    </td>
                                    <!-- Judul Dokumen (Kanan) -->
                                    <td width="45%" style="text-align: right; vertical-align: top;">
                                        <h1 style="margin: 0; font-size: 20px; color: #111827; font-weight: 700; letter-spacing: 1px; text-transform: uppercase;">
                                            Permintaan Pembelian
                                        </h1>
                                    </td>
                                </tr>
                            </table>
                        </td>
                    </tr>

                    <!-- Garis Pembatas Kop Surat -->
                    <tr>
                        <td style="padding: 0 40px;">
                            <div style="border-bottom: 3px solid #111827; height: 1px;"></div>
                        </td>
                    </tr>

                    <!-- EMAIL BODY CONTENT -->
                    <tr>
                        <td style="padding: 30px 40px 40px 40px;">
                            <p style="margin: 0 0 20px 0; font-size: 15px; color: #334155; line-height: 1.6;">
                                Halo <strong>{{ $pengadaan->supplier->nama_supplier }}</strong>,
                            </p>
                            
                            <p style="margin: 0 0 16px 0; font-size: 15px; color: #334155; line-height: 1.6;">
                                Berikut kami lampirkan dokumen resmi <strong>Permintaan Pembelian</strong> dengan nomor dokumen:
                            </p>

                            <!-- Badge Nomor PR -->
                            <div style="margin: 20px 0; padding: 12px 20px; background-color: #f0fdf4; border-left: 4px solid #16a34a; border-radius: 4px;">
                                <span style="font-size: 16px; font-family: 'Courier New', Courier, monospace; color: #15803d; font-weight: bold;">
                                    {{ $pengadaan->kode_pengadaan }}
                                </span>
                            </div>

                            <p style="margin: 0 0 30px 0; font-size: 14px; color: #64748b; line-height: 1.6;">
                                Mohon segera diperiksa lampiran file PDF pada email ini dan lakukan konfirmasi kesiapan jumlah stok fisik barang Anda melalui WhatsApp staff kami.
                            </p>

                            <div style="border-top: 1px solid #e2e8f0; margin-top: 30px; padding-top: 20px;">
                                <p style="margin: 0; font-size: 14px; color: #64748b;">Hormat kami,</p>
                                <p style="margin: 5px 0 0 0; font-size: 15px; color: #111827; font-weight: bold;">PT. Damarindo Reka Kimia</p>
                            </div>
                        </td>
                    </tr>

                    <!-- FOOTER -->
                    <tr>
                        <td style="background-color: #f8fafc; padding: 15px 40px; border-top: 1px solid #e2e8f0; text-align: center;">
                            <p style="margin: 0; font-size: 11px; color: #94a3b8;">
                                Email ini dikirim secara otomatis oleh Sistem Pengadaan PT. Damarindo Reka Kimia.
                            </p>
                        </td>
                    </tr>

                </table>
            </td>
        </tr>
    </table>

</body>
</html>