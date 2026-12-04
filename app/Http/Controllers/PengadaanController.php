<?php

namespace App\Http\Controllers;

use App\Models\Pengadaan;
use App\Models\PengadaanDetail; 
use App\Models\Supplier;
use App\Mail\SendPurchaseRequisition;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;


class PengadaanController extends Controller
{
    /**
     * Menampilkan List Utama Pengadaan
     */
    public function index(Request $request)
    {
        \Illuminate\Support\Facades\Gate::authorize('view-pengadaan');
        $perPage = $request->input('per_page', 10);

        $pengadaans = $this->getFilteredPengadaanQuery($request)
            ->paginate($perPage)
            ->withQueryString();

        $suppliers = Supplier::orderBy('nama_supplier', 'asc')->get();

        return view('pengadaans.index', compact('pengadaans', 'suppliers'));
    }

    /**
     * Cetak Rekap Data Pengadaan Berdasarkan Filter Aktif
     */
    public function cetakData(Request $request)
    {
        \Illuminate\Support\Facades\Gate::authorize('view-pengadaan');

        $pengadaans = $this->getFilteredPengadaanQuery($request)->get();

        \Carbon\Carbon::setLocale('id');
        $filterInfo = [];
        if ($request->filled('date_filter')) {
            $labels = [
                'today' => '1 Hari Terakhir (Hari Ini)',
                '7days' => '7 Hari Terakhir',
                '14days' => '14 Hari Terakhir',
                '30days' => '30 Hari Terakhir'
            ];
            $filterInfo[] = 'Tanggal: ' . ($labels[$request->date_filter] ?? $request->date_filter);
        }
        if ($request->filled('supplier_id')) {
            $sup = Supplier::find($request->supplier_id);
            if ($sup) $filterInfo[] = 'Supplier: ' . $sup->nama_supplier;
        }
        if ($request->filled('status_manajer')) {
            $filterInfo[] = 'Status Kepala Gudang: ' . $request->status_manajer;
        }
        if ($request->filled('status_pengadaan')) {
            $statusMap = [
                'Draft' => 'Draf Permintaan Pembelian',
                'PR Generated' => 'Permintaan Pembelian Diterbitkan',
                'Sent' => 'Terkirim (WA)',
                'Review Manajer' => 'Review Kepala Gudang',
                'Selesai' => 'Selesai (Pesanan Pembelian)',
                'Dibatalkan' => 'Dibatalkan'
            ];
            $filterInfo[] = 'Status Dokumen: ' . ($statusMap[$request->status_pengadaan] ?? $request->status_pengadaan);
        }
        if ($request->filled('search')) {
            $filterInfo[] = 'Kata Kunci: "' . $request->search . '"';
        }

        $pdf = Pdf::loadView('pengadaans.cetak_table_pdf', [
            'pengadaans' => $pengadaans,
            'filterInfo' => $filterInfo,
            'tanggalCetak' => now()->translatedFormat('d F Y H:i') . ' WIB',
            'petugas' => auth()->user()->name ?? 'Petugas'
        ])->setPaper('a4', 'landscape');

        return $pdf->stream('Rekap-Pengadaan-' . date('YmdHis') . '.pdf');
    }

    /**
     * Query Helper Pengadaan dengan Filter Aktif
     */
    private function getFilteredPengadaanQuery(Request $request)
    {
        $search = $request->input('search');
        $dateFilter = $request->input('date_filter');
        $supplierId = $request->input('supplier_id');
        $statusManajer = $request->input('status_manajer');
        $statusPengadaan = $request->input('status_pengadaan');

        return Pengadaan::with(['supplier', 'user', 'details.bahan'])
            ->when($search, function ($query, $search) {
                return $query->where(function($q) use ($search) {
                    $q->where('kode_pengadaan', 'like', "%{$search}%")
                      ->orWhereHas('supplier', function($sq) use ($search) {
                          $sq->where('nama_supplier', 'like', "%{$search}%");
                      });
                });
            })
            ->when($dateFilter, function ($query, $dateFilter) {
                if ($dateFilter === 'today') {
                    return $query->whereDate('tanggal_pengajuan', \Carbon\Carbon::today());
                } elseif ($dateFilter === '7days') {
                    return $query->where('tanggal_pengajuan', '>=', \Carbon\Carbon::now()->subDays(7)->toDateString());
                } elseif ($dateFilter === '14days') {
                    return $query->where('tanggal_pengajuan', '>=', \Carbon\Carbon::now()->subDays(14)->toDateString());
                } elseif ($dateFilter === '30days') {
                    return $query->where('tanggal_pengajuan', '>=', \Carbon\Carbon::now()->subDays(30)->toDateString());
                }
            })
            ->when($supplierId, function ($query, $supplierId) {
                return $query->where('supplier_id', $supplierId);
            })
            ->when($statusManajer, function ($query, $statusManajer) {
                return $query->where('status_manajer', $statusManajer);
            })
            ->when($statusPengadaan, function ($query, $statusPengadaan) {
                return $query->where('status_pengadaan', $statusPengadaan);
            })
            ->latest('tanggal_pengajuan');
    }

