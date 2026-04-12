@extends('layouts.app')

@section('content')
<div class="container d-flex justify-content-center align-items-center" style="min-height: 85vh;">
    <div class="col-md-5">
        <div class="card border-0 shadow-lg" style="border-radius: 25px; overflow: hidden; background: rgba(255, 255, 255, 0.95); backdrop-filter: blur(10px);">

            <div class="card-header border-0 pt-5 pb-3 text-center" style="background: transparent;">
                <h4 class="mb-0 text-dark" style="font-weight: 800; letter-spacing: 2px;">ADMIN ACCESS</h4>
                <p class="text-muted small mt-2">Silakan masukkan kredensial Anda</p>
            </div>

            <div class="card-body px-5 pb-5 pt-3">
                @if(session('error'))
                    <div class="alert alert-danger border-0 small shadow-sm mb-4 rounded-3 text-center">
                        {{ session('error') }}
                    </div>
                @endif

                <form method="POST" action="/login_admin">
                    @csrf

                    <div class="mb-4">
                        <label class="form-label small fw-bold text-uppercase text-secondary" style="letter-spacing: 0.5px;">Email Address</label>
                        <input type="email" name="email" class="form-control form-control-lg border-2"
                               placeholder="admin@example.com" style="background: #fdfdfd; font-size: 0.95rem; border-radius: 12px; border-color: #e9ecef;" required autofocus>
                    </div>

                    <div class="mb-4">
                        <label class="form-label small fw-bold text-uppercase text-secondary" style="letter-spacing: 0.5px;">Password</label>
                        <input type="password" name="password" class="form-control form-control-lg border-2"
                               placeholder="••••••••" style="background: #fdfdfd; font-size: 0.95rem; border-radius: 12px; border-color: #e9ecef;" required>
                    </div>

                    <div class="d-grid gap-2 mt-5">
                        <button type="submit" class="btn btn-lg text-white shadow-sm"
                                style="background: #dc3545; border-radius: 12px; font-weight: 700; transition: all 0.3s ease; padding: 12px;">
                            Login Ke Panel
                        </button>
                    </div>

                    <div class="text-center mt-4">
                        <a href="/" class="text-decoration-none small text-secondary" style="font-weight: 500;">
                            <i class="bi bi-arrow-left"></i> Kembali ke Beranda
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<style>
    /* Transisi smooth dan fokus yang lebih elegan */
    .btn:hover {
        background: #b52a37 !important;
        transform: translateY(-3px);
        box-shadow: 0 10px 20px rgba(220, 53, 69, 0.3) !important;
    }

    .form-control:focus {
        background: #fff !important;
        border-color: #dc3545 !important;
        box-shadow: 0 0 0 0.25rem rgba(220, 53, 69, 0.15) !important;
    }
</style>
@endsection
