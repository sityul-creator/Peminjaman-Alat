@extends('layouts.admin')

@section('content')
<div class="container-fluid py-4">
    <div class="row">
        <div class="col-12">
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-header bg-white py-3 border-0 d-flex align-items-center justify-content-between">
                    <h5 class="fw-bold text-dark mb-0">
                        <i class="bi bi-people-fill me-2 text-primary"></i> Manajemen User & Petugas
                    </h5>
                    <button class="btn btn-primary rounded-pill px-4 shadow-sm" data-bs-toggle="modal" data-bs-target="#modalTambah">
                        <i class="bi bi-plus-lg me-1"></i>
                    </button>
                </div>

                <div class="card-body">
                    @if(session('success'))
                        <div class="alert alert-success border-0 shadow-sm rounded-3 alert-dismissible fade show" role="alert">
                            <i class="bi bi-check-circle-fill me-2"></i> {{ session('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif

                    <div class="table-responsive">
                        <table class="table table-hover align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th class="ps-4 py-3 text-muted fw-semibold">Nama</th>
                                    <th class="py-3 text-muted fw-semibold">Email</th>
                                    <th class="py-3 text-muted fw-semibold">Role</th>
                                    <th class="py-3 text-muted fw-semibold">Terdaftar</th>
                                    <th class="py-3 text-muted fw-semibold text-end pe-4" width="200px">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($users as $user)
                                <tr>
                                    <td class="ps-4 fw-medium text-dark">{{ $user->name }}</td>
                                    <td><span class="text-muted">{{ $user->email }}</span></td>
                                    <td>
                                        @if($user->role == 'petugas')
                                            <span class="badge bg-info text-dark fw-normal rounded-pill px-3">Petugas</span>
                                        @else
                                            <span class="badge bg-light text-secondary fw-normal border rounded-pill px-3">Peminjam</span>
                                        @endif
                                    </td>
                                    <td>
                                        <span class="text-muted small">{{ $user->created_at->format('d M Y') }}</span>
                                    </td>
                                    <td class="text-end pe-4">
                                        <div class="d-flex justify-content-end gap-2">
                                            <button class="btn btn-outline-warning btn-sm rounded-pill px-3" data-bs-toggle="modal" data-bs-target="#edit{{ $user->id }}">
                                                <i class="bi bi-pencil-square"></i>
                                            </button>
                                            <form action="/admin/user/delete/{{ $user->id }}" method="POST" class="d-inline">
                                                @csrf
                                                <button class="btn btn-outline-danger btn-sm rounded-pill px-3" onclick="return confirm('Hapus user ini?')">
                                                    <i class="bi bi-trash"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>

                                {{-- MODAL EDIT --}}
                                <div class="modal fade" id="edit{{ $user->id }}" tabindex="-1" aria-hidden="true">
                                    <div class="modal-dialog modal-dialog-centered">
                                        <div class="modal-content border-0 shadow rounded-4">
                                            <form action="/admin/user/update/{{ $user->id }}" method="POST">
                                                @csrf
                                                <div class="modal-header border-0 pb-0">
                                                    <h5 class="fw-bold mt-2">Edit Data User</h5>
                                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                </div>
                                                <div class="modal-body px-4 py-3">
                                                    <div class="mb-3">
                                                        <label class="form-label small fw-bold">Nama Lengkap</label>
                                                        <input type="text" name="name" value="{{ $user->name }}" class="form-control rounded-3" required>
                                                    </div>
                                                    <div class="mb-3">
                                                        <label class="form-label small fw-bold">Email</label>
                                                        <input type="email" name="email" value="{{ $user->email }}" class="form-control rounded-3" required>
                                                    </div>
                                                    <div class="mb-3">
                                                        <label class="form-label small fw-bold">Role</label>
                                                        <select name="role" class="form-select rounded-3" required>
                                                            <option value="peminjam" {{ $user->role == 'peminjam' ? 'selected' : '' }}>Peminjam</option>
                                                            <option value="petugas" {{ $user->role == 'petugas' ? 'selected' : '' }}>Petugas</option>
                                                        </select>
                                                    </div>
                                                    <div class="mb-2">
                                                        <label class="form-label small fw-bold">Password Baru (Opsional)</label>
                                                        <input type="password" name="password" class="form-control rounded-3" placeholder="Isi jika ingin ganti password">
                                                    </div>
                                                </div>
                                                <div class="modal-footer border-0 px-4 pb-4">
                                                    <button type="button" class="btn btn-light rounded-pill px-4" data-bs-dismiss="modal">Batal</button>
                                                    <button type="submit" class="btn btn-warning rounded-pill px-4 fw-bold">Simpan Perubahan</button>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                                @empty
                                <tr>
                                    <td colspan="5" class="text-center py-5 text-muted">Belum ada data user.</td>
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

{{-- MODAL TAMBAH --}}
<div class="modal fade" id="modalTambah" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow rounded-4">
            <form action="/admin/user/store" method="POST">
                @csrf
                <div class="modal-header border-0 pb-0">
                    <h5 class="fw-bold mt-2 text-primary">Tambah User Baru</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body px-4 py-3">
                    <div class="mb-3">
                        <label class="form-label small fw-bold">Nama Lengkap</label>
                        <input type="text" name="name" class="form-control rounded-3" placeholder="Nama user" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold">Email</label>
                        <input type="email" name="email" class="form-control rounded-3" placeholder="email@contoh.com" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold">Role</label>
                        <select name="role" class="form-select rounded-3" required>
                            <option value="peminjam">Peminjam</option>
                            <option value="petugas">Petugas</option>
                        </select>
                    </div>
                    <div class="mb-2">
                        <label class="form-label small fw-bold">Password</label>
                        <input type="password" name="password" class="form-control rounded-3" placeholder="Buat password" required>
                    </div>
                </div>
                <div class="modal-footer border-0 px-4 pb-4">
                    <button type="button" class="btn btn-light rounded-pill px-4" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary rounded-pill px-4 fw-bold shadow-sm">Simpan User</button>
                </div>
            </form>
        </div>
    </div>
</div>

<style>
    .table thead th { font-size: 0.85rem; text-transform: uppercase; letter-spacing: 0.5px; }
    .form-control:focus, .form-select:focus { box-shadow: none; border-color: #0d6efd; }
    .btn-outline-warning:hover { color: #fff; }
</style>
@endsection