    /**
     * Menyimpan Data Pengadaan Baru (STAFF FASE: Simpan Sebagai "Draft")
     */
    public function store(Request $request)
    {
        \Illuminate\Support\Facades\Gate::authorize('create-pengadaan');
        $request->validate([
            'supplier_id'       => 'required|exists:suppliers,id_supplier',
            'tanggal_pengajuan' => 'required|date',
            'bahan_id'          => 'required|array|min:1',
            'qty'               => 'required|array|min:1',
        ]);

        DB::beginTransaction();
        try {
            // 1. Generate Kode Pengadaan Otomatis (Format: PGD-YYYYMM-0001)
            $bulanTahun = date('Ym'); 
            $hitung = Pengadaan::whereRaw("DATE_FORMAT(created_at, '%Y%m') = ?", [$bulanTahun])->count();
            $noUrut = str_pad($hitung + 1, 4, '0', STR_PAD_LEFT);
            $kodeOtomatis = "PGD-" . $bulanTahun . "-" . $noUrut;

            // 2. Simpan Master Pengadaan (Status Bawaan: Draft & Menunggu sesuai ENUM DB)
            $pengadaan = Pengadaan::create([
                'kode_pengadaan'    => $kodeOtomatis,
                'supplier_id'       => $request->supplier_id,
                'tanggal_pengajuan' => $request->tanggal_pengajuan,
                'user_id'           => Auth::id(), 
                'status_pengadaan'  => 'Draft', // Sesuai ENUM Gambar 3
                'status_manajer'    => 'Menunggu', // Sesuai ENUM Gambar 3
            ]);

            // 3. Simpan Detail Bahan (Menggunakan 'qty_permintaan' sesuai Gambar 4)
            foreach ($request->bahan_id as $index => $bahanId) {

                // Ambil harga_supplier terupdate dari master data berdasarkan supplier_id pengadaan ini
                $hargaMaster = DB::table('supplier_bahans')
                    ->where('supplier_id', $request->supplier_id)
                    ->where('bahan_id', $bahanId)
                    ->value('harga_supplier') ?? 0; // fallback 0 jika data tidak ditemukan

                PengadaanDetail::create([
                    'pengadaan_id'   => $pengadaan->id_pengadaan, // Menggunakan Primary Key Master yang benar
                    'bahan_id'       => $bahanId,
                    'qty_permintaan' => $request->qty[$index],
                    'harga_satuan_pengadaan' => $hargaMaster,
                    'status_item'    => 'Menunggu',
                ]);
            }

            DB::commit();
            return redirect()->back()->with('success', 'Data pengadaan berhasil disimpan sebagai Draft!');

        } catch (\Exception $e) {
            DB::rollback();
            return redirect()->back()->with('error', 'Terjadi kesalahan sistem: ' . $e->getMessage());
        }
    }

