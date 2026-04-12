@extends('layouts.peminjam')

@section('content')
<div class="container py-5">
    <div class="row mb-5 align-items-center">
        <div class="col-md-8">
            <h2 class="fw-bolder text-dark display-6 mb-2">Halo, {{ Auth::user()->name }}! 👋</h2>
            <p class="text-muted fs-5">Selamat datang kembali. Berikut adalah ringkasan aktivitas peminjamanmu.</p>
        </div>
        <div class="col-md-4 text-md-end">
            <span class="badge bg-light text-dark px-3 py-2 border rounded-pill">
                <i class="bi bi-calendar-check me-1"></i> {{ date('d F Y') }}
            </span>
        </div>
    </div>

    <div class="card border-0 shadow-sm rounded-4 mb-4 overflow-hidden">
        <div class="row g-0">
            <div class="col-md-1 bg-info d-flex align-items-center justify-content-center">
                <i class="bi bi-megaphone-fill fs-2 text-white"></i>
            </div>
            <div class="col-md-11 p-4 bg-info-subtle">
                <h5 class="fw-bold mb-3"><i class="bi bi-info-circle me-2"></i> Ketentuan Peminjaman</h5>
                <div class="row small">
                    <div class="col-md-6">
                        <ul class="list-unstyled mb-0">
                            <li class="mb-2"><i class="bi bi-check-circle-fill text-success me-2"></i> <strong>Durasi Gratis:</strong> Maksimal 1 hari.</li>
                            <li class="mb-2"><i class="bi bi-exclamation-triangle-fill text-warning me-2"></i> <strong>Denda Telat:</strong> Rp 5.000 /hari.</li>
                        </ul>
                    </div>
                    <div class="col-md-6">
                        <ul class="list-unstyled mb-0">
                            <li class="mb-2 text-danger fw-bold"><i class="bi bi-cash-coin me-2"></i> Pembayaran denda wajib tunai (cash).</li>
                            <li><i class="bi bi-shield-fill-exclamation text-danger me-2"></i> Ganti rugi sesuai harga alat jika rusak/hilang.</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4 mb-5">
        @php
            $stats = [
                ['title' => 'Total Peminjaman', 'val' => $total_pinjam, 'icon' => 'journal-text', 'bg' => 'bg-primary'],
                ['title' => 'Sedang Dipinjam', 'val' => $belum_kembali, 'icon' => 'clock-history', 'bg' => 'bg-warning text-dark'],
                ['title' => 'Total Denda', 'val' => 'Rp ' . number_format($total_denda, 0, ',', '.'), 'icon' => 'cash-stack', 'bg' => 'bg-danger']
            ];
        @endphp

        @foreach($stats as $s)
        <div class="col-md-4">
            <div class="card border-0 shadow-sm {{ $s['bg'] }} text-white h-100 rounded-4">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <h6 class="text-uppercase opacity-75 mb-0 small fw-bold">{{ $s['title'] }}</h6>
                        <i class="bi bi-{{ $s['icon'] }} fs-3"></i>
                    </div>
                    <h2 class="fw-bolder mb-0">{{ $s['val'] }}</h2>
                </div>
            </div>
        </div>
        @endforeach
    </div>

    <div class="d-grid d-md-flex gap-3">
        <a href="{{ route('peminjam.alat.index') }}" class="btn btn-primary btn-lg px-5 py-3 rounded-pill shadow fw-bold">
            <i class="bi bi-plus-circle me-2"></i> Pinjam Alat Sekarang
        </a>
        <a href="{{ route('peminjam.riwayat') }}" class="btn btn-outline-secondary btn-lg px-5 py-3 rounded-pill shadow-sm fw-bold">
            <i class="bi bi-clock-history me-2"></i> Lihat Riwayat
        </a>
    </div>
</div>
@endsection
