@extends('layouts.admin')

@section('content')
<div class="container-fluid py-4">
    <div class="row">
        <div class="col-12">
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-header bg-white py-3 border-0">
                    <h5 class="fw-bold text-dark mb-0">
                        <i class="bi bi-arrow-counterclockwise me-2 text-primary"></i> Riwayat Pengembalian
                    </h5>
                    <p class="text-muted small mb-0">Daftar barang yang telah selesai dipinjam dan dikembalikan.</p>
                </div>

                <div class="card-body">
                    {{-- TABEL --}}
                    <div class="table-responsive">
                        <table class="table table-hover align-middle">
                            <thead class="table-light text-muted small">
                                <tr>
                                    <th class="ps-4">Peminjam</th>
                                    <th>Nama Alat</th>
                                    <th class="text-center">Jumlah</th>
                                    <th>Tanggal Kembali</th>
                                    <th>Kondisi Akhir</th>
                                    <th class="pe-4">Status Denda</th>
                                </tr>
                            </thead>

                            <tbody>
                                @forelse($sudah as $p)
                                <tr>
                                    <td class="ps-4">
                                        <div class="fw-bold text-dark">{{ $p->user->name }}</div>
                                    </td>
                                    <td>
                                        <span class="text-dark">{{ $p->alat->nama_alat }}</span>
                                    </td>
                                    <td class="text-center">
                                        <span class="badge bg-light text-dark border rounded-pill px-3">{{ $p->jumlah }}</span>
                                    </td>
                                    <td>
                                        <div class="text-muted">
                                            <i class="bi bi-calendar-check me-1"></i>
                                            {{ \Carbon\Carbon::parse($p->tanggal_dikembalikan)->format('d M Y') }}
                                        </div>
                                    </td>
                                    <td>
                                        @if($p->kondisi_barang == 'rusak')
                                            <span class="badge bg-danger-subtle text-danger border border-danger-subtle rounded-pill px-3">
                                                <i class="bi bi-x-circle me-1"></i> Rusak
                                            </span>
                                        @elseif($p->kondisi_barang == 'hilang')
                                            <span class="badge bg-dark rounded-pill px-3">
                                                <i class="bi bi-question-circle me-1"></i> Hilang
                                            </span>
                                        @else
                                            <span class="badge bg-success-subtle text-success border border-success-subtle rounded-pill px-3">
                                                <i class="bi bi-check-circle me-1"></i> Baik
                                            </span>
                                        @endif
                                    </td>
                                    <td class="pe-4">
                                        @if($p->denda > 0)
                                            <div class="text-danger fw-bold">
                                                <span class="badge bg-danger rounded-pill px-3 shadow-sm">
                                                    Rp {{ number_format($p->denda, 0, ',', '.') }}
                                                </span>
                                                <div class="small fw-normal text-muted mt-1">*Kompensasi kerusakan/kehilangan</div>
                                            </div>
                                        @else
                                            <span class="badge bg-success-subtle text-success border border-success-subtle rounded-pill px-3">
                                                <i class="bi bi-emoji-smile me-1"></i> Bebas Denda
                                            </span>
                                        @endif
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="6" class="text-center py-5 text-muted">
                                        <i class="bi bi-clock-history fs-1 d-block mb-2"></i>
                                        Belum ada riwayat pengembalian alat.
                                    </td>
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
    .table thead th { font-size: 0.85rem; letter-spacing: 0.5px; text-transform: uppercase; }
    .bg-danger-subtle { background-color: rgba(220, 53, 69, 0.1) !important; }
    .bg-success-subtle { background-color: rgba(25, 135, 84, 0.1) !important; }
    .badge { font-weight: 600; }
</style>
@endsection
