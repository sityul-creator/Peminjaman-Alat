@extends('layouts.app')

@section('content')
<div class="container d-flex justify-content-center align-items-center" style="min-height: 80vh;">
    <div class="col-md-5">
        <div class="card border-0 shadow-lg" style="border-radius: 24px; overflow: hidden; background: #ffffff;">

            <div class="card-header border-0 py-5 text-center" style="background: linear-gradient(135deg, #2c3e50, #1a252f);">
                <div class="mb-3">
                    <i class="bi bi-shield-lock-fill text-warning" style="font-size: 2.5rem;"></i>
                </div>
                <h4 class="mb-0 text-white" style="font-weight: 800; letter-spacing: 1px;">LOGIN PETUGAS</h4>
                <small class="text-warning text-uppercase" style="letter-spacing: 2px; font-weight: 600; font-size: 0.7rem;">Staff Access Portal</small>
            </div>

            <div class="card-body p-5">
                @if(session('error'))
                    <div class="alert alert-danger border-0 small shadow-sm mb-4 py-3" style="border-radius: 12px; background: #fff5f5; color: #dc3545;">
                        <i class="bi bi-exclamation-circle-fill me-2"></i> {{ session('error') }}
                    </div>
                @endif

                <form method="POST" action="/login_petugas">
                    @csrf

                    <div class="mb-4">
                        <label class="form-label small fw-bold text-uppercase text-muted" style="font-size: 0.75rem;">Email Address</label>
                        <input type="email" name="email" class="form-control form-control-lg border-0 shadow-none custom-input"
                               placeholder="petugas@email.com" required autofocus>
                    </div>

                    <div class="mb-4">
                        <label class="form-label small fw-bold text-uppercase text-muted" style="font-size: 0.75rem;">Password</label>
                        <input type="password" name="password" class="form-control form-control-lg border-0 shadow-none custom-input"
                               placeholder="••••••••" required>
                    </div>

                    <div class="d-grid mt-5">
                        <button type="submit" class="btn btn-lg btn-petugas shadow-sm">
                            Masuk Sekarang
                        </button>
                    </div>

                    <div class="text-center mt-4">
                        <a href="/" class="text-decoration-none small text-muted hover-link" style="transition: 0.3s;">
                            <i class="bi bi-arrow-left"></i> Kembali ke Beranda
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<style>
    /* Input Styling */
    .custom-input {
        background: #f4f7f6 !important;
        border-radius: 14px !important;
        padding: 15px 20px !important;
        font-size: 0.95rem;
        transition: all 0.3s ease;
        border: 2px solid transparent !important;
    }

    .custom-input:focus {
        background: #ffffff !important;
        border: 2px solid #ffc107 !important;
    }

    /* Button Styling */
    .btn-petugas {
        background: #ffc107;
        color: #1a252f;
        border: none;
        border-radius: 14px;
        font-weight: 700;
        padding: 14px;
        transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
    }

    .btn-petugas:hover {
        background: #e0a800;
        transform: translateY(-4px);
        box-shadow: 0 10px 20px rgba(255, 193, 7, 0.4) !important;
        color: #000;
    }

    /* Link & Animation */
    .hover-link:hover {
        color: #ffc107 !important;
        letter-spacing: 0.5px;
    }

    .card {
        animation: slideUp 0.8s ease-out;
    }

    @keyframes slideUp {
        from { opacity: 0; transform: translateY(30px); }
        to { opacity: 1; transform: translateY(0); }
    }
</style>
@endsection
