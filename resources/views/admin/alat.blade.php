@extends('layouts.admin')

@section('content')
<div class="container-fluid py-4">
    <div class="row">
        <div class="col-12">
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-header bg-white py-3 border-0 d-flex align-items-center justify-content-between">
                    <h5 class="fw-bold text-dark mb-0">
                        <i class="bi bi-box-seam-fill me-2 text-primary"></i> Data Alat & Barang
                    </h5>
                    {{-- TOMBOL TAMBAH --}}
                    <button class="btn btn-primary rounded-pill px-4 shadow-sm" data-bs-toggle="modal" data-bs-target="#tambah">
                        <i class="bi bi-plus-lg me-1"></i>
                    </button>
                </div>

                <div class="card-body">
                    {{-- ALERT SUCCESS --}}
                    @if(session('success'))
                        <div class="alert alert-success border-0 shadow-sm rounded-3 alert-dismissible fade show" role="alert">
                            <i class="bi bi-check-circle-fill me-2"></i> {{ session('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif

                    {{-- ALERT ERROR --}}
                    @if ($errors->any())
                        <div class="alert alert-danger border-0 shadow-sm rounded-3 alert-dismissible fade show" role="alert">
                            <ul class="mb-0">
                                @foreach ($errors->all() as $error)
                                    <li><i class="bi bi-exclamation-triangle-fill me-2"></i> {{ $error }}</li>
                                @endforeach
                            </ul>
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif

                    {{-- TABEL --}}
                    <div class="table-responsive">
                        <table class="table table-hover align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th class="ps-4">Gambar</th>
                                    <th>Nama Alat</th>
                                    <th>Kode</th>
                                    <th class="text-center">Kondisi</th>
                                    <th>Status</th>
                                    <th>Deskripsi</th>
                                    <th class="text-end pe-4" width="160px">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($alat as $a)
                                <tr>
                                    <td class="ps-4">
                                        @if($a->gambar)
                                            <img src="{{ asset('storage/'.$a->gambar) }}" class="rounded-3 shadow-sm border" width="60" height="60" style="object-fit: cover;">
                                        @else
                                            <div class="bg-light rounded-3 d-flex align-items-center justify-content-center border" style="width: 60px; height: 60px;">
                                                <i class="bi bi-image text-muted"></i>
                                            </div>
                                        @endif
                                    </td>
                                    <td>
                                        <div class="fw-bold text-dark">{{ $a->nama_alat }}</div>
                                    </td>
                                    <td><code class="text-primary fw-medium">{{ $a->kode_alat }}</code></td>
                                    <td class="text-center">
                                        <div class="d-flex justify-content-center gap-2">
                                            <span class="badge bg-success-subtle text-success border border-success-subtle rounded-pill px-2">
                                                <i class="bi bi-check-circle me-1"></i>{{ $a->jumlah_baik }}
                                            </span>
                                            <span class="badge bg-danger-subtle text-danger border border-danger-subtle rounded-pill px-2">
                                                <i class="bi bi-x-circle me-1"></i>{{ $a->jumlah_rusak }}
                                            </span>
                                        </div>
                                    </td>
                                    <td>
                                        @if($a->status == 'tersedia')
                                            <span class="badge bg-success rounded-pill px-3">Tersedia</span>
                                        @elseif($a->status == 'dipinjam')
                                            <span class="badge bg-warning text-dark rounded-pill px-3">Dipinjam</span>
                                        @else
                                            <span class="badge bg-danger rounded-pill px-3">Rusak</span>
                                        @endif
                                    </td>
                                    <td>
                                        <small class="text-muted d-inline-block text-truncate" style="max-width: 150px;">
                                            {{ $a->deskripsi ?: '-' }}
                                        </small>
                                    </td>
                                    <td class="text-end pe-4">
                                        <div class="d-flex justify-content-end gap-2">
                                            <button class="btn btn-outline-warning btn-sm rounded-pill px-3" data-bs-toggle="modal" data-bs-target="#edit{{ $a->id }}">
                                                <i class="bi bi-pencil-square"></i>
                                            </button>
                                            <form action="/admin/alat/delete/{{ $a->id }}" method="POST" class="d-inline">
                                                @csrf
                                                <button class="btn btn-outline-danger btn-sm rounded-pill px-3" onclick="return confirm('Yakin hapus alat ini?')">
                                                    <i class="bi bi-trash"></i> 
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>

                                {{-- MODAL EDIT --}}
                                <div class="modal fade" id="edit{{ $a->id }}" tabindex="-1" aria-hidden="true">
                                    <div class="modal-dialog modal-dialog-centered">
                                        <div class="modal-content border-0 shadow rounded-4">
                                            <form action="/admin/alat/update/{{ $a->id }}" method="POST" enctype="multipart/form-data">
                                                @csrf
                                                <div class="modal-header border-0 pb-0">
                                                    <h5 class="fw-bold mt-2">Edit Detail Alat</h5>
                                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                </div>
                                                <div class="modal-body px-4 py-3">
                                                    <div class="row g-3">
                                                        <div class="col-md-6">
                                                            <label class="form-label small fw-bold">Nama Alat</label>
                                                            <input type="text" name="nama_alat" value="{{ $a->nama_alat }}" required class="form-control rounded-3">
                                                        </div>
                                                        <div class="col-md-6">
                                                            <label class="form-label small fw-bold">Kode Alat</label>
                                                            <input type="text" name="kode_alat" value="{{ $a->kode_alat }}" required class="form-control rounded-3">
                                                        </div>
                                                        <div class="col-md-6">
                                                            <label class="form-label small fw-bold text-success">Jumlah Baik</label>
                                                            <input type="number" name="jumlah_baik" value="{{ $a->jumlah_baik }}" required class="form-control rounded-3">
                                                        </div>
                                                        <div class="col-md-6">
                                                            <label class="form-label small fw-bold text-danger">Jumlah Rusak</label>
                                                            <input type="number" name="jumlah_rusak" value="{{ $a->jumlah_rusak }}" required class="form-control rounded-3">
                                                        </div>
                                                        <div class="col-12">
                                                            <label class="form-label small fw-bold">Status Ketersediaan</label>
                                                            <select name="status" class="form-select rounded-3" required>
                                                                <option value="tersedia" {{ $a->status == 'tersedia' ? 'selected' : '' }}>Tersedia</option>
                                                                <option value="dipinjam" {{ $a->status == 'dipinjam' ? 'selected' : '' }}>Dipinjam</option>
                                                                <option value="rusak" {{ $a->status == 'rusak' ? 'selected' : '' }}>Rusak</option>
                                                            </select>
                                                        </div>
                                                        <div class="col-12">
                                                            <label class="form-label small fw-bold">Deskripsi</label>
                                                            <textarea name="deskripsi" rows="3" class="form-control rounded-3">{{ $a->deskripsi }}</textarea>
                                                        </div>
                                                        <div class="col-12">
                                                            <label class="form-label small fw-bold">Ganti Gambar (Opsional)</label>
                                                            <input type="file" name="gambar" class="form-control rounded-3">
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="modal-footer border-0 px-4 pb-4">
                                                    <button type="button" class="btn btn-light rounded-pill px-4" data-bs-dismiss="modal">Batal</button>
                                                    <button type="submit" class="btn btn-warning rounded-pill px-4 fw-bold">Update Data</button>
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
        </div>
    </div>
</div>

{{-- MODAL TAMBAH --}}
<div class="modal fade" id="tambah" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow rounded-4">
            <form action="/admin/alat/store" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="modal-header border-0 pb-0">
                    <h5 class="fw-bold mt-2 text-primary">Tambah Alat Baru</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body px-4 py-3">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label small fw-bold">Nama Alat</label>
                            <input type="text" name="nama_alat" value="{{ old('nama_alat') }}" required class="form-control rounded-3" placeholder="Contoh: Kamera DSLR">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-bold">Kode Alat</label>
                            <input type="text" name="kode_alat" value="{{ old('kode_alat') }}" required class="form-control rounded-3" placeholder="KODE-001">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-bold">Jumlah Baik</label>
                            <input type="number" name="jumlah_baik" value="{{ old('jumlah_baik') }}" required class="form-control rounded-3" placeholder="0">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-bold">Jumlah Rusak</label>
                            <input type="number" name="jumlah_rusak" value="{{ old('jumlah_rusak') }}" required class="form-control rounded-3" placeholder="0">
                        </div>
                        <div class="col-12">
                            <label class="form-label small fw-bold">Status Awal</label>
                            <select name="status" class="form-select rounded-3" required>
                                <option value="">-- Pilih Status --</option>
                                <option value="tersedia">Tersedia</option>
                                <option value="dipinjam">Dipinjam</option>
                                <option value="rusak">Rusak</option>
                            </select>
                        </div>
                        <div class="col-12">
                            <label class="form-label small fw-bold">Deskripsi Singkat</label>
                            <textarea name="deskripsi" rows="2" class="form-control rounded-3" placeholder="Spesifikasi singkat alat">{{ old('deskripsi') }}</textarea>
                        </div>
                        <div class="col-12">
                            <label class="form-label small fw-bold">Unggah Gambar</label>
                            <input type="file" name="gambar" class="form-control rounded-3">
                        </div>
                    </div>
                </div>
                <div class="modal-footer border-0 px-4 pb-4">
                    <button type="button" class="btn btn-light rounded-pill px-4" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary rounded-pill px-4 fw-bold shadow-sm">Simpan Alat</button>
                </div>
            </form>
        </div>
    </div>
</div>

<style>
    .table thead th { font-size: 0.85rem; letter-spacing: 0.5px; text-transform: uppercase; }
    .form-control:focus, .form-select:focus { box-shadow: none; border-color: #4318FF; }
    .btn-outline-warning:hover { color: #fff; }
</style>
@endsection