    /**
     * Memperbarui Data Pengadaan (STAFF FASE: Edit Draft)
     */
    public function update(Request $request, $id)
    {
        \Illuminate\Support\Facades\Gate::authorize('manage-pengadaan-draft');
        $request->validate([
            'supplier_id'       => 'required|exists:suppliers,id_supplier',
            'tanggal_pengajuan' => 'required|date',
            'bahan_id'          => 'required|array|min:1',
            'qty'               => 'required|array|min:1',
        ]);

        DB::beginTransaction();
        try {
            $pengadaan = Pengadaan::findOrFail($id);

            // Validasi proteksi berdasarkan flowchart: Jika status bukan Draft, tidak bisa diedit/diubah
            if ($pengadaan->status_pengadaan !== 'Draft') {
                return redirect()->back()->with('error', 'Form terkunci! Data sudah di-generate menjadi PR.');
            }

            // Update Master Pengadaan
            $pengadaan->update([
                'supplier_id'       => $request->supplier_id,
                'tanggal_pengajuan' => $request->tanggal_pengajuan,
            ]);

            // Hapus detail barang lama, lalu masukkan yang baru
            PengadaanDetail::where('pengadaan_id', $id)->delete();

            foreach ($request->bahan_id as $index => $bahanId) {

            // Ambil ulang harga master sesuai supplier terbaru jika ada perubahan supplier di draf
                $hargaMaster = DB::table('supplier_bahans')
                    ->where('supplier_id', $request->supplier_id)
                    ->where('bahan_id', $bahanId)
                    ->value('harga_supplier') ?? 0;

                PengadaanDetail::create([
                    'pengadaan_id'   => $id,
                    'bahan_id'       => $bahanId,
                    'qty_permintaan' => $request->qty[$index],
                    'harga_satuan_pengadaan' => $hargaMaster,
                    'status_item'    => 'Menunggu',
                ]);
            }

            DB::commit();
            return redirect()->back()->with('success', 'Data pengadaan draft berhasil diperbarui!');

        } catch (\Exception $e) {
            DB::rollback();
            return redirect()->back()->with('error', 'Gagal memperbarui data pengadaan: ' . $e->getMessage());
        }
    }

    /**
     * Menghapus Data Pengadaan (STAFF FASE: Hapus Draft)
     */
    public function destroy($id)
    {
        \Illuminate\Support\Facades\Gate::authorize('manage-pengadaan-draft');
        DB::beginTransaction();
        try {
            $pengadaan = Pengadaan::findOrFail($id);

            // Validasi proteksi flowchart: Hanya status Draft yang bisa dihapus
            if ($pengadaan->status_pengadaan !== 'Draft') {
                return redirect()->back()->with('error', 'Gagal menghapus! Dokumen pengadaan sudah berjalan.');
            }

            PengadaanDetail::where('pengadaan_id', $id)->delete();
            $pengadaan->delete();

            DB::commit();
            return redirect()->back()->with('success', 'Data pengadaan berhasil dihapus!');

        } catch (\Exception $e) {
            DB::rollback();
            return redirect()->back()->with('error', 'Gagal menghapus data pengadaan: ' . $e->getMessage());
        }
    }

    /**
     * API Ajax: Mengambil daftar bahan baku berdasarkan supplier yang dipilih
     */
    public function getBahanBySupplier($id_supplier)
    {
        \Illuminate\Support\Facades\Gate::authorize('view-pengadaan');
        // Query mengambil data dari tabel bahans dengan melakukan JOIN ke tabel supplier_bahans
        $bahans = DB::table('supplier_bahans')
            ->join('bahans', 'supplier_bahans.bahan_id', '=', 'bahans.id') // sesuaikan 'id' jika primary key tabel bahan berbeda
            ->where('supplier_bahans.supplier_id', $id_supplier)
            ->select('bahans.id', 'bahans.nama_bahan', 'bahans.satuan_bahan', 'supplier_bahans.harga_supplier')
            ->get();

        // Kembalikan dalam bentuk PURE ARRAY JSON agar dibaca lancar oleh JavaScript .length
        return response()->json($bahans);
    }

