@extends('layouts.petugas')

@section('content')
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold mb-0">Menunggu Persetujuan</h3>
            <p class="text-muted">Konfirmasi permintaan peminjaman alat musik dari siswa/peminjam.</p>
        </div>
        <span class="badge bg-warning text-dark px-3 py-2 rounded-pill shadow-sm">
            <i class="bi bi-hourglass-split me-1"></i> {{ count($pinjaman) }} Permintaan
        </span>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm mb-4" role="alert">
            <i class="bi bi-check-circle-fill me-2"></i> {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm mb-4" role="alert">
            <i class="bi bi-exclamation-triangle-fill me-2"></i> {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <div class="card border-0 shadow-sm rounded-3 overflow-hidden">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="bg-light">
                    <tr>
                        <th class="ps-4 py-3">Peminjam</th>
                        <th class="py-3">Alat Musik</th>
                        <th class="py-3">Jumlah</th>
                        <th class="py-3">Rencana Kembali</th>
                        <th class="text-center py-3 pe-4">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($pinjaman as $item)
                    <tr>
                        <td class="ps-4">
                            <div class="fw-bold text-dark">{{ $item->user->name }}</div>
                            <small class="text-muted"><i class="bi bi-envelope me-1"></i>{{ $item->user->email }}</small>
                        </td>
                        <td>
                            <span class="fw-semibold">{{ $item->alat->nama_alat }}</span>
                        </td>
                        <td>
                            <span class="badge bg-info-subtle text-info border border-info-subtle px-3 py-2">
                                {{ $item->jumlah }} Unit
                            </span>
                        </td>
                        <td>
                            <div class="d-flex align-items-center">
                                <i class="bi bi-calendar-event me-2 text-primary"></i>
                                {{ \Carbon\Carbon::parse($item->tanggal_kembali)->format('d M Y') }}
                            </div>
                        </td>
                        <td class="text-center pe-4">
                            <div class="d-flex justify-content-center gap-2">
                                <form action="{{ route('petugas.pinjam.setujui', $item->id) }}" method="POST">
                                    @csrf
                                    <button type="submit" class="btn btn-success btn-sm px-3 rounded-pill shadow-sm"
                                            onclick="return confirm('Apakah Anda yakin ingin menyetujui peminjaman ini? Stok alat akan otomatis berkurang.')">
                                        <i class="bi bi-check-lg"></i> Setujui
                                    </button>
                                </form>

                                <form action="{{ route('petugas.pinjam.tolak', $item->id) }}" method="POST">
                                    @csrf
                                    <button type="submit" class="btn btn-outline-danger btn-sm px-3 rounded-pill"
                                            onclick="return confirm('Tolak permintaan peminjaman ini?')">
                                        <i class="bi bi-x-lg"></i> Tolak
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="text-center py-5">
                            <div class="py-4">
                                <i class="bi bi-inbox display-4 text-muted opacity-25"></i>
                                <h5 class="text-muted mt-3">Tidak ada permintaan peminjaman baru.</h5>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
