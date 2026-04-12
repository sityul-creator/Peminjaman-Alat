@extends('layouts.app')

@section('content')
<div class="container d-flex justify-content-center align-items-center" style="min-height: 85vh;">
    <div class="col-md-5">
        <div class="card border-0 shadow-sm login-card-user" style="border-radius: 28px; background: rgba(255, 255, 255, 0.95); backdrop-filter: blur(10px);">

            <div class="card-header border-0 pt-5 pb-4 text-center bg-transparent">
                <h4 class="mb-1 fw-bold text-dark" style="letter-spacing: 0.5px;">Selamat Datang Kembali</h4>
                <small class="text-muted">Silakan masuk ke akun Anda</small>
            </div>

            <div class="card-body px-5 pb-5 pt-2">
                @if(session('error'))
                    <div class="alert alert-danger border-0 small shadow-sm mb-4 rounded-3 text-center">
                        <i class="bi bi-x-circle me-1"></i> {{ session('error') }}
                    </div>
                @endif

                <form method="POST" action="/login">
                    @csrf

                    <div class="mb-4">
                        <label class="form-label small fw-bold text-muted text-uppercase" style="font-size: 0.75rem;">Email Address</label>
                        <input id="email" type="email" class="form-control form-control-lg @error('email') is-invalid @enderror"
                               name="email" value="{{ old('email') }}" required placeholder="nama@email.com">
                    </div>

                    <div class="mb-4">
                        <label class="form-label small fw-bold text-muted text-uppercase" style="font-size: 0.75rem;">Password</label>
                        <input id="password" type="password" class="form-control form-control-lg @error('password') is-invalid @enderror"
                               name="password" required placeholder="••••••••">
                    </div>

                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="remember" id="remember" {{ old('remember') ? 'checked' : '' }}>
                            <label class="form-check-label small text-muted" for="remember">Ingat Saya</label>
                        </div>
                        @if (Route::has('password.request'))
                            <a class="small text-decoration-none fw-medium forgot-link" href="{{ route('password.request') }}">Lupa Sandi?</a>
                        @endif
                    </div>

                    <div class="d-grid gap-2">
                        <button type="submit" class="btn btn-lg btn-user-login text-white shadow-sm">
                            Masuk ke Akun
                        </button>
                    </div>

                    <div class="text-center mt-4">
                        <span class="small text-muted">Belum punya akun? </span>
                        <a href="/register" class="fw-bold text-decoration-none register-link">Daftar Sekarang</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<style>
    .login-card-user {
        animation: fadeInUp 0.7s cubic-bezier(0.23, 1, 0.32, 1);
    }

    .form-control-lg {
        background: #f8fafc !important;
        border: 2px solid #edf2f7 !important;
        border-radius: 16px !important;
        padding: 14px 20px !important;
        font-size: 0.95rem;
        transition: all 0.3s ease;
    }

    .form-control-lg:focus {
        background: #ffffff !important;
        border-color: #14b8a6 !important;
        box-shadow: 0 0 0 4px rgba(20, 184, 166, 0.1) !important;
    }

    .btn-user-login {
        background: linear-gradient(135deg, #0d9488, #0f766e);
        border: none;
        border-radius: 16px;
        font-weight: 600;
        padding: 14px;
        transition: all 0.3s ease;
    }

    .btn-user-login:hover {
        transform: translateY(-2px);
        filter: brightness(1.1);
        box-shadow: 0 8px 20px rgba(13, 148, 136, 0.25) !important;
    }

    .forgot-link, .register-link { color: #0d9488; }
    .forgot-link:hover { color: #064e3b; text-decoration: underline !important; }

    @keyframes fadeInUp {
        from { opacity: 0; transform: translateY(20px); }
        to { opacity: 1; transform: translateY(0); }
    }
</style>
@endsection
