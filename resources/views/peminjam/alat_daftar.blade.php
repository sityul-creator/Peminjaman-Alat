@extends('layouts.peminjam')

@section('content')
<style>
    .card { transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275); border-radius: 20px !important; }
    .card:hover { transform: translateY(-10px); box-shadow: 0 20px 30px rgba(0,0,0,0.1) !important; }
    .img-container { height: 220px; background-color: #eee; position: relative; }
    .status-badge { position: absolute; top: 15px; left: 15px; z-index: 1; }
    .price-box { background: #f8f9fa; border-left: 4px solid #0d6efd; padding: 10px; border-radius: 0 8px 8px 0; }
</style>

<div class="container py-5">
    <div class="mb-5 text-center">
   <h2 class="fw-bolder text-dark mb-2">Katalog Inventaris</h2>
<p class="text-muted">Pilih dan ajukan peminjaman barang berkualitas secara praktis.</p>
    </div>

    <div class="row row-cols-1 row-cols-md-3 g-4">
        @forelse($alat as $item)
            <div class="col">
                <div class="card h-100 border-0 shadow-sm {{ $item->jumlah_baik <= 0 ? 'bg-light' : '' }}">
                    <div class="img-container">
                        <img src="{{ $item->gambar ? (str_starts_with($item->gambar, 'http') ? $item->gambar : asset('storage/' . $item->gambar)) : 'https://via.placeholder.com/400x250?text=No+Image' }}"
                             class="card-img-top h-100 w-100 object-fit-cover" alt="{{ $item->nama_alat }}">

                        <div class="status-badge">
                            <span class="badge bg-white text-dark shadow-sm px-3 py-2 rounded-pill">
                                <i class="bi bi-clock text-primary me-1"></i> Durasi 1 Hari
                            </span>
                        </div>

                        @if($item->jumlah_baik <= 0)
                            <div class="position-absolute top-0 start-0 w-100 h-100 d-flex align-items-center justify-content-center" style="background: rgba(255,255,255,0.7);">
                                <span class="badge bg-danger fs-6 px-4 py-2 rounded-pill">STOK HABIS</span>
                            </div>
                        @endif
                    </div>

                    <div class="card-body p-4">
                        <h5 class="card-title fw-bold mb-3">{{ $item->nama_alat }}</h5>

                        <div class="price-box mb-3">
                            <p class="mb-1 small text-muted">Jaminan: <strong class="text-dark">Rp {{ number_format($item->harga_alat, 0, ',', '.') }}</strong></p>
                            <p class="mb-0 small text-muted">Denda: <strong class="text-danger">Rp 5.000 /hari</strong></p>
                        </div>

                        <p class="card-text text-muted small mb-4">{{ Str::limit($item->deskripsi, 60) }}</p>

                        <div class="d-flex align-items-center justify-content-between p-2 rounded-3 {{ $item->jumlah_baik > 0 ? 'bg-success-subtle' : 'bg-secondary-subtle' }}">
                            <span class="small fw-bold {{ $item->jumlah_baik > 0 ? 'text-success' : 'text-secondary' }}">
                                <i class="bi bi-box-seam me-1"></i> {{ $item->jumlah_baik > 0 ? $item->jumlah_baik . ' unit tersedia' : 'Tidak tersedia' }}
                            </span>
                        </div>
                    </div>

                    <div class="card-footer bg-white border-0 pb-4 px-4">
                        @if($item->jumlah_baik > 0)
                            <button class="btn btn-primary w-100 fw-bold rounded-pill shadow-sm py-2"
                                data-bs-toggle="modal"
                                data-bs-target="#pinjamModal{{ $item->id }}">
                                Ajukan Pinjam
                            </button>
                        @else
                            <button class="btn btn-outline-secondary w-100 rounded-pill" disabled>Stok Habis</button>
                        @endif
                    </div>
                </div>
            </div>

            {{-- ✅ MODAL (DITAMBAHKAN, TIDAK MENGUBAH KODE ASLI) --}}
           @if($item->jumlah_baik > 0)
<div class="modal fade" id="pinjamModal{{ $item->id }}" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">

            <form action="{{ route('peminjam.pinjam.store') }}" method="POST">
                @csrf

                <div class="modal-header">
                    <h5 class="modal-title">Ajukan Peminjaman</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">
                    <p><strong>{{ $item->nama_alat }}</strong></p>

                    <input type="hidden" name="alat_id" value="{{ $item->id }}">

                    {{-- ✅ JUMLAH --}}
                    <div class="mb-3">
                        <label>Jumlah Pinjam</label>
                        <input type="number" name="jumlah" class="form-control"
                               min="1" max="{{ $item->jumlah_baik }}" required>
                    </div>

                    {{-- ✅ TANGGAL OTOMATIS --}}
                    <div class="mb-3">
                        <label>Tanggal Pinjam</label>
                        <input type="date" name="tanggal_pinjam" class="form-control"
                               value="{{ date('Y-m-d') }}" readonly>
                    </div>

                    <div class="mb-3">
                        <label>Tanggal Kembali</label>
                        <input type="date" name="tanggal_kembali" class="form-control"
                               value="{{ date('Y-m-d', strtotime('+1 day')) }}" readonly>
                    </div>
                </div>

                <div class="modal-footer">
                    <button type="submit" class="btn btn-primary">
                        Ajukan
                    </button>
                </div>

            </form>

        </div>
    </div>
</div>
@endif

        @empty
            <div class="col-12 text-center py-5">
                <div class="display-1 text-muted opacity-25 mb-3"><i class="bi bi-music-note-slash"></i></div>
                <h5 class="text-muted">Belum ada alat musik tersedia saat ini.</h5>
            </div>
        @endforelse
    </div>
</div>
@endsection
