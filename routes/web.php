<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\AlatController;
use App\Http\Controllers\Admin\PeminjamanController;
use App\Http\Controllers\Peminjam\PeminjamController;
use App\Http\Controllers\Petugas\PetugasController;

Route::get('/', function () {
    return view('welcome');
});

Auth::routes();

// --- Route Login & Register ---
Route::get('/login', [AuthController::class, 'loginPeminjam'])->name('login');
Route::get('/login_admin', [AuthController::class, 'loginAdmin']);
Route::get('/login_petugas', [AuthController::class, 'loginPetugas']);

Route::post('/login_admin', [AuthController::class, 'prosesLoginAdmin']);
Route::post('/login_petugas', [AuthController::class, 'prosesLoginPetugas']);
Route::post('/login', [AuthController::class, 'prosesLoginPeminjam']);
Route::post('/register', [AuthController::class, 'prosesRegister']);

// ================= ADMIN (Role Monitoring & Master Data) =================
Route::middleware(['auth', 'cekrole:admin'])->prefix('admin')->group(function () {
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('admin.dashboard');

    // Kelola User
    Route::get('/user', [UserController::class, 'index'])->name('admin.user.index');
    Route::get('/user/create', [UserController::class, 'create']);
    Route::post('/user/store', [UserController::class, 'store']);
    Route::post('/user/update/{id}', [UserController::class, 'update']);
    Route::post('/user/delete/{id}', [UserController::class, 'delete']);

    // Kelola Alat
    Route::get('/alat', [AlatController::class, 'index'])->name('admin.alat.index');
    Route::post('/alat/store', [AlatController::class, 'store']);
    Route::post('/alat/update/{id}', [AlatController::class, 'update']);
    Route::post('/alat/delete/{id}', [AlatController::class, 'delete']);

    // Monitoring Peminjaman & Pengembalian (Hanya Lihat)
    Route::get('/peminjaman', [PeminjamanController::class, 'index'])->name('peminjaman.index');
    Route::post('/peminjaman/store', [PeminjamanController::class, 'store'])->name('peminjaman.store');
    Route::get('/pengembalian', [PeminjamanController::class, 'indexPengembalian'])->name('admin.pengembalian.index');
});

// ================= PETUGAS (Role Eksekutor / Lapangan) =================
Route::middleware(['auth', 'cekrole:petugas'])->prefix('petugas')->group(function () {
    Route::get('/dashboard', [PetugasController::class, 'dashboard'])->name('petugas.dashboard');

    // Persetujuan Peminjaman Baru
    Route::get('/persetujuan', [PetugasController::class, 'persetujuanPinjam'])->name('petugas.pinjam.index');
    Route::post('/setujui/{id}', [PetugasController::class, 'setujuiPinjam'])->name('petugas.pinjam.setujui');
    Route::post('/tolak/{id}', [PetugasController::class, 'tolakPinjam'])->name('petugas.pinjam.tolak');

    // Verifikasi Pengembalian & Input Denda
    Route::get('/pengembalian', [PetugasController::class, 'pengembalianIndex'])->name('petugas.kembali.index');
    Route::post('/kembali/proses/{id}', [PetugasController::class, 'setujuiKembali'])->name('petugas.kembali.proses');
    Route::post('/kembali/tolak/{id}', [PetugasController::class, 'tolakKembali'])->name('petugas.kembali.tolak');

    // Laporan & Ekspor
    Route::get('/laporan', [PetugasController::class, 'laporan'])->name('petugas.laporan');
    Route::get('/laporan/excel', [PetugasController::class, 'exportExcel'])->name('petugas.laporan.excel');
    Route::get('/laporan/pdf', [PetugasController::class, 'exportPDF'])->name('petugas.laporan.pdf');
});

// ================= PEMINJAM (Role User / Siswa) =================
Route::middleware(['auth', 'cekrole:peminjam'])->prefix('peminjam')->group(function () {
    Route::get('/dashboard', [PeminjamController::class, 'dashboard'])->name('peminjam.dashboard');
    Route::get('/alat', [PeminjamController::class, 'index'])->name('peminjam.alat.index');
    Route::post('/pinjam', [PeminjamController::class, 'storePinjam'])->name('peminjam.pinjam.store');
    Route::get('/riwayat', [PeminjamController::class, 'riwayat'])->name('peminjam.riwayat');

    // Alur Pengembalian (Hanya mengajukan, divalidasi Petugas)
    Route::post('/kembali/ajukan/{id}', [PeminjamController::class, 'ajukanKembali'])->name('peminjam.kembali.ajukan');
});
