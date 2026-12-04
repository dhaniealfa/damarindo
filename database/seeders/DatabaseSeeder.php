<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Menyuntikkan 5 data dummy untuk masing-masing jabatan/role
        $users = [
            [
                'name' => 'Bagian Gudang',
                'username' => 'gudang',
                'email' => 'gudang@damarindo.com',
                'phone_number' => '081234567891',
                'password' => Hash::make('password123'),
                'role' => 'bagian_gudang',
                'status' => 1,
                'employed_at' => '2026-01-02',
            ],
            [
                'name' => 'Kepala Bagian Gudang',
                'username' => 'kepala_gudang',
                'email' => 'kepalagudang@damarindo.com',
                'phone_number' => '081234567892',
                'password' => Hash::make('password123'),
                'role' => 'kepala_bagian_gudang',
                'status' => 1,
                'employed_at' => '2026-01-02',
            ],
            [
                'name' => 'Bagian Produksi',
                'username' => 'produksi',
                'email' => 'produksi@damarindo.com',
                'phone_number' => '081234567893',
                'password' => Hash::make('password123'),
                'role' => 'bagian_produksi',
                'status' => 1,
                'employed_at' => '2026-01-02',
            ],
            [
                'name' => 'Manajer Produksi',
                'username' => 'manajer_produksi',
                'email' => 'manajerproduksi@damarindo.com',
                'phone_number' => '081234567894',
                'password' => Hash::make('password123'),
                'role' => 'manajer_produksi',
                'status' => 1,
                'employed_at' => '2026-01-02',
            ],
            [
                'name' => 'Direktur Utama',
                'username' => 'direktur',
                'email' => 'direktur@damarindo.com',
                'phone_number' => '081234567895',
                'password' => Hash::make('password123'),
                'role' => 'direktur_utama',
                'status' => 1,
                'employed_at' => '2026-01-02',
            ],
        ];

        foreach ($users as $user) {
            User::create($user);
        }
    }
}