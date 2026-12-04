<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Foundation\Auth\AuthenticatesUsers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Login Controller
    |--------------------------------------------------------------------------
    |
    | Controller ini menangani otentikasi pengguna untuk aplikasi dan
    | mengarahkan mereka ke halaman beranda. Menggunakan trait bawaan
    | untuk menyediakan fungsinya secara cepat.
    |
    */

    use AuthenticatesUsers;

    /**
     * Tempat pengalihan setelah login sukses.
     *
     * @var string
     */
    protected $redirectTo = '/home';

    /**
     * Buat instance controller baru.
     */
    public function __construct()
    {
        $this->middleware('guest')->except('logout');
    }

    /**
     * KUSTOMISASI 1: Mengubah jenis input login agar bisa menerima Email ATAU Username.
     */
    public function username()
    {
        $loginValue = request()->input('email'); // Mengambil data dari inputan form

        // Cek apakah inputan berbentuk format email atau teks biasa (username)
        $field = filter_var($loginValue, FILTER_VALIDATE_EMAIL) ? 'email' : 'username';

        // Gabungkan ke dalam request global agar dibaca oleh sistem internal Laravel
        request()->merge([$field => $loginValue]);

        return $field;
    }

    /**
     * KUSTOMISASI 2: Menambahkan validasi tambahan (Status Harus Aktif = 1).
     */
    protected function credentials(Request $request)
    {
        $credentials = $request->only($this->username(), 'password');
        
        // Menambahkan syarat wajib: kolom status di database harus bernilai 1
        $credentials['status'] = 1;

        return $credentials;
    }

    /**
     * KUSTOMISASI 3: Memberikan feedback pesan error yang jelas jika gagal login.
     */
    protected function sendFailedLoginResponse(Request $request)
    {
        $errors = [$this->username() => trans('auth.failed')];

        // Cek apakah user sebenarnya ada di database tapi diblokir (status = 0)
        $user = \App\Models\User::where($this->username(), $request->input('email'))->first();
        
        if ($user && $user->status === 0) {
            $errors = [$this->username() => 'Akun Anda telah dinonaktifkan. Silakan hubungi Manajer.'];
        }

        return redirect()->back()
            ->withInput($request->only($this->username(), 'remember'))
            ->withErrors($errors);
    }
}