@extends('layouts.admin')

@section('content')
<div class="container-fluid py-4">
    <div class="row">
        <div class="col-12">
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-header bg-white py-3 border-0 d-flex align-items-center justify-content-between">
                    <h5 class="fw-bold text-dark mb-0">
                        <i class="bi bi-journal-bookmark-fill me-2 text-primary"></i> Data Peminjaman Alat
                    </h5>
                    {{-- TOMBOL PINJAM --}}
                    <button class="btn btn-primary rounded-pill px-4 shadow-sm" data-bs-toggle="modal" data-bs-target="#tambah">
                        <i class="bi bi-plus-lg me-1"></i>
                    </button>
                </div>

                <div class="card-body">
                    {{-- NOTIFIKASI --}}
                    @if(session('success'))
                        <div class="alert alert-success border-0 shadow-sm rounded-3 alert-dismissible fade show">
                            <i class="bi bi-check-circle-fill me-2"></i> {{ session('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                    @if(session('error'))
                        <div class="alert alert-danger border-0 shadow-sm rounded-3 alert-dismissible fade show">
                            <i class="bi bi-exclamation-triangle-fill me-2"></i> {{ session('error') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                    {{-- TABEL --}}
                    <div class="table-responsive">
                        <table class="table table-hover align-middle">
                            <thead class="table-light text-muted small">
                                <tr>
                                    <th class="ps-4">Peminjam</th>
                                    <th>Alat</th>
                                    <th class="text-center">Qty</th>
                                    <th>Tgl Pinjam</th>
                                    <th>Deadline</th>
                                    <th>Status</th>
                                    <th class="text-end pe-4">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($peminjaman as $p)
                                <tr>
                                    <td class="ps-4">
                                        <div class="fw-bold text-dark">{{ $p->user->name ?? '-' }}</div>
                                        <small class="text-muted small">User ID: #{{ $p->user->id ?? '0' }}</small>
                                    </td>
                                    <td>
                                        <span class="fw-medium">{{ $p->alat->nama_alat ?? '-' }}</span>
                                    </td>
                                    <td class="text-center">
                                        <span class="badge bg-info-subtle text-info border border-info-subtle rounded-pill px-3">
                                            {{ $p->jumlah }}
                                        </span>
                                    </td>
                                    <td>{{ \Carbon\Carbon::parse($p->tanggal_pinjam)->format('d/m/Y') }}</td>
                                    <td>
                                        <span class="text-{{ \Carbon\Carbon::parse($p->tanggal_kembali)->isPast() && $p->status != 'dikembalikan' ? 'danger fw-bold' : 'muted' }}">
                                            {{ \Carbon\Carbon::parse($p->tanggal_kembali)->format('d/m/Y') }}
                                        </span>
                                    </td>
                                    <td>
                                        @if($p->status == 'dikembalikan')
                                            <span class="badge bg-success-subtle text-success border border-success-subtle rounded-pill px-3">
                                                <i class="bi bi-check-all me-1"></i> Dikembalikan
                                            </span>
                                        @else
                                            <span class="badge bg-warning-subtle text-warning-emphasis border border-warning-subtle rounded-pill px-3">
                                                <i class="bi bi-clock-history me-1"></i> Dipinjam
                                            </span>
                                        @endif
                                    </td>
                                    <td class="text-end pe-4">
                                        <div class="d-flex justify-content-end gap-2">
                                            @if($p->status == 'dipinjam')
                                                <button class="btn btn-success btn-sm rounded-pill px-3 shadow-sm"
                                                        data-bs-toggle="modal"
                                                        data-bs-target="#modalKembali"
                                                        onclick="prepareReturn('{{ $p->id }}', '{{ $p->alat->nama_alat }}')">
                                                    <i class="bi bi-arrow-return-left me-1"></i> Kembalikan
                                                </button>
                                            @endif

                                            <form action="/admin/peminjaman/delete/{{ $p->id }}" method="POST">
                                                @csrf
                                                @method('DELETE')
                                                <button class="btn btn-outline-danger btn-sm rounded-circle shadow-sm" onclick="return confirm('Hapus data peminjaman ini?')">
                                                    <i class="bi bi-trash"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="7" class="text-center py-5 text-muted">
                                        <i class="bi bi-inbox fs-1 d-block mb-2"></i>
                                        Belum ada data peminjaman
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

{{-- MODAL TAMBAH (PINJAM) --}}
<div class="modal fade" id="tambah" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow rounded-4">
            <form action="/admin/peminjaman/store" method="POST">
                @csrf
                <div class="modal-header border-0 pb-0">
                    <h5 class="fw-bold mt-2 text-primary">Buat Peminjaman Alat</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body px-4 py-3">
                    <div class="mb-3">
                        <label class="form-label small fw-bold text-muted">Pilih Peminjam (User)</label>
                        <select name="user_id" class="form-select rounded-3 border-light bg-light" required>
                            @foreach($user as $u)
                                <option value="{{ $u->id }}">{{ $u->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold text-muted">Pilih Alat</label>
                        <select name="alat_id" class="form-select rounded-3 border-light bg-light" required>
                            @foreach($alat as $a)
                                <option value="{{ $a->id }}" {{ $a->jumlah_baik == 0 ? 'disabled' : '' }}>
                                    {{ $a->nama_alat }} (Tersedia: {{ $a->jumlah_baik }})
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="row g-3">
                        <div class="col-md-12 mb-2">
                            <label class="form-label small fw-bold text-muted">Jumlah Pinjam</label>
                            <input type="number" name="jumlah" class="form-control rounded-3" min="1" required placeholder="0">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label small fw-bold text-muted">Tanggal Pinjam</label>
                            <input type="date" name="tanggal_pinjam" class="form-control rounded-3" required value="{{ date('Y-m-d') }}">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label small fw-bold text-muted">Deadline Kembali</label>
                            <input type="date" name="tanggal_kembali" class="form-control rounded-3" required>
                        </div>
                    </div>
                </div>
                <div class="modal-footer border-0 px-4 pb-4">
                    <button type="button" class="btn btn-light rounded-pill px-4" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary rounded-pill px-4 fw-bold shadow-sm">Simpan Peminjaman</button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- MODAL KEMBALI --}}
<div class="modal fade" id="modalKembali" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow rounded-4 overflow-hidden">
            <form id="formKembali" method="POST">
                @csrf
                <div class="modal-header bg-success text-white border-0 py-3">
                    <h5 class="modal-title fw-bold">Konfirmasi Pengembalian</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body px-4 py-4">
                    <div class="p-3 bg-light rounded-4 mb-4 border-start border-4 border-success">
                        <p id="textInfo" class="fw-bold text-dark mb-0"></p>
                    </div>

                    <div class="mb-3">
                        <label class="form-label small fw-bold">Kondisi Alat Saat Kembali</label>
                        <select name="kondisi" class="form-select rounded-3 shadow-sm border-light bg-light" required>
                            <option value="">-- Pilih Kondisi --</option>
                            <option value="baik">Baik (Sesuai)</option>
                            <option value="rusak">Rusak</option>
                            <option value="hilang">Hilang</option>
                        </select>
                    </div>
                    <div class="mb-2">
                        <label class="form-label small fw-bold">Catatan Tambahan</label>
                        <textarea name="catatan" class="form-control rounded-3" rows="3" placeholder="Contoh: Kondisi bersih, kembali tepat waktu..."></textarea>
                    </div>
                </div>
                <div class="modal-footer border-0 px-4 pb-4">
                    <button type="button" class="btn btn-light rounded-pill px-4" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-success rounded-pill px-4 fw-bold shadow-sm">Proses Kembali</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    function prepareReturn(id, namaAlat) {
        const form = document.getElementById('formKembali');
        form.action = '/admin/pengembalian/' + id;
        const textInfo = document.getElementById('textInfo');
        textInfo.innerHTML = '<i class="bi bi-info-circle-fill me-2"></i>Alat: ' + namaAlat;
    }
</script>

<style>
    .table thead th { font-size: 0.85rem; letter-spacing: 0.5px; text-transform: uppercase; }
    .form-control:focus, .form-select:focus { box-shadow: none; border-color: #4318FF; background: #fff !important; }
    .badge { font-weight: 600; font-size: 0.75rem; }
    .bg-info-subtle { background-color: rgba(13, 202, 240, 0.15) !important; }
    .bg-success-subtle { background-color: rgba(25, 135, 84, 0.15) !important; }
    .bg-warning-subtle { background-color: rgba(255, 193, 7, 0.15) !important; }
</style>
@endsection
