@extends('layouts.admin')

@section('content')
<div class="container-fluid py-4">
    <div class="d-flex align-items-center justify-content-between mb-4">
        <div>
            <h2 class="fw-bolder text-dark mb-1">Dashboard Admin</h2>
            <p class="text-muted mb-0">Selamat datang kembali, <span class="fw-bold text-primary">Administrator</span></p>
        </div>
        <div class="text-end">
            <span class="badge bg-light text-dark border py-2 px-3 rounded-pill shadow-sm">
                <i class="bi bi-calendar3 me-2 text-primary"></i>{{ date('d M Y') }}
            </span>
        </div>
    </div>

    <div class="row g-3 mb-4">
        @php
            $stats = [
                ['title' => 'Total User', 'value' => $totalUser, 'color' => 'primary', 'icon' => 'people'],
                ['title' => 'Total Alat', 'value' => $totalAlat, 'color' => 'success', 'icon' => 'flask'],
                ['title' => 'Peminjaman', 'value' => $totalPinjam, 'color' => 'info', 'icon' => 'clipboard-check'],
                ['title' => 'Pengembalian', 'value' => $totalKembali, 'color' => 'secondary', 'icon' => 'arrow-repeat'],
                ['title' => 'Sedang Dipinjam', 'value' => $dipinjam, 'color' => 'warning', 'icon' => 'clock'],
                ['title' => 'Terlambat', 'value' => $belumKembali, 'color' => 'danger', 'icon' => 'exclamation-triangle'],
            ];
        @endphp

        @foreach($stats as $stat)
        <div class="col-md-4 col-lg-2">
            <div class="card border-0 shadow-sm rounded-4 h-100 p-3 stat-card">
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <small class="text-muted fw-bold text-uppercase" style="font-size: 0.7rem;">{{ $stat['title'] }}</small>
                    <i class="bi bi-{{ $stat['icon'] }} text-{{ $stat['color'] }}"></i>
                </div>
                <h4 class="fw-bolder mb-0 text-{{ $stat['color'] }}">{{ $stat['value'] }}</h4>
            </div>
        </div>
        @endforeach
    </div>

    <div class="row">
        <div class="col-12">
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-header bg-transparent border-0 pt-4 pb-0">
                    <h5 class="fw-bold mb-3"><i class="bi bi-clock-history me-2 text-primary"></i> Peminjaman Terbaru</h5>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="text-muted small border-bottom">
                                <tr>
                                    <th class="ps-4 py-3">USER</th>
                                    <th class="py-3">ALAT</th>
                                    <th class="py-3">TANGGAL</th>
                                    <th class="py-3">STATUS</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($recentPeminjaman as $row)
                                <tr>
                                    <td class="ps-4 fw-semibold">{{ $row->user->name ?? '-' }}</td>
                                    <td>{{ $row->alat->nama_alat ?? '-' }}</td>
                                    <td>{{ \Carbon\Carbon::parse($row->tanggal_pinjam)->format('d M Y') }}</td>
                                    <td>
                                        <span class="badge rounded-pill px-3 {{ $row->status == 'dipinjam' ? 'bg-warning text-dark' : 'bg-success' }}">
                                            {{ ucfirst($row->status) }}
                                        </span>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="4" class="text-center py-5 text-muted">Belum ada aktivitas.</td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .stat-card { transition: all 0.3s ease; border: 1px solid rgba(0,0,0,0.05); }
    .stat-card:hover { transform: translateY(-5px); box-shadow: 0 10px 20px rgba(0,0,0,0.08) !important; }
    .badge { font-weight: 600; font-size: 0.75rem; }
</style>
@endsection
