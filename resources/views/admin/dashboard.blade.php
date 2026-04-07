@extends('layouts.admin')

@section('content')
<div class="container py-4">
    <div class="d-flex align-items-center justify-content-between mb-4">
        <div>
            <h2 class="fw-bold text-dark mb-1">Dashboard Admin</h2>
            <p class="text-muted">Welcome, <span class="fw-semibold text-primary">Mimin 👋</span></p>
        </div>
        <div class="text-end">
            <span class="badge bg-white text-dark border py-2 px-3 rounded-pill shadow-sm">
                <i class="bi bi-calendar3 me-2"></i>{{ date('d M Y') }}
            </span>
        </div>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <div class="card p-3 text-center border-0 shadow-sm rounded-4">
                <h5 class="text-muted small uppercase">Total User</h5>
                <h3 class="fw-bold text-primary">{{ $totalUser }}</h3>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card p-3 text-center border-0 shadow-sm rounded-4">
                <h5 class="text-muted small">Total Alat</h5>
                <h3 class="fw-bold text-success">{{ $totalAlat }}</h3>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card p-3 text-center border-0 shadow-sm rounded-4">
                <h5 class="text-muted small">Total Peminjaman</h5>
                <h3 class="fw-bold text-info">{{ $totalPinjam }}</h3>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card p-3 text-center border-0 shadow-sm rounded-4">
                <h5 class="text-muted small">Total Pengembalian</h5>
                <h3 class="fw-bold text-secondary">{{ $totalKembali }}</h3>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card p-3 text-center border-0 shadow-sm rounded-4 bg-warning bg-opacity-10">
                <h5 class="text-warning-emphasis small">Sedang Dipinjam</h5>
                <h3 class="fw-bold text-warning">{{ $dipinjam }}</h3>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card p-3 text-center border-0 shadow-sm rounded-4 bg-danger bg-opacity-10">
                <h5 class="text-danger-emphasis small">Belum Dikembalikan</h5>
                <h3 class="fw-bold text-danger">{{ $belumKembali }}</h3>
            </div>
        </div>
    </div>

    <hr class="my-4">

    <div class="row g-4">
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
                <div class="card-header bg-white border-0 py-3">
                    <h5 class="fw-bold mb-0">📦 Peminjaman Terbaru</h5>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="bg-light text-muted small">
                                <tr>
                                    <th class="ps-4">USER</th>
                                    <th>ALAT</th>
                                    <th>TANGGAL</th>
                                    <th>STATUS</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($recentPeminjaman as $row)
                                <tr>
                                    <td class="ps-4 fw-semibold">{{ $row->user->name ?? '-' }}</td>
                                    <td>{{ $row->alat->nama_alat ?? '-' }}</td>
                                    <td>{{ \Carbon\Carbon::parse($row->tanggal_pinjam)->format('d/m/Y') }}</td>
                                    <td>
                                        @if($row->status == 'dipinjam')
                                            <span class="badge rounded-pill bg-warning text-dark">Active</span>
                                        @else
                                            <span class="badge rounded-pill bg-success">Returned</span>
                                        @endif
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="4" class="text-center py-4 text-muted">Belum ada aktivitas hari ini.</td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

<style>
    .card { transition: 0.3s; }
    .card:hover { transform: translateY(-3px); }
</style>
@endsection
