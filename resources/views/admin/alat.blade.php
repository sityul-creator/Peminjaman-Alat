@extends('layouts.admin')

@section('content')
<div class="container-fluid py-4">

    {{-- ✅ NOTIF --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show">
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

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

                    {{-- MODAL EDIT --}}
                    <div class="modal fade" id="edit{{ $a->id }}" tabindex="-1">
                        <div class="modal-dialog">
                            <div class="modal-content rounded-4 border-0">
                                <form action="/admin/alat/update/{{ $a->id }}" method="POST" enctype="multipart/form-data">
                                    @csrf
                                    <div class="modal-header">
                                        <h5 class="modal-title">Edit Alat</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                    </div>
                                    <div class="modal-body">
                                        {{-- ✅ VALIDASI EDIT --}}
                                        @if ($errors->any())
                                            <div class="alert alert-danger">
                                                <ul class="mb-0">
                                                    @foreach ($errors->all() as $error)
                                                        <li>{{ $error }}</li>
                                                    @endforeach
                                                </ul>
                                            </div>
                                        @endif

                                        <div class="mb-3">
                                            <label>Nama Alat</label>
                                            <input type="text" name="nama_alat" class="form-control" value="{{ $a->nama_alat }}">
                                        </div>
                                        <div class="mb-3">
                                            <label>Harga</label>
                                            <input type="number" name="harga_alat" class="form-control" value="{{ $a->harga_alat }}">
                                        </div>
                                        <div class="mb-3">
                                            <label>Jumlah Baik</label>
                                            <input type="number" name="jumlah_baik" class="form-control" value="{{ $a->jumlah_baik }}">
                                        </div>
                                        <div class="mb-3">
                                            <label>Jumlah Rusak</label>
                                            <input type="number" name="jumlah_rusak" class="form-control" value="{{ $a->jumlah_rusak }}">
                                        </div>
                                        <div class="mb-3">
                                            <label>Status</label>
                                            <select name="status" class="form-control">
                                                <option value="tersedia" {{ $a->status == 'tersedia' ? 'selected' : '' }}>Tersedia</option>
                                                <option value="dipinjam" {{ $a->status == 'dipinjam' ? 'selected' : '' }}>Dipinjam</option>
                                                <option value="rusak" {{ $a->status == 'rusak' ? 'selected' : '' }}>Rusak</option>
                                            </select>
                                        </div>
                                        <div class="mb-3">
                                            <label>Deskripsi</label>
                                            <textarea name="deskripsi" class="form-control">{{ $a->deskripsi }}</textarea>
                                        </div>
                                        <div class="mb-3">
                                            <label>Gambar (opsional)</label>
                                            <input type="file" name="gambar" class="form-control">
                                        </div>
                                    </div>
                                    <div class="modal-footer">
                                        <button type="submit" class="btn btn-primary">Update</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>

{{-- MODAL TAMBAH --}}
<div class="modal fade" id="tambah" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content rounded-4 border-0">
            <form action="/admin/alat/store" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title fw-bold">Tambah Alat</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    {{-- VALIDASI TAMBAH --}}
                    @if ($errors->any())
                        <div class="alert alert-danger">
                            <ul class="mb-0">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif
                    <div class="mb-3">
                        <label>Nama Alat</label>
                        <input type="text" name="nama_alat" class="form-control" value="{{ old('nama_alat') }}">
                    </div>
                    <div class="mb-3">
                        <label>Harga</label>
                        <input type="number" name="harga_alat" class="form-control" value="{{ old('harga_alat') }}">
                    </div>
                    <div class="mb-3">
                        <label>Jumlah Baik</label>
                        <input type="number" name="jumlah_baik" class="form-control" value="{{ old('jumlah_baik') }}">
                    </div>
                    <div class="mb-3">
                        <label>Jumlah Rusak</label>
                        <input type="number" name="jumlah_rusak" class="form-control" value="{{ old('jumlah_rusak') }}">
                    </div>
                    <div class="mb-3">
                        <label>Status</label>
                        <select name="status" class="form-control">
                            <option value="tersedia">Tersedia</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label>Deskripsi</label>
                        <textarea name="deskripsi" class="form-control">{{ old('deskripsi') }}</textarea>
                    </div>
                    <div class="mb-3">
                        <label>Gambar</label>
                        <input type="file" name="gambar" class="form-control">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="submit" class="btn btn-primary rounded-pill px-4">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>

<style>
.btn-icon { width: 32px; height: 32px; display: inline-flex; align-items: center; justify-content: center; }
.btn-icon:hover { background: rgba(0,0,0,0.05); }
</style>
@endsection
