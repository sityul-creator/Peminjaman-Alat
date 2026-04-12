<?php

namespace App\Http\Controllers\Peminjam;

use App\Http\Controllers\Controller;
use App\Models\Alat;
use App\Models\Peminjaman;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class PeminjamController extends Controller
{
    public function dashboard()
    {
        $user_id = Auth::id();

        return view('peminjam.dashboard', [
            'total_pinjam' => Peminjaman::where('user_id', $user_id)->count(),
            'belum_kembali' => Peminjaman::where('user_id', $user_id)
                                ->whereIn('status', ['dipinjam','proses_kembali'])->count(),
            'total_denda' => Peminjaman::where('user_id', $user_id)->sum('denda'),
        ]);
    }

    public function index()
    {
        return view('peminjam.alat_daftar', [
            'alat' => Alat::all()
        ]);
    }

    public function storePinjam(Request $request)
    {
        $request->validate([
            'alat_id' => 'required|exists:alat,id',
            'jumlah' => 'required|integer|min:1',
            'tanggal_kembali' => 'required|date',
        ]);

        $alat = Alat::findOrFail($request->alat_id);

        if ($alat->jumlah_baik < $request->jumlah) {
            return back()->with('error', 'Stok tidak cukup!');
        }

        Peminjaman::create([
            'user_id' => Auth::id(),
            'alat_id' => $request->alat_id,
            'jumlah' => $request->jumlah,
            'tanggal_pinjam' => now(),
            'tanggal_kembali' => $request->tanggal_kembali,
            'status' => 'pending',
            'denda' => 0,
        ]);

        return redirect()->route('peminjam.riwayat')
            ->with('success', 'Menunggu persetujuan petugas');
    }

    public function riwayat()
{
    $pinjaman = Peminjaman::with('alat')
        ->where('user_id', Auth::id())
        ->latest()
        ->get();

    foreach ($pinjaman as $p) {
        if ($p->status == 'selesai') {
            // Jika sudah selesai, tampilkan denda yang sudah FIX di database
            $p->denda_estimasi = $p->denda;
        } else if (in_array($p->status, ['dipinjam', 'proses_kembali'])) {
            // Jika masih dipinjam, tampilkan estimasi denda telat saja
            $deadline = Carbon::parse($p->tanggal_kembali)->startOfDay();
            $hari_ini = now()->startOfDay();

            $p->denda_estimasi = 0;
            if ($hari_ini->gt($deadline)) {
                $p->denda_estimasi = $hari_ini->diffInDays($deadline) * 5000;
            }
        } else {
            $p->denda_estimasi = 0;
        }
    }

    return view('peminjam.riwayat', compact('pinjaman'));
}

    public function ajukanKembali(Request $request, $id)
    {
        $pinjam = Peminjaman::where('id', $id)
            ->where('user_id', Auth::id())
            ->firstOrFail();

        $pinjam->update([
            'status' => 'proses_kembali',
            'catatan_peminjam' => $request->kondisi
        ]);

        return back()->with('success', 'Menunggu persetujuan petugas');
    }
}
