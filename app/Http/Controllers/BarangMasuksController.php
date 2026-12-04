<?php

namespace App\Http\Controllers;

use App\Models\Pengadaan;
use App\Models\BarangMasuks;
use App\Models\Supplier;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class BarangMasuksController extends Controller
{
    /**
     * Menampilkan data utama pada tabel Barang Masuk
     */
    public function index(Request $request)
    {
        \Illuminate\Support\Facades\Gate::authorize('view-barang-masuk');
        $perPage = $request->input('per_page', 10);

        $dataMasuk = $this->getFilteredBarangMasukQuery($request)
            ->paginate($perPage)
            ->withQueryString();

        $suppliers = Supplier::orderBy('nama_supplier', 'asc')->get();

        return view('barang_masuk.index', compact('dataMasuk', 'suppliers'));
    }

    /**
     * Cetak Rekap Data Barang Masuk Berdasarkan Filter Aktif
     */
    public function cetakData(Request $request)
    {
        \Illuminate\Support\Facades\Gate::authorize('view-barang-masuk');

        $dataMasuk = $this->getFilteredBarangMasukQuery($request)->get();

        \Carbon\Carbon::setLocale('id');
        $filterInfo = [];
        if ($request->filled('date_filter')) {
            $labels = [
                'today' => '1 Hari Terakhir (Hari Ini)',
                '7days' => '7 Hari Terakhir',
                '14days' => '14 Hari Terakhir',
                '30days' => '30 Hari Terakhir'
            ];
            $filterInfo[] = 'Tanggal Masuk: ' . ($labels[$request->date_filter] ?? $request->date_filter);
        }
        if ($request->filled('supplier_id')) {
            $sup = Supplier::find($request->supplier_id);
            if ($sup) $filterInfo[] = 'Supplier: ' . $sup->nama_supplier;
        }
        if ($request->filled('status_logistik')) {
            $filterInfo[] = 'Status Logistik: ' . ($request->status_logistik === 'sudah_diterima' ? 'Sudah Diterima' : 'Menunggu Datang');
        }
        if ($request->filled('search')) {
            $filterInfo[] = 'Kata Kunci: "' . $request->search . '"';
        }

        $pdf = Pdf::loadView('barang_masuk.cetak_table_pdf', [
            'dataMasuk' => $dataMasuk,
            'filterInfo' => $filterInfo,
            'tanggalCetak' => now()->translatedFormat('d F Y H:i') . ' WIB',
            'petugas' => auth()->user()->name ?? 'Petugas Logistik'
        ])->setPaper('a4', 'landscape');

        return $pdf->stream('Rekap-Barang-Masuk-' . date('YmdHis') . '.pdf');
    }

    /**
     * Query Helper Barang Masuk dengan Filter Aktif
     */
    private function getFilteredBarangMasukQuery(Request $request)
    {
        $search = $request->input('search');
        $dateFilter = $request->input('date_filter');
        $supplierId = $request->input('supplier_id');
        $statusLogistik = $request->input('status_logistik');

        return Pengadaan::with(['supplier', 'user', 'barangMasuk', 'details' => function($query) {
                $query->where('is_approved', 1)->with('bahan');
            }])
            ->withCount(['details' => function($query) {
                $query->where('is_approved', 1);
            }])
            ->where('status_pengadaan', 'Selesai')
            ->where('status_manajer', 'Disetujui') 
            ->when($search, function ($query, $search) {
                return $query->where(function($q) use ($search) {
                    $q->where('kode_pengadaan', 'like', "%{$search}%")
                      ->orWhereHas('supplier', function($sq) use ($search) {
                          $sq->where('nama_supplier', 'like', "%{$search}%");
                      })
                      ->orWhereHas('barangMasuk', function($bq) use ($search) {
                          $bq->where('penerima', 'like', "%{$search}%");
                      });
                });
            })
            ->when($dateFilter, function ($query, $dateFilter) {
                return $query->whereHas('barangMasuk', function($bq) use ($dateFilter) {
                    if ($dateFilter === 'today') {
                        $bq->whereDate('tanggal_terima', \Carbon\Carbon::today());
                    } elseif ($dateFilter === '7days') {
                        $bq->where('tanggal_terima', '>=', \Carbon\Carbon::now()->subDays(7)->toDateString());
                    } elseif ($dateFilter === '14days') {
                        $bq->where('tanggal_terima', '>=', \Carbon\Carbon::now()->subDays(14)->toDateString());
                    } elseif ($dateFilter === '30days') {
                        $bq->where('tanggal_terima', '>=', \Carbon\Carbon::now()->subDays(30)->toDateString());
                    }
                });
            })
            ->when($supplierId, function ($query, $supplierId) {
                return $query->where('supplier_id', $supplierId);
            })
            ->when($statusLogistik, function ($query, $statusLogistik) {
                if ($statusLogistik === 'sudah_diterima') {
                    return $query->has('barangMasuk');
                } elseif ($statusLogistik === 'menunggu_datang') {
                    return $query->doesntHave('barangMasuk');
                }
            })
            ->latest('tanggal_pengajuan');
    }

    /**
     * Menyimpan data logistik baru atau memperbarui berkas yang sudah ada
     */
    public function storeOrUpdate(Request $request, $id_pengadaan)
    {
        \Illuminate\Support\Facades\Gate::authorize('manage-barang-masuk');
        $request->validate([
            'tanggal_terima' => 'required|date',
            'penerima'       => 'required|string|max:100',
            'invoice'        => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:2048',
            'bukti_barang'   => 'nullable|file|mimes:jpg,jpeg,png|max:2048',
            'catatan'        => 'nullable|string',
        ]);

        // Ambil data pengadaan untuk mendapatkan kode_pengadaan & hitung total_harga
        $pengadaan = Pengadaan::with(['details' => function($q) {
            $q->where('is_approved', 1);
        }])->findOrFail($id_pengadaan);

        // Bersihkan kode_pengadaan dari karakter ilegal untuk penamaan file (seperti "/")
        $kodeBersih = str_replace(['/', '\\', ' '], '-', $pengadaan->kode_pengadaan);

        $barangMasuk = BarangMasuks::where('id_pengadaan', $id_pengadaan)->first();

        // Hitung total_harga otomatis dari akumulasi item pengadaan yang disetujui (is_approved = 1)
        $totalHarga = 0;
        foreach ($pengadaan->details as $detail) {
            $qtyFinal = $detail->qty_konfirmasi ?? $detail->qty_permintaan;
            $totalHarga += ($qtyFinal * $detail->harga_satuan_pengadaan); 
        }

        $data = [
            'id_pengadaan'   => $id_pengadaan,
            'tanggal_terima' => $request->tanggal_terima,
            'penerima'       => $request->penerima,
            'total_harga'    => $totalHarga,
            'catatan'        => $request->catatan,
        ];

        // Logika Upload File Invoice (Format: KODE-PENGADAAN-INV.ext)
        if ($request->hasFile('invoice')) {
            if ($barangMasuk && $barangMasuk->invoice) {
                Storage::delete(str_replace('storage/', 'public/', $barangMasuk->invoice));
            }
            $fileInv = $request->file('invoice');
            $namaInv = $kodeBersih . '-INV.' . $fileInv->getClientOriginalExtension();
            $fileInv->storeAs('public/invoice', $namaInv);
            $data['invoice'] = 'storage/invoice/' . $namaInv;
        }

        // Logika Upload Bukti Fisik Barang (Format: KODE-PENGADAAN-BUKTI.ext)
        if ($request->hasFile('bukti_barang')) {
            if ($barangMasuk && $barangMasuk->bukti_barang) {
                Storage::delete(str_replace('storage/', 'public/', $barangMasuk->bukti_barang));
            }
            $fileBukti = $request->file('bukti_barang');
            $namaBukti = $kodeBersih . '-BUKTI.' . $fileBukti->getClientOriginalExtension();
            $fileBukti->storeAs('public/bukti', $namaBukti);
            $data['bukti_barang'] = 'storage/bukti/' . $namaBukti;
        }

        if ($barangMasuk) {
            $barangMasuk->update($data);
        } else {
            BarangMasuks::create($data);
        }

        return redirect()->back()->with('success', 'Data berkas logistik barang masuk berhasil disimpan!');
    }

    /**
     * Menampilkan/Download File Invoice dari folder private
     */
    public function downloadInvoice($id)
    {
        \Illuminate\Support\Facades\Gate::authorize('view-barang-masuk');
        $barangMasuk = BarangMasuks::where('id_barang_masuk', $id)->firstOrFail();

        if (!$barangMasuk->invoice) {
            return redirect()->back()->with('error', 'File Invoice tidak ditemukan.');
        }

        // Mengubah path "storage/invoice/..." menjadi path fisik "public/invoice/..." sesuai disk private lu
        $pathStorage = str_replace('storage/', 'public/', $barangMasuk->invoice);

        if (!Storage::exists($pathStorage)) {
            return redirect()->back()->with('error', 'Fisik file Invoice tidak ditemukan di server.');
        }

        // Menggunakan fileResponse agar file PDF/Gambar langsung TERBUKA di browser (bukan auto-download)
        return response()->file(Storage::path($pathStorage));
    }

    /**
     * Menampilkan/Download File Bukti Barang dari folder private
     */
    public function downloadBukti($id)
    {
        \Illuminate\Support\Facades\Gate::authorize('view-barang-masuk');
        $barangMasuk = BarangMasuks::where('id_barang_masuk', $id)->firstOrFail();

        if (!$barangMasuk->bukti_barang) {
            return redirect()->back()->with('error', 'File Bukti Barang tidak ditemukan.');
        }

        // Mengubah path "storage/bukti/..." menjadi path fisik "public/bukti/..." sesuai disk private lu
        $pathStorage = str_replace('storage/', 'public/', $barangMasuk->bukti_barang);

        if (!Storage::exists($pathStorage)) {
            return redirect()->back()->with('error', 'Fisik file Bukti Barang tidak ditemukan di server.');
        }

        // Langsung tampilkan gambar di browser
        return response()->file(Storage::path($pathStorage));
    }
}