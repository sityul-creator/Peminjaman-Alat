@extends('layouts.petugas')

@section('content')
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3 class="fw-bold"><i class="bi bi-arrow-return-left me-2"></i>Kelola Pengembalian</h3>
        <span class="badge bg-primary px-3 py-2">{{ $pinjaman->where('status', 'proses_kembali')->count() }} Perlu Dicek</span>
    </div>

    @if(session('success'))
        <div class="alert alert-success border-0 shadow-sm alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <div class="card border-0 shadow-sm rounded-3">
        <div class="table-responsive p-3">
            <table class="table table-hover align-middle">
                <thead class="bg-light text-secondary">
                    <tr>
                        <th>Peminjam</th>
                        <th>Alat Musik</th>
                        <th>Laporan Siswa</th>
                        <th>Status Waktu</th>
                        <th class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($pinjaman as $item)
                    <tr>
                        <td>
                            <div class="fw-bold text-dark">{{ $item->user->name }}</div>
                            <small class="text-muted">ID: #{{ $item->id }}</small>
                        </td>
                        <td>{{ $item->alat->nama_alat }} <span class="badge bg-dark ms-1">{{ $item->jumlah }} Unit</span></td>
                        <td>
                            @if($item->status == 'proses_kembali')
                                @if($item->catatan_peminjam == 'baik')
                                    <span class="text-success small fw-bold"><i class="bi bi-check-circle"></i> Mengaku Baik</span>
                                @elseif($item->catatan_peminjam == 'rusak')
                                    <span class="text-warning small fw-bold"><i class="bi bi-exclamation-triangle"></i> Mengaku Rusak</span>
                                @elseif($item->catatan_peminjam == 'hilang')
                                    <span class="text-danger small fw-bold"><i class="bi bi-x-circle"></i> Mengaku Hilang</span>
                                @endif
                            @else
                                <span class="text-muted small">-</span>
                            @endif
                        </td>
                        <td>
                            @php
                                $deadline = \Carbon\Carbon::parse($item->tanggal_kembali)->startOfDay();
                                $hariIni = now()->startOfDay();
                                $selisih = $hariIni->diffInDays($deadline, false);
                            @endphp
                            @if($hariIni->gt($deadline))
                                <span class="badge bg-danger">Terlambat {{ $hariIni->diffInDays($deadline) }} Hari</span>
                            @else
                                <span class="badge bg-success">Tepat Waktu</span>
                            @endif
                        </td>
                        <td class="text-center">
                            <div class="btn-group shadow-sm">
                                <button type="button" class="btn btn-sm btn-outline-secondary" data-bs-toggle="modal" data-bs-target="#modalDetail{{ $item->id }}" title="Lihat Detail">
                                    <i class="bi bi-eye"></i> Detail
                                </button>

                                @if($item->status == 'proses_kembali')
                                    <button type="button" class="btn btn-sm btn-success" data-bs-toggle="modal" data-bs-target="#modalProses{{ $item->id }}">
                                        Setujui
                                    </button>

                                    <form action="{{ route('petugas.kembali.tolak', $item->id) }}" method="POST" class="d-inline">
                                        @csrf
                                        <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Tolak laporan ini?')">
                                            Tolak
                                        </button>
                                    </form>
                                @endif
                            </div>

                            <div class="modal fade" id="modalDetail{{ $item->id }}" tabindex="-1" aria-hidden="true">
                                <div class="modal-dialog">
                                    <div class="modal-content text-start">
                                        <div class="modal-header bg-light">
                                            <h5 class="modal-title fw-bold">Rincian Peminjaman</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                        </div>
                                        <div class="modal-body">
                                            <table class="table table-sm table-borderless">
                                                <tr><td width="40%">Peminjam</td><td>: <strong>{{ $item->user->name }}</strong></td></tr>
                                                <tr><td>Alat</td><td>: {{ $item->alat->nama_alat }} ({{ $item->jumlah }} Unit)</td></tr>
                                                <tr><td>Tgl Pinjam</td><td>: {{ \Carbon\Carbon::parse($item->tanggal_pinjam)->format('d/m/Y') }}</td></tr>
                                                <tr><td>Deadline</td><td>: {{ \Carbon\Carbon::parse($item->tanggal_kembali)->format('d/m/Y') }}</td></tr>
                                                <tr>
                                                    <td>Status Waktu</td>
                                                    <td>:
                                                        @if($hariIni->gt($deadline))
                                                            <span class="badge bg-danger">Terlambat {{ $hariIni->diffInDays($deadline) }} Hari</span>
                                                        @else
                                                            <span class="badge bg-success">Tepat Waktu</span>
                                                        @endif
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <tr>
    <td>Laporan Siswa</td>
    <td>:</td>
</tr>

<tr>
    <td colspan="2">
        <div class="p-2 rounded bg-light border">
            <div class="row text-center">
                <div class="col-4">
                    <div class="fw-bold text-success">Baik</div>
                    <div>{{ $item->jumlah_baik ?? 0 }}</div>
                </div>

                <div class="col-4">
                    <div class="fw-bold text-warning">Rusak</div>
                    <div>{{ $item->jumlah_rusak ?? 0 }}</div>
                </div>

                <div class="col-4">
                    <div class="fw-bold text-danger">Hilang</div>
                    <div>{{ $item->jumlah_hilang ?? 0 }}</div>
                </div>
            </div>
        </div>
    </td>
</tr>
                                                </tr>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="modal fade" id="modalProses{{ $item->id }}" tabindex="-1" aria-hidden="true">
                                <div class="modal-dialog modal-dialog-centered">
                                    <div class="modal-content text-start text-wrap">
                                        <div class="modal-header">
                                            <h5 class="modal-title fw-bold text-success">Verifikasi Akhir</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                        </div>
                                        <form action="{{ route('petugas.kembali.proses', $item->id) }}" method="POST">
                                            @csrf
                                            <div class="modal-body">
                                                <p>Siswa mengaku kondisi barang: <span class="badge bg-warning text-dark">{{ $item->catatan_peminjam }}</span></p>

                                                <div class="bg-light p-2 rounded mb-3">
                                                    @php $dendaOtomatis = ($hariIni->gt($deadline)) ? $hariIni->diffInDays($deadline) * 5000 : 0; @endphp
                                                    <small class="text-muted d-block">Denda Telat Otomatis:</small>
                                                    <strong class="text-danger">Rp {{ number_format($dendaOtomatis, 0, ',', '.') }}</strong>
                                                </div>

                                                <div class="mb-3">
                                                    <label class="form-label fw-bold">Input Denda Fisik (Jika Rusak/Hilang)</label>
                                                    <div class="input-group">
                                                        <span class="input-group-text">Rp</span>
                                                        <input type="number" name="denda_kerusakan" class="form-control" placeholder="0" min="0">
                                                    </div>
                                                    <small class="text-muted italic">*Denda ini akan ditambahkan ke denda telat.</small>
                                                </div>
                                            </div>
                                            <div class="modal-footer border-0">
                                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                                                <button type="submit" class="btn btn-success px-4">Setujui & Selesaikan</button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>

                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="5" class="text-center py-5 text-muted">Tidak ada data.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<style>
.animate-pulse {
    animation: pulse-animation 2s infinite;
}
@keyframes pulse-animation {
    0% { opacity: 1; }
    50% { opacity: 0.5; }
    100% { opacity: 1; }
}
</style>
@endsection
