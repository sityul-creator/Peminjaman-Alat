@extends('layouts.petugas')

@section('content')
<div class="container py-4">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold">📊 Laporan Pengembalian</h3>
            <p class="text-muted mb-0">Data peminjaman yang sudah selesai</p>
        </div>

        <a href="{{ route('petugas.laporan.excel') }}" class="btn btn-success">
    Export Excel
</a>
<a href="{{ route('petugas.laporan.pdf') }}" class="btn btn-danger">
    Export PDF
</a>
        <span class="badge bg-success px-3 py-2 rounded-pill">
            Total Denda: Rp {{ number_format($total_denda,0,',','.') }}
        </span>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="table-responsive p-3">
            <table class="table table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th>No</th>
                        <th>Peminjam</th>
                        <th>Alat</th>
                        <th>Jumlah</th>
                        <th>Tgl Pinjam</th>
                        <th>Tgl Kembali</th>
                        <th>Kondisi</th>
                        <th>Denda</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($data as $item)
                    <tr>
                        <td>{{ $loop->iteration }}</td>

                        <td>
                            <div class="fw-bold">{{ $item->user->name }}</div>
                        </td>

                        <td>{{ $item->alat->nama_alat }}</td>

                        <td>
                            <span class="badge bg-dark">
                                {{ $item->jumlah }} Unit
                            </span>
                        </td>

                        <td>{{ \Carbon\Carbon::parse($item->tanggal_pinjam)->format('d M Y') }}</td>

                        <td>
                            {{ \Carbon\Carbon::parse($item->tanggal_real_kembali)->format('d M Y') }}
                        </td>

                        <td>
                            @if($item->kondisi_barang == 'baik')
                                <span class="badge bg-success">Baik</span>
                            @elseif($item->kondisi_barang == 'rusak')
                                <span class="badge bg-warning text-dark">Rusak</span>
                            @elseif($item->kondisi_barang == 'hilang')
                                <span class="badge bg-danger">Hilang</span>
                            @endif
                        </td>

                        <td>
                            <span class="fw-bold text-danger">
                                Rp {{ number_format($item->denda,0,',','.') }}
                            </span>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" class="text-center text-muted py-4">
                            Belum ada data laporan
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>
@endsection