    /**
     * STAFF FASE: Klik Generate PR
     * Mengubah status menjadi 'PR_Generated', mengunci form, dan membuat file PDF PR.
     */
   public function generatePR($id)
    {
        \Illuminate\Support\Facades\Gate::authorize('manage-pengadaan-draft');
        // Cari data pengadaan berdasarkan id_pengadaan
        $pengadaan = Pengadaan::with(['details.bahan', 'supplier'])->where('id_pengadaan', $id)->firstOrFail();

        // Tentukan nama file sesuai dengan kode_pengadaan
        $namaFilePdf = $pengadaan->kode_pengadaan . '.pdf';
        
        // Tentukan folder penyimpanan di dalam root storage/app/public/pr
        $folderTujuan = 'public/pr';
        $pathStorage = $folderTujuan . '/' . $namaFilePdf;

        // Proteksi: Bikin folder 'pr' otomatis kalau belum ada di storage
        if (!Storage::exists($folderTujuan)) {
            Storage::makeDirectory($folderTujuan);
        }

        // Render HTML template Blade menjadi file PDF mentah
        $pdf = Pdf::loadView('pengadaans.cetak_pr', compact('pengadaan'));

        // Simpan file fisik PDF ke dalam storage aplikasi
        Storage::put($pathStorage, $pdf->output());

        // Update database: KITA PASTIKAN TANDA PETIKNYA STANDARD PHP LURUS (')
        $pengadaan->update([
            'status_pengadaan' => 'PR Generated',
            'file_pr'          => 'storage/pr/' . $namaFilePdf
        ]);

        // Kembalikan ke halaman sebelumnya dengan alert sukses
        return redirect()->back()->with('success', 'Berhasil menerbitkan dokumen Permintaan Pembelian!');
    }

