@extends('layouts.admin')

@section('content')
<div class="container-fluid py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="fw-bold text-dark">Data Peminjaman Alat</h4>
            <nav aria-label="breadcrumb">
                <small class="text-muted">Manajemen Data &raquo; Peminjaman</small>
            </nav>
        </div>
        <button class="btn btn-success rounded-pill px-4 shadow-sm">
            <i class="bi bi-plus-lg me-1"></i> Tambah Data
        </button>
    </div>

    <div class="card shadow-sm border-0 rounded-4">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="bg-light text-muted small text-uppercase">
                        <tr>
                            <th class="ps-4 py-3">Peminjam</th>
                            <th class="py-3">Alat</th>
                            <th class="py-3">Jumlah</th>
                            <th class="py-3">Status</th>
                            <th class="py-3 text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($peminjaman as $p)
                        <tr>
                            <td class="ps-4 fw-semibold text-dark">{{ $p->user->name ?? '-' }}</td>
                            <td>{{ $p->alat->nama_alat ?? '-' }}</td>
                            <td><span class="badge bg-light text-dark border">{{ $p->jumlah }}</span></td>
                            <td>
                                <span class="badge rounded-pill px-3
                                    {{ $p->status == 'dipinjam' ? 'bg-warning text-dark' :
                                       ($p->status == 'disetujui' ? 'bg-success' : 'bg-secondary') }}">
                                    {{ ucfirst($p->status) }}
                                </span>
                            </td>
                            <td class="text-center">
                                <button class="btn btn-sm btn-outline-primary rounded-circle"><i class="bi bi-pencil"></i></button>
                                <button class="btn btn-sm btn-outline-danger rounded-circle"><i class="bi bi-trash"></i></button>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="text-center py-5 text-muted">
                                <i class="bi bi-inbox fs-2 d-block mb-2"></i> Tidak ada data peminjaman tersedia.
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        <div class="card-footer bg-white border-0 py-3">
            <small class="text-muted">Menampilkan {{ $peminjaman->count() }} data terkini.</small>
        </div>
    </div>
</div>
@endsection
