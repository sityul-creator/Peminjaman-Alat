<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\Peminjaman;
use App\Models\Alat;
use Carbon\Carbon;

class PengembalianController extends Controller
{
    public function index()
    {
        // yang belum dikembalikan
        $belum = Peminjaman::with('user', 'alat')
            ->where('status', 'dipinjam')
            ->get();

        // yang sudah dikembalikan
        $sudah = Peminjaman::with('user', 'alat')
            ->where('status', 'dikembalikan')
            ->get();

        return view('admin.pengembalian', compact('belum', 'sudah'));
    }

    public function kembali(Request $request, $id)
{
    $p = Peminjaman::findOrFail($id);
    $alat = Alat::find($p->alat_id);

    $today = Carbon::now();
    $deadline = Carbon::parse($p->tanggal_kembali);

    $kondisi = strtolower(trim($request->kondisi));

    // hitung telat
    $telat = $today->gt($deadline) ? $deadline->diffInDays($today) : 0;

    $denda = 0;

    // 🔥 denda telat
    if ($telat > 0) {
        $denda += $telat * 5000;
    }

    // 🔥 denda rusak = harga barang
    if ($kondisi == 'rusak') {
        $denda += $alat->harga * $p->jumlah;
    }

    // simpan
    $p->tanggal_dikembalikan = $today;
    $p->status = 'dikembalikan';
    $p->denda = $denda;
    $p->kondisi_barang = $kondisi;
    $p->catatan = $request->catatan;
    $p->save();

    // update stok
    if ($kondisi == 'baik') {
        $alat->jumlah_baik += $p->jumlah;
    } else {
        $alat->jumlah_rusak += $p->jumlah;
    }

    $alat->save();

    return back()->with('success', 'Barang dikembalikan. Denda: Rp ' . number_format($denda, 0, ',', '.'));
}
}