    /**
     * STAFF FASE: Klik Sent
     * Mengubah status menjadi 'Sent' dan memicu pengiriman dokumen ke WA/Email.
     */
    public function sendDocument($id)
    {
        \Illuminate\Support\Facades\Gate::authorize('manage-pengadaan-draft');
        try {
        // Load data pengadaan lengkap dengan relasinya
        $pengadaan = Pengadaan::with(['supplier', 'details.bahan', 'user'])->findOrFail($id);

        // Ambil Email Supplier & Nomor HP
        $emailSupplier = $pengadaan->supplier->email_supplier ?? 'admin@supplier.com'; 
        $noHpSupplier = $pengadaan->supplier->no_hp ?? '';

        // Bersihkan nomor HP jika masih ada karakter aneh
        $noHpSupplier = preg_replace('/[^0-9]/', '', $noHpSupplier);
        if (str_starts_with($noHpSupplier, '0')) {
            $noHpSupplier = '62' . substr($noHpSupplier, 1);
        }

        // 1. Generate PDF via DomPDF
        $pdf = PDF::loadView('pengadaans.cetak_pr', compact('pengadaan'));
        $pdfContent = $pdf->output();

        // 2. Kirim Email Resmi bawaan Laravel
        Mail::to($emailSupplier)->send(new SendPurchaseRequisition($pengadaan, $pdfContent));

        // 3. Update status_pengadaan menjadi 'Sent' (Sesuai alur logika sistem)
        $pengadaan->update([
            'status_pengadaan' => 'Sent'
        ]);

        // 4. Buat template text untuk WhatsApp
        $waText = "Halo " . ($pengadaan->supplier->nama_supplier ?? 'Supplier') . ",\n\nKami dari *PT. Damarindo Reka Kimia* ingin menginfokan bahwa dokumen resmi *Permintaan Pembelian* dengan nomor *" . $pengadaan->kode_pengadaan . "* telah kami kirimkan ke email perusahaan Anda.\n\nMohon dicek lampiran email tersebut ya. Konfirmasi ketersediaan stok bisa langsung lewat chat WA ini. Terima kasih! 🙏";

        return response()->json([
            'success' => true,
            'message' => 'Dokumen Permintaan Pembelian berhasil dikirim!',
            'no_hp'   => $noHpSupplier,
            'text'    => urlencode($waText)
        ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal memproses pengiriman: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * STAFF FASE: Tombol Konfirmasi Supplier (Tektokan)
     * Menginput Qty Realita (qty_konfirmasi) serta mengubah status menjadi 'Review Manajer'.
     */
    public function konfirmasiSupplier(Request $request, $id)
    {
        \Illuminate\Support\Facades\Gate::authorize('manage-pengadaan-draft');
        // 1. Validasi input array qty konfirmasi wajib diisi bilangan bulat positif
        $request->validate([
            'qty_konfirmasi' => 'required|array',
            'qty_konfirmasi.*' => 'required|numeric|min:0',
        ]);

        DB::beginTransaction();
        try {
            // Find data master pengadaan berdasarkan ID
            $pengadaan = Pengadaan::findOrFail($id);

            // Validasi keamanan: Pastikan status saat ini memang 'Sent' sebelum bisa konfirmasi
            if ($pengadaan->status_pengadaan !== 'Sent') {
                return redirect()->back()->with('error', 'Gagal memproses! Status dokumen saat ini tidak valid untuk konfirmasi.');
            }

            // 2. Loop update data item detail di tabel pengadaans_details
            foreach ($request->qty_konfirmasi as $id_detail => $qty_konf) {
                
                // Cari detail pengadaan berdasarkan primary key di array index modal
                $detail = PengadaanDetail::findOrFail($id_detail);
                
                $qty_permintaan = (int)$detail->qty_permintaan;
                $qty_konf = (float)$qty_konf;

                // Logika penentuan nilai Enum status_item berdasarkan flowchart
                if ($qty_konf >= $qty_permintaan) {
                    $status_item = 'Tersedia';
                } elseif ($qty_konf > 0 && $qty_konf < $qty_permintaan) {
                    $status_item = 'Sebagian';
                } else {
                    $status_item = 'Kosong';
                }

                // Update data qty_konfirmasi dan status_item per baris bahan baku
                $detail->update([
                    'qty_konfirmasi' => $qty_konf,
                    'status_item'    => $status_item
                ]);
            }

            // 3. Update status master pengadaan naik ke 'Review Manajer'
            $pengadaan->update([
                'status_pengadaan' => 'Review Manajer'
            ]);

            DB::commit();
            return redirect()->back()->with('success', 'Berhasil melakukan konfirmasi supplier! Data sekarang dialihkan ke Kepala Bagian Gudang Fase.');

        } catch (\Exception $e) {
            DB::rollback();
            return redirect()->back()->with('error', 'Gagal memproses konfirmasi: ' . $e->getMessage());
        }
    }

    /**
     * MANAJER FASE: Checklist Setuju -> Generate PO
     * Membuat PO PDF untuk item yang disetujui, status pengadaan menjadi 'Selesai', status manajer 'Disetujui'.
     */
    public function approveManager(Request $request, $id)
    {
        \Illuminate\Support\Facades\Gate::authorize('approve-pengadaan');
        // Validasi: Manajer wajib memilih minimal 1 item untuk di-approve
        if (!$request->has('approved_items') || !is_array($request->approved_items) || count($request->approved_items) === 0) {
            return redirect()->back()->with('error', 'Gagal memproses! Anda harus memilih/mencentang minimal 1 bahan baku untuk disetujui.');
        }

        DB::beginTransaction();
        try {
            $pengadaan = Pengadaan::with(['details'])->findOrFail($id);

            // Validasi Keamanan: Pastikan statusnya memang sedang direview manajer
            if ($pengadaan->status_pengadaan !== 'Review Manajer') {
                return redirect()->back()->with('error', 'Gagal memproses! Dokumen ini tidak berada dalam fase Review Kepala Bagian Gudang.');
            }

            // 1. Loop semua detail item bawaan dokumen ini untuk update status is_approved
            foreach ($pengadaan->details as $detail) {
                // Jika ID detail ini ada dalam list yang dicentang oleh manajer
                if (in_array($detail->id_pengadaan_detail, $request->approved_items)) {
                    $detail->update(['is_approved' => 1]);
                } else {
                    $detail->update(['is_approved' => 0]);
                }
            }

            // 2. Setup nama file PDF PO dan directory storage (public/po) seperti PR
            $namaFilePo = 'PO-' . $pengadaan->kode_pengadaan . '.pdf';
            $folderTujuan = 'public/po';
            $pathStorage = $folderTujuan . '/' . $namaFilePo;

            if (!Storage::exists($folderTujuan)) {
                Storage::makeDirectory($folderTujuan);
            }

            // Refresh relasi data agar item dengan status is_approved terbaru ikut terbawa ke dalam template cetak_po
            $pengadaan->load(['details.bahan', 'supplier', 'user']);

            // 3. Render HTML template Blade baru yang sudah kita buat ke PDF mentah
            $pdf = Pdf::loadView('pengadaans.cetak_po', compact('pengadaan'));
            Storage::put($pathStorage, $pdf->output());

            // 4. Update data master pengadaan menjadi Selesai & Disetujui
            $pengadaan->update([
                'status_pengadaan' => 'Selesai',
                'status_manajer'   => 'Disetujui',
                'file_po'          => 'storage/po/' . $namaFilePo
            ]);

            DB::commit();
            return redirect()->back()->with('success', 'Sukses! Pengadaan berhasil disetujui dan Purchase Order (PO) telah resmi dibuat.');

        } catch (\Exception $e) {
            DB::rollback();
            return redirect()->back()->with('error', 'Terjadi kesalahan sistem saat menyetujui PO: ' . $e->getMessage());
        }
    }

    /**
     * MANAJER FASE: Klik Tolak
     * Membuka modal catatan tolak, status pengadaan menjadi 'Dibatalkan', status manajer 'Ditolak'.
     */
    public function rejectManager(Request $request, $id)
    {
        \Illuminate\Support\Facades\Gate::authorize('approve-pengadaan');
        // Validasi: Alasan penolakan wajib diisi oleh Kepala Bagian Gudang
        $request->validate([
            'catatan_manajer' => 'required|string|max:500',
        ], [
            'catatan_manajer.required' => 'Alasan penolakan / catatan Kepala Bagian Gudang wajib diisi!'
        ]);

        DB::beginTransaction();
        try {
            $pengadaan = Pengadaan::findOrFail($id);

            // Validasi Keamanan: Pastikan statusnya memang sedang direview manajer
            if ($pengadaan->status_pengadaan !== 'Review Manajer') {
                return redirect()->back()->with('error', 'Gagal memproses! Dokumen ini tidak berada dalam fase Review Kepala Bagian Gudang.');
            }

            // Update Master Pengadaan: Status Dibatalkan, Manajer Ditolak, beserta alasannya
            $pengadaan->update([
                'status_pengadaan' => 'Dibatalkan',
                'status_manajer'   => 'Ditolak',
                'catatan_manajer'  => $request->catatan_manajer
            ]);

            DB::commit();
            return redirect()->back()->with('success', 'Dokumen pengadaan telah berhasil ditolak dan status diubah menjadi Dibatalkan.');

        } catch (\Exception $e) {
            DB::rollback();
            return redirect()->back()->with('error', 'Terjadi kesalahan sistem saat menolak dokumen: ' . $e->getMessage());
        }
    }

    public function downloadPR($id)
    {
        \Illuminate\Support\Facades\Gate::authorize('view-pengadaan');
        $pengadaan = Pengadaan::where('id_pengadaan', $id)->firstOrFail();

        // Cek apakah kolom file_pr terisi
        if (!$pengadaan->file_pr) {
            return redirect()->back()->with('error', 'File PDF PR belum digenerate atau tidak ditemukan.');
        }

        // Mengubah path dari "storage/pr/..." menjadi path fisik "public/pr/..." untuk Storage::download()
        $pathStorage = str_replace('storage/', 'public/', $pengadaan->file_pr);

        if (!Storage::exists($pathStorage)) {
            return redirect()->back()->with('error', 'Fisik file PR tidak ditemukan di server.');
        }

        return Storage::download($pathStorage, $pengadaan->kode_pengadaan . '-PR.pdf');
    }

    /**
     * Mendownload File PDF PO yang tersimpan di Storage
     */
    public function downloadPO($id)
    {
        \Illuminate\Support\Facades\Gate::authorize('view-pengadaan');
        $pengadaan = Pengadaan::where('id_pengadaan', $id)->firstOrFail();

        // Cek apakah kolom file_po terisi
        if (!$pengadaan->file_po) {
            return redirect()->back()->with('error', 'File PDF PO belum digenerate atau tidak ditemukan.');
        }

        // Mengubah path dari "storage/po/..." menjadi path fisik "public/po/..." untuk Storage::download()
        $pathStorage = str_replace('storage/', 'public/', $pengadaan->file_po);

        if (!Storage::exists($pathStorage)) {
            return redirect()->back()->with('error', 'Fisik file PO tidak ditemukan di server.');
        }

        return Storage::download($pathStorage, 'PO-' . $pengadaan->kode_pengadaan . '.pdf');
    }
}