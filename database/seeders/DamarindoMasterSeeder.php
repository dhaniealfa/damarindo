<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DamarindoMasterSeeder extends Seeder
{
    /**
     * Run the database seeds for PT. Damarindo Reka Kimia.
     */
    public function run(): void
    {
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');

        // 1. SEED SUPPLIER
        DB::table('suppliers')->truncate();
        DB::table('suppliers')->insert([
            [
                'id_supplier' => 1,
                'kode_supplier' => 'SUP-001',
                'nama_supplier' => 'PT. Chandra Asri Petrochemical Tbk',
                'no_hp' => '021-5305555',
                'email_supplier' => 'sales@capcx.com',
                'alamat' => 'Jl. Jend. Sudirman No. 10, Jakarta Pusat',
                'keterangan' => 'Supplier Monomer & Polymer Chemical',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id_supplier' => 2,
                'kode_supplier' => 'SUP-002',
                'nama_supplier' => 'PT. Dow Chemical Indonesia',
                'no_hp' => '021-29965000',
                'email_supplier' => 'contact@dow.com',
                'alamat' => 'Wisma 46 Kota BNI Lt. 28, Jakarta Pusat',
                'keterangan' => 'Supplier Resin Special & Additive Chemical',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id_supplier' => 3,
                'kode_supplier' => 'SUP-003',
                'nama_supplier' => 'PT. Wilmar Nabati Indonesia',
                'no_hp' => '021-29938888',
                'email_supplier' => 'info@wilmar.co.id',
                'alamat' => 'Multivision Tower Lt. 12, Kuningan, Jakarta Selatan',
                'keterangan' => 'Supplier Glycerin & Oleochemicals',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id_supplier' => 4,
                'kode_supplier' => 'SUP-004',
                'nama_supplier' => 'PT. Justus Kimiaraya',
                'no_hp' => '021-65302222',
                'email_supplier' => 'customer@justus.co.id',
                'alamat' => 'Jl. Danau Sunter Utara Blok O2 No. 1, Jakarta Utara',
                'keterangan' => 'Supplier Solvent, Acid & Inorganic Pigments',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);

        // 2. SEED BAHAN BAKU
        DB::table('bahans')->truncate();
        DB::table('bahans')->insert([
            [
                'id' => 1,
                'kode_bahan' => 'BHN-001',
                'nama_bahan' => 'Phthalic Anhydride (PA)',
                'satuan_bahan' => 'Kg',
                'stokmin_bahan' => '1000',
                'status_bahan' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id' => 2,
                'kode_bahan' => 'BHN-002',
                'nama_bahan' => 'Glycerin Refined 99.5%',
                'satuan_bahan' => 'Kg',
                'stokmin_bahan' => '1000',
                'status_bahan' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id' => 3,
                'kode_bahan' => 'BHN-003',
                'nama_bahan' => 'Titanium Dioxide (TiO2) Rutile',
                'satuan_bahan' => 'Kg',
                'stokmin_bahan' => '500',
                'status_bahan' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id' => 4,
                'kode_bahan' => 'BHN-004',
                'nama_bahan' => 'Acrylic Emulsion Pure',
                'satuan_bahan' => 'Kg',
                'stokmin_bahan' => '800',
                'status_bahan' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id' => 5,
                'kode_bahan' => 'BHN-005',
                'nama_bahan' => 'Solvent Mineral Spirit / Thinner',
                'satuan_bahan' => 'Kg',
                'stokmin_bahan' => '1200',
                'status_bahan' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id' => 6,
                'kode_bahan' => 'BHN-006',
                'nama_bahan' => 'Maleic Anhydride (MA)',
                'satuan_bahan' => 'Kg',
                'stokmin_bahan' => '400',
                'status_bahan' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id' => 7,
                'kode_bahan' => 'BHN-007',
                'nama_bahan' => 'Calcium Carbonate (Calcite)',
                'satuan_bahan' => 'Kg',
                'stokmin_bahan' => '1500',
                'status_bahan' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id' => 8,
                'kode_bahan' => 'BHN-008',
                'nama_bahan' => 'Defoamer & Dispersing Agent',
                'satuan_bahan' => 'Kg',
                'stokmin_bahan' => '200',
                'status_bahan' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);

        // 3. SEED KATALOG HARGA SUPPLIER
        DB::table('supplier_bahans')->truncate();
        DB::table('supplier_bahans')->insert([
            ['id_detail' => 1, 'supplier_id' => 1, 'bahan_id' => 1, 'harga_supplier' => 24000.00, 'created_at' => now(), 'updated_at' => now()],
            ['id_detail' => 2, 'supplier_id' => 3, 'bahan_id' => 2, 'harga_supplier' => 18500.00, 'created_at' => now(), 'updated_at' => now()],
            ['id_detail' => 3, 'supplier_id' => 4, 'bahan_id' => 3, 'harga_supplier' => 48000.00, 'created_at' => now(), 'updated_at' => now()],
            ['id_detail' => 4, 'supplier_id' => 2, 'bahan_id' => 4, 'harga_supplier' => 32000.00, 'created_at' => now(), 'updated_at' => now()],
            ['id_detail' => 5, 'supplier_id' => 4, 'bahan_id' => 5, 'harga_supplier' => 16000.00, 'created_at' => now(), 'updated_at' => now()],
            ['id_detail' => 6, 'supplier_id' => 1, 'bahan_id' => 6, 'harga_supplier' => 28000.00, 'created_at' => now(), 'updated_at' => now()],
            ['id_detail' => 7, 'supplier_id' => 4, 'bahan_id' => 7, 'harga_supplier' => 3500.00, 'created_at' => now(), 'updated_at' => now()],
            ['id_detail' => 8, 'supplier_id' => 2, 'bahan_id' => 8, 'harga_supplier' => 85000.00, 'created_at' => now(), 'updated_at' => now()],
        ]);

        // 4. SEED DATA SIMULASI PENGADAAN & BARANG MASUK (Stok Masuk Bahan Baku)
        DB::table('pengadaans')->truncate();
        DB::table('pengadaans_details')->truncate();
        DB::table('barang_masuks')->truncate();

        DB::table('pengadaans')->insert([
            [
                'id_pengadaan' => 1,
                'kode_pengadaan' => 'PGD-202608-001',
                'supplier_id' => 1,
                'tanggal_pengajuan' => now()->startOfMonth()->toDateString(),
                'status_pengadaan' => 'Selesai',
                'status_manajer' => 'Disetujui',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);

        DB::table('pengadaans_details')->insert([
            ['id_pengadaan_detail' => 1, 'pengadaan_id' => 1, 'bahan_id' => 1, 'qty_permintaan' => 1000.00, 'harga_satuan_pengadaan' => 24000.00, 'qty_konfirmasi' => 1000.00, 'status_item' => 'Tersedia', 'is_approved' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id_pengadaan_detail' => 2, 'pengadaan_id' => 1, 'bahan_id' => 2, 'qty_permintaan' => 1000.00, 'harga_satuan_pengadaan' => 18500.00, 'qty_konfirmasi' => 1000.00, 'status_item' => 'Tersedia', 'is_approved' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id_pengadaan_detail' => 3, 'pengadaan_id' => 1, 'bahan_id' => 3, 'qty_permintaan' => 1000.00, 'harga_satuan_pengadaan' => 48000.00, 'qty_konfirmasi' => 1000.00, 'status_item' => 'Tersedia', 'is_approved' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id_pengadaan_detail' => 4, 'pengadaan_id' => 1, 'bahan_id' => 4, 'qty_permintaan' => 1000.00, 'harga_satuan_pengadaan' => 32000.00, 'qty_konfirmasi' => 1000.00, 'status_item' => 'Tersedia', 'is_approved' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id_pengadaan_detail' => 5, 'pengadaan_id' => 1, 'bahan_id' => 5, 'qty_permintaan' => 1000.00, 'harga_satuan_pengadaan' => 16000.00, 'qty_konfirmasi' => 1000.00, 'status_item' => 'Tersedia', 'is_approved' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id_pengadaan_detail' => 6, 'pengadaan_id' => 1, 'bahan_id' => 6, 'qty_permintaan' => 1000.00, 'harga_satuan_pengadaan' => 28000.00, 'qty_konfirmasi' => 1000.00, 'status_item' => 'Tersedia', 'is_approved' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id_pengadaan_detail' => 7, 'pengadaan_id' => 1, 'bahan_id' => 7, 'qty_permintaan' => 1000.00, 'harga_satuan_pengadaan' => 3500.00, 'qty_konfirmasi' => 1000.00, 'status_item' => 'Tersedia', 'is_approved' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id_pengadaan_detail' => 8, 'pengadaan_id' => 1, 'bahan_id' => 8, 'qty_permintaan' => 500.00, 'harga_satuan_pengadaan' => 85000.00, 'qty_konfirmasi' => 500.00, 'status_item' => 'Tersedia', 'is_approved' => 1, 'created_at' => now(), 'updated_at' => now()],
        ]);

        DB::table('barang_masuks')->insert([
            [
                'id_barang_masuk' => 1,
                'id_pengadaan' => 1,
                'tanggal_terima' => now()->startOfMonth()->toDateString(),
                'penerima' => 'Petugas Gudang',
                'catatan' => 'Penerimaan Bahan Baku Awal Bulan',
                'created_at' => now(),
                'updated_at' => now(),
            ]
        ]);

        // 5. SEED MASTER PRODUK JADI (Stok awal = 0 Kemasan, stok riil dihitung dari produksi - pengeluaran)
        DB::table('produk_jadis')->truncate();
        DB::table('produk_jadis')->insert([
            [
                'id' => 1,
                'nama_produk' => 'Alkyd Resin Short Oil 70%',
                'stok' => 0,
                'satuan' => 'Drum',
                'konversi_kg' => 200.00,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id' => 2,
                'nama_produk' => 'Cat Tembok Emulsi Premium White',
                'stok' => 0,
                'satuan' => 'Pail',
                'konversi_kg' => 20.00,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id' => 3,
                'nama_produk' => 'Cat Kayu & Besi Synthetic Enamel Gloss',
                'stok' => 0,
                'satuan' => 'Drum',
                'konversi_kg' => 200.00,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id' => 4,
                'nama_produk' => 'Specialty Polyurethane Topcoat Hardener',
                'stok' => 0,
                'satuan' => 'Liter',
                'konversi_kg' => 1.00,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);

        // 6. SEED RESEP PRODUK (BOM per 1 Unit Kemasan)
        DB::table('resep_produk')->truncate();
        DB::table('resep_produk')->insert([
            // Alkyd Resin Short Oil 70% (per 1 Drum / 200 Kg batch)
            ['id' => 1, 'produk_jadi_id' => 1, 'bahan_baku_id' => 1, 'qty_standar' => 90.00, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 2, 'produk_jadi_id' => 1, 'bahan_baku_id' => 2, 'qty_standar' => 50.00, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 3, 'produk_jadi_id' => 1, 'bahan_baku_id' => 5, 'qty_standar' => 60.00, 'created_at' => now(), 'updated_at' => now()],

            // Cat Tembok Emulsi Premium White (per 1 Pail / 20 Kg batch)
            ['id' => 4, 'produk_jadi_id' => 2, 'bahan_baku_id' => 4, 'qty_standar' => 8.00, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 5, 'produk_jadi_id' => 2, 'bahan_baku_id' => 3, 'qty_standar' => 5.00, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 6, 'produk_jadi_id' => 2, 'bahan_baku_id' => 7, 'qty_standar' => 6.00, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 7, 'produk_jadi_id' => 2, 'bahan_baku_id' => 8, 'qty_standar' => 1.00, 'created_at' => now(), 'updated_at' => now()],

            // Cat Kayu & Besi Synthetic Enamel Gloss (per 1 Drum / 200 Kg batch)
            ['id' => 8, 'produk_jadi_id' => 3, 'bahan_baku_id' => 1, 'qty_standar' => 90.00, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 9, 'produk_jadi_id' => 3, 'bahan_baku_id' => 3, 'qty_standar' => 50.00, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 10, 'produk_jadi_id' => 3, 'bahan_baku_id' => 5, 'qty_standar' => 60.00, 'created_at' => now(), 'updated_at' => now()],

            // Specialty Polyurethane Topcoat Hardener (per 1 Liter / 1 Kg batch)
            ['id' => 11, 'produk_jadi_id' => 4, 'bahan_baku_id' => 2, 'qty_standar' => 0.40, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 12, 'produk_jadi_id' => 4, 'bahan_baku_id' => 5, 'qty_standar' => 0.50, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 13, 'produk_jadi_id' => 4, 'bahan_baku_id' => 8, 'qty_standar' => 0.10, 'created_at' => now(), 'updated_at' => now()],
        ]);

        // 7. SEED DATA SIMULASI PRODUKSI & PRODUKSI DETAILS
        DB::table('produksis')->truncate();
        DB::table('produksi_details')->truncate();

        DB::table('produksis')->insert([
            // Produk 1 (Drum @200kg): Produksi = 2 Drum (400 Kg)
            [
                'id_produksi' => 1,
                'produk_jadi_id' => 1,
                'kode_produksi' => 'PRD-202608-001',
                'tanggal_produksi' => now()->toDateString(),
                'hasil_produksi' => 2.00,
                'catatan' => 'Batch Produksi 2 Drum (400 Kg)',
                'status' => 'Disetujui',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            // Produk 2 (Pail @20kg): Produksi = 5 Pail (100 Kg)
            [
                'id_produksi' => 2,
                'produk_jadi_id' => 2,
                'kode_produksi' => 'PRD-202608-002',
                'tanggal_produksi' => now()->toDateString(),
                'hasil_produksi' => 5.00,
                'catatan' => 'Batch Produksi 5 Pail (100 Kg)',
                'status' => 'Disetujui',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            // Produk 3 (Drum @200kg): Produksi = 1 Drum (200 Kg)
            [
                'id_produksi' => 3,
                'produk_jadi_id' => 3,
                'kode_produksi' => 'PRD-202608-003',
                'tanggal_produksi' => now()->toDateString(),
                'hasil_produksi' => 1.00,
                'catatan' => 'Batch Produksi 1 Drum (200 Kg)',
                'status' => 'Disetujui',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);

        // Fill produksi_details matching resep_produk * hasil_produksi
        DB::table('produksi_details')->insert([
            // Details for Produksi 1 (2 Drum of Produk 1: PA 90*2=180, Glycerin 50*2=100, Thinner 60*2=120)
            ['id_produksi_detail' => 1, 'produksi_id' => 1, 'bahan_id' => 1, 'qty_dipakai' => 180.00, 'created_at' => now(), 'updated_at' => now()],
            ['id_produksi_detail' => 2, 'produksi_id' => 1, 'bahan_id' => 2, 'qty_dipakai' => 100.00, 'created_at' => now(), 'updated_at' => now()],
            ['id_produksi_detail' => 3, 'produksi_id' => 1, 'bahan_id' => 5, 'qty_dipakai' => 120.00, 'created_at' => now(), 'updated_at' => now()],

            // Details for Produksi 2 (5 Pail of Produk 2: Acrylic 8*5=40, TiO2 5*5=25, Calcite 6*5=30, Defoamer 1*5=5)
            ['id_produksi_detail' => 4, 'produksi_id' => 2, 'bahan_id' => 4, 'qty_dipakai' => 40.00, 'created_at' => now(), 'updated_at' => now()],
            ['id_produksi_detail' => 5, 'produksi_id' => 2, 'bahan_id' => 3, 'qty_dipakai' => 25.00, 'created_at' => now(), 'updated_at' => now()],
            ['id_produksi_detail' => 6, 'produksi_id' => 2, 'bahan_id' => 7, 'qty_dipakai' => 30.00, 'created_at' => now(), 'updated_at' => now()],
            ['id_produksi_detail' => 7, 'produksi_id' => 2, 'bahan_id' => 8, 'qty_dipakai' => 5.00, 'created_at' => now(), 'updated_at' => now()],

            // Details for Produksi 3 (1 Drum of Produk 3: PA 90*1=90, TiO2 50*1=50, Thinner 60*1=60)
            ['id_produksi_detail' => 8, 'produksi_id' => 3, 'bahan_id' => 1, 'qty_dipakai' => 90.00, 'created_at' => now(), 'updated_at' => now()],
            ['id_produksi_detail' => 9, 'produksi_id' => 3, 'bahan_id' => 3, 'qty_dipakai' => 50.00, 'created_at' => now(), 'updated_at' => now()],
            ['id_produksi_detail' => 10, 'produksi_id' => 3, 'bahan_id' => 5, 'qty_dipakai' => 60.00, 'created_at' => now(), 'updated_at' => now()],
        ]);

        // 8. SEED DATA SIMULASI PENGELUARAN (Stok Keluar Barang Jadi)
        DB::table('pengeluaran_barang_jadis')->truncate();
        DB::table('pengeluaran_barang_jadis')->insert([
            // Produk 1 (Drum @200kg): Pengeluaran = 1 Drum (200 Kg)
            [
                'id' => 1,
                'no_faktur_penjualan' => 'FK-202608-0001',
                'tanggal_keluar' => now()->toDateString(),
                'nama_client' => 'PT. Darmawangsa Chemical',
                'produk_jadi_id' => 1,
                'qty_keluar' => 1,
                'satuan' => 'Drum',
                'status' => 'Selesai / Barang Terkirim',
                'petugas' => 'Petugas Gudang',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            // Produk 2 (Pail @20kg): Pengeluaran = 2 Pail (40 Kg)
            [
                'id' => 2,
                'no_faktur_penjualan' => 'FK-202608-0002',
                'tanggal_keluar' => now()->toDateString(),
                'nama_client' => 'Toko Cat Utama',
                'produk_jadi_id' => 2,
                'qty_keluar' => 2,
                'satuan' => 'Pail',
                'status' => 'Selesai / Barang Terkirim',
                'petugas' => 'Petugas Gudang',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);

        DB::statement('SET FOREIGN_KEY_CHECKS=1;');
    }
}

