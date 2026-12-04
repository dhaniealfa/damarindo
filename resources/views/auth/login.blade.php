@extends('layouts.app')

@section('content')
<style>
    /* Menimpa wrapper pembungkus dari layouts/app.blade.php */
    body, 
    main,
    .py-4,
    .login-wrapper,
    [class*="auth"] {
        background-image: none !important;
        background: linear-gradient(135deg, #0f2027 0%, #203a43 50%, #2c5364 100%) !important;
    }

    .login-card {
        border: none;
        border-radius: 14px;
        box-shadow: 0 12px 35px rgba(0, 0, 0, 0.3);
        background: #ffffff;
    }

    .brand-logo {
        max-height: 90px;
        width: auto;
        transition: transform 0.3s ease;
    }
</style>

<div class="card login-card p-3 p-md-4">
    <div class="card-body">
        <div class="text-center mb-4">
            <!-- Logo Perusahaan -->
            <div class="mb-3">
                <img src="{{ asset('images/Logo_Damarindo.png') }}" alt="Logo PT Damarindo Reka Kimia" class="img-fluid brand-logo">
            </div>
            
            <!-- Judul & Keterangan dengan Spasi Rapi -->
            <h3 class="fw-bold text-dark mb-1 lh-sm"">PT. Damarindo Reka Kimia</h6>
            <p class="text-muted small mb-0 fs-7">Sistem Informasi Persediaan Bahan Baku & Barang Jadi</p>
        </div>

        <form method="POST" action="{{ route('login') }}">
            @csrf

            <div class="mb-3">
                <label for="email" class="form-label text-muted small fw-bold mb-1">Alamat Email</label>
                <div class="input-group">
                    <span class="input-group-text bg-white border-end-0 text-muted"><i class="bi bi-envelope"></i></span>
                    <input id="email" type="email" class="form-control border-start-0 ps-0 @error('email') is-invalid @enderror" name="email" value="{{ old('email') }}" required autocomplete="email" autofocus placeholder="nama@perusahaan.com">
                </div>
                @error('email')
                    <span class="text-danger small mt-1 d-block" role="alert"><strong>{{ $message }}</strong></span>
                @enderror
            </div>

            <div class="mb-4">
                <label for="password" class="form-label text-muted small fw-bold mb-1">Kata Sandi</label>
                <div class="input-group">
                    <span class="input-group-text bg-white border-end-0 text-muted"><i class="bi bi-lock"></i></span>
                    
                    <input id="password" type="password" class="form-control border-start-0 border-end-0 ps-0 @error('password') is-invalid @enderror" name="password" required autocomplete="current-password" placeholder="••••••••">
                    
                    <button class="input-group-text bg-white border-start-0 text-muted" type="button" id="togglePassword" style="cursor: pointer;">
                        <i class="bi bi-eye" id="eyeIcon"></i>
                    </button>
                </div>
                @error('password')
                    <span class="text-danger small mt-1 d-block" role="alert"><strong>{{ $message }}</strong></span>
                @enderror
            </div>

            <button type="submit" class="btn btn-custom-primary w-100 py-2 fw-bold shadow-sm">
                Masuk
            </button>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
    document.addEventListener("DOMContentLoaded", function() {
        const togglePassword = document.querySelector('#togglePassword');
        const passwordInput = document.querySelector('#password');
        const eyeIcon = document.querySelector('#eyeIcon');

        if (togglePassword && passwordInput && eyeIcon) {
            togglePassword.addEventListener('click', function() {
                const isPassword = passwordInput.getAttribute('type') === 'password';
                passwordInput.setAttribute('type', isPassword ? 'text' : 'password');
                
                if (isPassword) {
                    eyeIcon.classList.remove('bi-eye');
                    eyeIcon.classList.add('bi-eye-slash');
                } else {
                    eyeIcon.classList.remove('bi-eye-slash');
                    eyeIcon.classList.add('bi-eye');
                }
            });
        }
    });
</script>
@endpush