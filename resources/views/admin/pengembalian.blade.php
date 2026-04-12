@extends('layouts.admin')

@section('content')
<div class="container-fluid py-4">
    <div class="d-flex align-items-center mb-4">
        <div class="bg-success bg-opacity-10 p-2 rounded-3 me-3">
            <i class="bi bi-check-circle-fill text-success fs-4"></i>
        </div>
        <div>
            <h4 class="fw-bolder text-dark mb-0">Riwayat Pengembalian</h4>
            <small class="text-muted">Daftar transaksi yang telah diselesaikan</small>
        </div>
    </div>

    <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="bg-light text-muted text-uppercase">
                        <tr>
                            <th class="ps-4 py-3">Peminjam</th>
                            <th class="py-3">Alat</th>
                            <th class="py-3 text-center">Qty</th>
                            <th class="py-3">Tanggal</th>
                            <th class="py-3">Denda</th>
                            <th class="py-3">Kondisi</th>
                            <th class="py-3 text-center">Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($pengembalian as $p)
                        <tr>
                            <td class="ps-4">
                                <div class="fw-bold text-dark">{{ $p->user->name ?? '-' }}</div>
                                <small class="text-muted">ID: #{{ $p->user_id }}</small>
                            </td>
                            <td>
                                <span class="fw-medium text-dark">{{ $p->alat->nama_alat ?? '-' }}</span>
                            </td>
                            <td class="text-center">
                                <span class="badge bg-light text-dark border">{{ $p->jumlah }}</span>
                            </td>
                            <td>
                                <span class="text-muted small">
                                    {{ $p->tanggal_dikembalikan ? \Carbon\Carbon::parse($p->tanggal_dikembalikan)->format('d M Y') : '-' }}
                                </span>
                            </td>
                            <td>
                                @if($p->denda > 0)
                                    <span class="text-danger fw-bold">Rp{{ number_format($p->denda, 0, ',', '.') }}</span>
                                @else
                                    <span class="text-success small fw-medium">Tidak ada</span>
                                @endif
                            </td>
                            <td>
                                <span class="badge rounded-pill {{ $p->kondisi_barang == 'rusak' ? 'bg-danger-subtle text-danger' : 'bg-primary-subtle text-primary' }} px-3">
                                    {{ ucfirst($p->kondisi_barang ?? 'baik') }}
                                </span>
                            </td>
                            <td class="text-center">
                                <span class="badge bg-success-subtle text-success border border-success-subtle rounded-pill px-3">
                                    Selesai
                                </span>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="7" class="text-center py-5 text-muted">
                                <i class="bi bi-folder-x fs-2 d-block mb-2"></i> Belum ada riwayat pengembalian.
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        <div class="card-footer bg-light border-0 py-3 text-end">
            <small class="text-muted">Total record: {{ $pengembalian->count() }}</small>
        </div>
    </div>
</div>
@endsection
