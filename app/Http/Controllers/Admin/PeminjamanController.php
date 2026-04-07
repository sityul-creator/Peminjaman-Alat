<?php

namespace App\Http\Controllers\Admin;

use App\Models\Peminjaman;
use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Alat;
use Illuminate\Http\Request;

class PeminjamanController extends Controller
{
    public function index()
    {
        $peminjaman = Peminjaman::with('user', 'alat')->get();
        $user = User::where('role', 'peminjam')->get();
        $alat = Alat::all();

        return view('admin.peminjaman', compact('peminjaman', 'user', 'alat'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'user_id' => 'required',
            'alat_id' => 'required',
            'jumlah' => 'required|integer|min:1',
            'tanggal_pinjam' => 'required|date',
            'tanggal_kembali' => 'required|date|after_or_equal:tanggal_pinjam',
        ]);

        $alat = Alat::find($request->alat_id);

        // CEK STOK
        if ($alat->jumlah_baik < $request->jumlah) {
            return back()->with('error', 'Stok tidak cukup!');
        }

        // SIMPAN PEMINJAMAN
        Peminjaman::create([
            'user_id' => $request->user_id,
            'alat_id' => $request->alat_id,
            'jumlah' => $request->jumlah,
            'tanggal_pinjam' => $request->tanggal_pinjam,
            'tanggal_kembali' => $request->tanggal_kembali,
            'status' => 'dipinjam',
        ]);

        // KURANGI STOK
        $alat->jumlah_baik -= $request->jumlah;
        $alat->save();

        return back()->with('success', 'Peminjaman berhasil!');
    }

    public function delete($id)
    {
        $p = Peminjaman::find($id);

        if ($p) {
            // BALIKIN STOK
            $alat = Alat::find($p->alat_id);
            $alat->jumlah_baik += $p->jumlah;
            $alat->save();

            $p->delete();
        }

        return back()->with('success', 'Data dihapus');
    }
}
