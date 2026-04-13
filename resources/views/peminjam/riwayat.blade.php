@extends('layouts.peminjam')

@section('content')
<div class="container py-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold text-dark mb-0">📜 Riwayat Peminjaman</h3>
            <p class="text-muted small">Lacak status pengembalian alat musik Anda</p>
        </div>
        <a href="{{ url('/peminjam/alat') }}" class="btn btn-primary rounded-pill shadow-sm px-4">
            <i class="bi bi-plus-lg me-1"></i> Pinjam Alat Baru
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success border-0 shadow-sm rounded-3">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger border-0 shadow-sm rounded-3">
            {{ session('error') }}
        </div>
    @endif

    <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light text-uppercase small text-muted">
                    <tr>
                        <th class="ps-4">Alat Musik</th>
                        <th>Qty</th>
                        <th>Deadline</th>
                        <th>Status</th>
                        <th>Denda</th>
                        <th class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($pinjaman as $item)
                    <tr>
                        <td class="ps-4">
                            <div class="fw-bold text-dark">{{ $item->alat->nama_alat }}</div>
                            <small class="text-muted">ID: #{{ $item->id }}</small>
                        </td>

                        <td>
                            <span class="badge bg-light text-dark border">
                                {{ $item->jumlah }}
                            </span>
                        </td>

                        <td>
                            @php
                                $deadline = \Carbon\Carbon::parse($item->tanggal_kembali)->startOfDay();
                                $hariIni = now()->startOfDay();
                            @endphp

                            <span class="{{ $hariIni->gt($deadline) && $item->status == 'dipinjam' ? 'text-danger fw-bold' : '' }}">
                                {{ $deadline->format('d M Y') }}
                            </span>
                        </td>

                        <td>
                            @php
                                $statusColors = [
                                    'pending' => 'bg-warning text-dark',
                                    'dipinjam' => 'bg-info text-white',
                                    'proses_kembali' => 'bg-secondary text-white',
                                    'selesai' => 'bg-success text-white',
                                    'ditolak' => 'bg-danger text-white'
                                ];
                            @endphp

                            <span class="badge {{ $statusColors[$item->status] ?? 'bg-light' }} rounded-pill px-3">
                                {{ ucfirst(str_replace('_', ' ', $item->status)) }}
                            </span>
                        </td>

                        <td class="fw-bold {{ ($item->denda > 0 || $item->denda_estimasi > 0) ? 'text-danger' : 'text-success' }}">
                            Rp{{ number_format($item->status == 'selesai' ? $item->denda : $item->denda_estimasi, 0, ',', '.') }}
                        </td>

                        <td class="text-center">
                            @if($item->status == 'pending')
                                <span class="badge bg-warning text-dark">Menunggu</span>

                            @elseif($item->status == 'dipinjam')
                                <button class="btn btn-sm btn-danger rounded-pill px-3"
                                    data-bs-toggle="modal"
                                    data-bs-target="#modalKembali{{ $item->id }}">
                                    Kembalikan
                                </button>

                            @elseif($item->status == 'proses_kembali')
                                <span class="text-muted small">Verifikasi Petugas...</span>

                            @elseif($item->status == 'selesai')
                                <span class="badge bg-success">Selesai</span>

                            @elseif($item->status == 'ditolak')
                                <span class="badge bg-danger">Ditolak</span>

                            @else
                                -
                            @endif
                        </td>
                    </tr>

                    {{-- ✅ MODAL KEMBALI --}}
<div class="modal fade" id="modalKembali{{ $item->id }}" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content rounded-4 border-0">

            <form action="{{ url('/peminjam/kembali/ajukan/' . $item->id) }}" method="POST">
                @csrf

                <div class="modal-header">
                    <h5 class="modal-title">Pengembalian Alat</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">

                    {{-- 🔥 INPUT JUMLAH BAIK --}}
                    <div class="mb-3">
                        <label>Jumlah Baik</label>
                        <input type="number" name="jumlah_baik"
                            class="form-control"
                            min="0"
                            max="{{ $item->jumlah }}" required>
                    </div>

                    {{-- 🔥 INPUT JUMLAH RUSAK --}}
                    <div class="mb-3">
                        <label>Jumlah Rusak</label>
                        <input type="number" name="jumlah_rusak"
                            class="form-control"
                            min="0"
                            max="{{ $item->jumlah }}">
                    </div>

                </div>

                <div class="modal-footer">
                    <button class="btn btn-success w-100">
                        Kirim Pengembalian
                    </button>
                </div>

            </form>

        </div>
    </div>
</div>

                    @empty
                    <tr>
                        <td colspan="6" class="text-center py-5 text-muted">
                            Belum ada riwayat peminjaman.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
