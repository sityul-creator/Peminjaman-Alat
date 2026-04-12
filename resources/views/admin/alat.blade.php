@extends('layouts.admin')

@section('content')
<div class="container-fluid py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="fw-bolder text-dark mb-1">Manajemen Inventaris</h4>
            <small class="text-muted">Kelola data alat dan ketersediaan stok</small>
        </div>
        <button class="btn btn-primary rounded-pill px-4 shadow-sm" data-bs-toggle="modal" data-bs-target="#tambah">
            <i class="bi bi-plus-lg me-1"></i> Tambah Alat
        </button>
    </div>

    <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light text-uppercase small text-muted">
                    <tr>
                        <th class="ps-4 py-3">ID</th>
                        <th class="py-3">Gambar</th>
                        <th class="py-3">Nama Alat</th>
                        <th class="py-3">Deskripsi</th>
                        <th class="py-3">Harga</th>
                        <th class="py-3 text-center">Stok (B/R)</th>
                        <th class="py-3">Status</th>
                        <th class="py-3 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($alat as $a)
                    <tr>
                        <td class="ps-4 text-muted fw-bold">#{{ $a->id }}</td>
                        <td>
                            <div class="rounded-3 overflow-hidden shadow-sm" style="width: 48px; height: 48px;">
                                @if($a->gambar)
                                    <img src="{{ asset('storage/'.$a->gambar) }}" class="w-100 h-100 object-fit-cover">
                                @else
                                    <div class="bg-light w-100 h-100 d-flex align-items-center justify-content-center">
                                        <i class="bi bi-image text-secondary"></i>
                                    </div>
                                @endif
                            </div>
                        </td>
                        <td class="fw-bold text-dark">{{ $a->nama_alat }}</td>
                        <td class="text-muted small">{{ \Illuminate\Support\Str::limit($a->deskripsi, 30) }}</td>
                        <td><span class="text-success fw-bold">Rp{{ number_format($a->harga_alat, 0, ',', '.') }}</span></td>
                        <td class="text-center">
                            <span class="badge bg-success-subtle text-success border border-success-subtle rounded-pill px-2">{{ $a->jumlah_baik }}</span>
                            <span class="badge bg-danger-subtle text-danger border border-danger-subtle rounded-pill px-2">{{ $a->jumlah_rusak }}</span>
                        </td>
                        <td>
                            @php
                                $statusClass = $a->status == 'tersedia' ? 'bg-success-subtle text-success border-success' :
                                              ($a->status == 'dipinjam' ? 'bg-warning-subtle text-warning border-warning' : 'bg-danger-subtle text-danger border-danger');
                            @endphp
                            <span class="badge rounded-pill border {{ $a->jumlah_baik <= 0 ? 'bg-secondary-subtle text-secondary' : $statusClass }}">
                                {{ $a->jumlah_baik <= 0 ? 'Habis' : ucfirst($a->status) }}
                            </span>
                        </td>
                        <td class="text-center">
                            <button class="btn btn-sm btn-icon btn-outline-primary border-0 rounded-circle" data-bs-toggle="modal" data-bs-target="#edit{{ $a->id }}">
                                <i class="bi bi-pencil-fill"></i>
                            </button>
                            <form action="/admin/alat/delete/{{ $a->id }}" method="POST" class="d-inline">
                                @csrf
                                <button type="submit" class="btn btn-sm btn-icon btn-outline-danger border-0 rounded-circle" onclick="return confirm('Hapus alat?')">
                                    <i class="bi bi-trash-fill"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>

<style>
    .btn-icon { width: 32px; height: 32px; display: inline-flex; align-items: center; justify-content: center; }
    .btn-icon:hover { background: rgba(0,0,0,0.05); }
</style>
@endsection
