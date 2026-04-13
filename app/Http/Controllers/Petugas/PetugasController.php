<?php

namespace App\Http\Controllers\Petugas;

use App\Http\Controllers\Controller;
use App\Models\Peminjaman;
use App\Models\Alat;
use Carbon\Carbon;
use App\Exports\LaporanExport;
use Maatwebsite\Excel\Facades\Excel;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

class PetugasController extends Controller
{
    public function dashboard()
    {
        return view('petugas.dashboard', [
            'perlu_disetujui' => Peminjaman::where('status','pending')->count(),
            'sedang_dipinjam' => Peminjaman::whereIn('status',['dipinjam','proses_kembali'])->count(),
            'total_alat' => Alat::count()
        ]);
    }

    public function persetujuanPinjam()
    {
        $pinjaman = Peminjaman::with('user','alat')
            ->where('status','pending')->get();

        return view('petugas.pinjam_index', compact('pinjaman'));
    }

    public function setujuiPinjam($id)
    {
        $p = Peminjaman::findOrFail($id);
        $alat = Alat::findOrFail($p->alat_id);

        if ($alat->jumlah_baik < $p->jumlah) {
            return back()->with('error','Stok habis!');
        }

        $p->update([
            'status' => 'dipinjam',
            'tanggal_pinjam' => now()
        ]);

        $alat->decrement('jumlah_baik', $p->jumlah);

        return back()->with('success','Disetujui');
    }

    public function tolakPinjam($id)
    {
        Peminjaman::findOrFail($id)
            ->update(['status'=>'ditolak']);

        return back()->with('info','Ditolak');
    }

    public function pengembalianIndex()
    {
        $pinjaman = Peminjaman::with('user','alat')
            ->whereIn('status',['dipinjam','proses_kembali'])
            ->get();

        return view('petugas.pengembalian_index', compact('pinjaman'));
    }

    public function setujuiKembali(Request $request, $id)
{
    $p = Peminjaman::findOrFail($id);
    $alat = Alat::findOrFail($p->alat_id);

    // Ambil tanggal
    $deadline = Carbon::parse($p->tanggal_kembali)->startOfDay();
    $hari_ini = Carbon::now()->startOfDay();

    $denda_telat = 0;

    if ($hari_ini->gt($deadline)) {
        $selisih_hari = $deadline->diffInDays($hari_ini);
        $denda_telat = $selisih_hari * 5000;
    }

    $denda_fisik = $request->input('denda_kerusakan', 0);
    $total_denda = $denda_telat + $denda_fisik;

    // 🔥 AMBIL DATA YANG BENAR
    $jumlahBaik = $p->jumlah_baik ?? 0;
    $jumlahRusak = $p->jumlah_rusak ?? 0;

    // 🔥 UPDATE STOK SESUAI KONDISI ASLI
    if ($jumlahBaik > 0) {
        $alat->increment('jumlah_baik', $jumlahBaik);
    }

    if ($jumlahRusak > 0) {
        $alat->increment('jumlah_rusak', $jumlahRusak);
    }

    // UPDATE PEMINJAMAN
    $p->update([
        'status' => 'selesai',
        'tanggal_dikembalikan' => now(),
        'tanggal_real_kembali' => now(),
        'denda' => $total_denda,
        'kondisi_barang' => $jumlahRusak > 0 ? 'rusak' : 'baik'
    ]);

    return back()->with('success', 'Berhasil! Total denda: Rp ' . number_format($total_denda, 0, ',', '.'));
}

    public function tolakKembali($id)
    {
        Peminjaman::findOrFail($id)
            ->update(['status'=>'dipinjam']);

        return back()->with('info','Pengembalian ditolak');
    }

    public function laporan()
{
    $data = \App\Models\Peminjaman::with('user','alat')
        ->where('status','selesai')
        ->latest()
        ->get();

    $total_denda = $data->sum('denda');

    return view('petugas.laporan', compact('data','total_denda'));
}

public function exportExcel()
{
    return Excel::download(new LaporanExport, 'laporan.xlsx');
}
public function exportPDF()
{
    $data = \App\Models\Peminjaman::with('user','alat')
        ->where('status','selesai')
        ->get();

    $pdf = Pdf::loadView('petugas.laporan_pdf', compact('data'));
    return $pdf->download('laporan.pdf');
}
}
