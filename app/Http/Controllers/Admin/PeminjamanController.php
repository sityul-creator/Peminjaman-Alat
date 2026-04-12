<?php

namespace App\Http\Controllers\Admin;

use App\Models\Peminjaman;
use App\Models\User;
use App\Models\Alat;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class PeminjamanController extends Controller
{
    // Dashboard Monitoring Peminjaman (Hanya yang sedang dipinjam/proses)
    public function index()
    {
        // Ambil data yang belum selesai
        $peminjaman = Peminjaman::with('user', 'alat')
            ->whereIn('status', ['pending', 'dipinjam', 'proses_kembali'])
            ->latest()
            ->get();

        // Ambil data pendukung untuk Modal Tambah (agar tidak error undefined)
        $user = User::where('role', 'peminjam')->get();
        $alat = Alat::all();

        return view('admin.peminjaman', compact('peminjaman', 'user', 'alat'));
    }

    // Halaman Monitoring Pengembalian (Hanya yang sudah selesai)
    public function indexPengembalian()
    {
        $pengembalian = Peminjaman::with('user', 'alat')
            ->where('status', 'selesai')
            ->latest()
            ->get();

        return view('admin.pengembalian', compact('pengembalian'));
    }

    // Fungsi simpan tetap ada jika admin ingin membantu input manual
    public function store(Request $request)
    {
        $request->validate([
            'user_id' => 'required',
            'alat_id' => 'required',
            'jumlah' => 'required|integer|min:1',
            'tanggal_kembali' => 'required|date|after_or_equal:today',
        ]);

        $alat = Alat::findOrFail($request->alat_id);

        if ($alat->jumlah_baik < $request->jumlah) {
            return back()->with('error', 'Stok tidak cukup!');
        }

        Peminjaman::create([
            'user_id' => $request->user_id, // Menggunakan user_id dari input select
            'alat_id' => $request->alat_id,
            'jumlah' => $request->jumlah,
            'tanggal_pinjam' => now(),
            'tanggal_kembali' => $request->tanggal_kembali,
            'status' => 'dipinjam',
        ]);

        $alat->decrement('jumlah_baik', $request->jumlah);
        $alat->save();

        return back()->with('success', 'Berhasil mencatat peminjaman!');
    }
}
