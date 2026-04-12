<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\Peminjaman;
use Carbon\Carbon;

class PengembalianController extends Controller
{
    public function index()
    {
        $pengembalian = Peminjaman::with('user', 'alat')
                    ->where('status', 'selesai') // ✅ disamakan
                    ->latest()
                    ->get();

        return view('admin.pengembalian', compact('pengembalian'));
    }

    public function kembali(Request $request, $id)
    {
        $p = Peminjaman::with('alat')->findOrFail($id);

        $today = Carbon::now();
        $deadline = Carbon::parse($p->tanggal_kembali);
        $kondisi = strtolower($request->kondisi);
        $denda = 0;

        // 🔥 DENDA TELAT
        if ($today->gt($deadline)) {
            $telat = $deadline->diffInDays($today);
            $denda += $telat * 5000;
        }

        // 🔥 DENDA RUSAK
        if ($kondisi == 'rusak' && $p->alat && $p->alat->harga) {
            $denda += $p->alat->harga * $p->jumlah;
        }

        // ✅ UPDATE PEMINJAMAN (FIX DI SINI)
        $p->update([
            'tanggal_dikembalikan' => $today,
            'status' => 'selesai', // ✅ FIX
            'denda' => $denda,
            'kondisi_barang' => $kondisi,
            'catatan' => $request->catatan,
        ]);

        // 🔥 UPDATE STOK
        $alat = $p->alat;
        if ($alat) {
            if ($kondisi == 'rusak') {
                $alat->jumlah_rusak += $p->jumlah;
            } else {
                $alat->jumlah_baik += $p->jumlah;
            }

            if ($alat->jumlah_baik > 0) {
                $alat->status = 'tersedia';
            }

            $alat->save();
        }

        return back()->with('success', 'Berhasil dikembalikan! Denda: Rp ' . number_format($denda));
    }
}
