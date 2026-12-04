<?php

namespace App\Http\Controllers;

use App\Models\User;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    /**
     * 1. Menampilkan Halaman List/Tabel User (Read-Only)
     */
    public function index(Request $request)
    {
        // Tetap menggunakan view-users agar semua role terautentikasi bisa melihat data
        Gate::authorize('view-users');
        $perPage = $request->input('per_page', 10);

        $users = $this->getFilteredUsersQuery($request)
            ->paginate($perPage)
            ->withQueryString();
        
        return view('users.index', compact('users'));
    }

    /**
     * Cetak Rekap Master Pengguna Sistem ke PDF
     */
    public function cetakData(Request $request)
    {
        // DIUBAH: Menggunakan manage-users agar fitur cetak terlindungi khusus Direktur Utama
        Gate::authorize('manage-users');

        $users = $this->getFilteredUsersQuery($request)->get();

        \Carbon\Carbon::setLocale('id');
        $filterInfo = [];
        if ($request->filled('role')) {
            $roleNames = [
                'bagian_gudang' => 'Staf Logistik / Gudang',
                'kepala_bagian_gudang' => 'Kepala Bagian Gudang',
                'bagian_produksi' => 'Staf Produksi',
                'manajer_produksi' => 'Manajer Produksi',
                'direktur_utama' => 'Direktur Utama'
            ];
            $filterInfo[] = 'Role: ' . ($roleNames[$request->role] ?? $request->role);
        }
        if ($request->filled('status')) {
            $filterInfo[] = 'Status: ' . ($request->status == '1' ? 'Aktif' : 'Non-Aktif');
        }
        if ($request->filled('search')) {
            $filterInfo[] = 'Kata Kunci: "' . $request->search . '"';
        }

        $pdf = Pdf::loadView('users.cetak_table_pdf', [
            'users' => $users,
            'filterInfo' => $filterInfo,
            'tanggalCetak' => now()->translatedFormat('d F Y H:i') . ' WIB',
            'petugas' => auth()->user()->name ?? 'Administrator Utama'
        ])->setPaper('a4', 'portrait');

        return $pdf->stream('Rekap-Master-Pengguna-' . date('YmdHis') . '.pdf');
    }

    /**
     * Query Helper User
     */
    private function getFilteredUsersQuery(Request $request)
    {
        $search = $request->input('search');
        $role = $request->input('role');
        $status = $request->input('status');

        return User::query()
            ->when($search, function ($query, $search) {
                return $query->where(function($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                      ->orWhere('username', 'like', "%{$search}%")
                      ->orWhere('email', 'like', "%{$search}%")
                      ->orWhere('phone_number', 'like', "%{$search}%");
                });
            })
            ->when($role, function ($query, $role) {
                return $query->where('role', $role);
            })
            ->when($status !== null && $status !== '', function ($query) use ($status) {
                return $query->where('status', $status);
            })
            ->latest();
    }

    /**
     * 2. Menampilkan Form Tambah User Baru
     */
    public function create()
    {
        Gate::authorize('manage-users');
        return view('users.create');
    }

    /**
     * 3. Menyimpan Data User Baru ke Database
     */
    public function store(Request $request)
    {
        Gate::authorize('manage-users');
        
        $request->validate([
            'name' => 'required|string|max:255',
            'username' => 'required|string|max:255|unique:users',
            'email' => 'required|string|email|max:255|unique:users',
            'phone_number' => 'nullable|string|max:20',
            'password' => 'required|string|min:6',
            'role' => 'required|in:bagian_gudang,kepala_bagian_gudang,bagian_produksi,manajer_produksi,direktur_utama',
            'status' => 'required|in:0,1',
            'employed_at' => 'nullable|date',
        ]);

        User::create([
            'name' => $request->name,
            'username' => $request->username,
            'email' => $request->email,
            'phone_number' => $request->phone_number,
            'password' => Hash::make($request->password),
            'role' => $request->role,
            'status' => $request->status,
            'employed_at' => $request->employed_at,
        ]);

        return redirect()->route('users.index')->with('success', 'User berhasil ditambahkan!');
    }

    /**
     * 4. Menampilkan Form Edit User
     */
    public function edit(User $user)
    {
        Gate::authorize('manage-users');
        return view('users.edit', compact('user'));
    }

    /**
     * 5. Memperbarui Data User di Database
     */
    public function update(Request $request, User $user)
    {
        Gate::authorize('manage-users');
        
        $request->validate([
            'name' => 'required|string|max:255',
            'username' => 'required|string|max:255|unique:users,username,' . $user->id,
            'email' => 'required|string|email|max:255|unique:users,email,' . $user->id,
            'phone_number' => 'nullable|string|max:20',
            'password' => 'nullable|string|min:6',
            'role' => 'required|in:bagian_gudang,kepala_bagian_gudang,bagian_produksi,manajer_produksi,direktur_utama',
            'status' => 'required|in:0,1',
            'employed_at' => 'nullable|date',
        ]);

        $data = [
            'name' => $request->name,
            'username' => $request->username,
            'email' => $request->email,
            'phone_number' => $request->phone_number,
            'role' => $request->role,
            'status' => $request->status,
            'employed_at' => $request->employed_at,
        ];

        if ($request->filled('password')) {
            $data['password'] = Hash::make($request->password);
        }

        $user->update($data);

        return redirect()->route('users.index')->with('success', 'User berhasil diperbarui!');
    }

    /**
     * 6. Menghapus User dari Database
     */
    public function destroy(User $user)
    {
        Gate::authorize('manage-users');
        
        if (auth()->id() == $user->id) {
            return redirect()->route('users.index')->with('error', 'Kamu tidak bisa menghapus akunmu sendiri, men!');
        }
        
        $user->delete();
        return redirect()->route('users.index')->with('success', 'User berhasil dihapus!');
    }
}