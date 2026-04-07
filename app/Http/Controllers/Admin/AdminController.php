<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Alat;
use App\Models\Peminjaman;

class AdminController extends Controller
{
    public function dashboard()
    {
        // Statistik Utama
        $totalUser    = User::where('role', 'peminjam')->count();
        $totalAlat    = Alat::count();
        $totalPinjam  = Peminjaman::count();
        $totalKembali = Peminjaman::where('status', 'dikembalikan')->count();

        // Status Peminjaman Aktif
        $dipinjam     = Peminjaman::where('status', 'dipinjam')->count();
        $belumKembali = Peminjaman::where('status', 'dipinjam')->count();

        // Data untuk Tabel Aktivitas Terbaru (Ambil 5 data terakhir dengan relasi user & alat)
        $recentPeminjaman = Peminjaman::with(['user', 'alat'])
            ->latest()
            ->take(5)
            ->get();

        // Data untuk Alert Stok Kritis (Misal: stok kurang dari 5)
        $stokKritis = Alat::where('jumlah_baik', '<', 5)
            ->take(3)
            ->get();

        // Mengirimkan semua data ke view admin/dashboard.blade.php
        return view('admin.dashboard', compact(
            'totalUser',
            'totalAlat',
            'totalPinjam',
            'totalKembali',
            'dipinjam',
            'belumKembali',
            'recentPeminjaman',
            'stokKritis'
        ));
    }
}
