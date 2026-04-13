@extends('layouts.petugas')

@section('content')
<div class="container py-4">
    <div class="row mb-4">
        <div class="col">
            <h2 class="fw-bold text-dark">Panel Petugas 🛡️</h2>
            <p class="text-muted">Kelola permintaan peminjaman dan pengembalian alat di sini.</p>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-md-4">
            <div class="card border-0 shadow-sm bg-warning text-dark h-100">
                <div class="card-body">
                    <h6 class="text-uppercase fw-bold opacity-75">Perlu Disetujui</h6>
                    <h2 class="display-5 fw-bold">{{ $perlu_disetujui }}</h2>
                    <a href="{{ route('petugas.pinjam_index') }}" class="btn btn-sm btn-light mt-2 shadow-sm">Lihat Daftar</a>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card border-0 shadow-sm bg-primary text-white h-100">
                <div class="card-body">
                    <h6 class="text-uppercase fw-bold opacity-75">Sedang Dipinjam</h6>
                    <h2 class="display-5 fw-bold">{{ $sedang_dipinjam }}</h2>
                    <a href="{{ route('petugas.kembali.index') }}" class="btn btn-sm btn-outline-light mt-2">Kelola Kembali</a>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card border-0 shadow-sm bg-dark text-white h-100">
                <div class="card-body">
                    <h6 class="text-uppercase fw-bold opacity-75">Total Jenis Alat</h6>
                    <h2 class="display-5 fw-bold">{{ $total_alat }}</h2>
                    <small>Jumlah item di gudang</small>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
