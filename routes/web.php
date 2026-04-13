<?php

use Illuminate\Support\Facades\Route;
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

// ================= LOGIN =================
Route::get('/login', [AuthController::class, 'login'])->name('login');
Route::post('/login', [AuthController::class, 'loginProses']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// ================= REGISTER =================
Route::get('/register', [AuthController::class, 'register']);
Route::post('/register', [AuthController::class, 'prosesRegister']);


// ================= ADMIN =================
Route::middleware(['auth', 'cekrole:admin'])->prefix('admin')->group(function () {
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('admin.dashboard');

    Route::get('/user', [UserController::class, 'index']);
    Route::post('/user/store', [UserController::class, 'store']);
    Route::post('/user/update/{id}', [UserController::class, 'update']);
    Route::post('/user/delete/{id}', [UserController::class, 'delete']);

    Route::get('/alat', [AlatController::class, 'index']);
    Route::post('/alat/store', [AlatController::class, 'store']);
    Route::post('/alat/update/{id}', [AlatController::class, 'update']);
    Route::post('/alat/delete/{id}', [AlatController::class, 'delete']);

    Route::get('/peminjaman', [PeminjamanController::class, 'index']);
    Route::get('/pengembalian', [PeminjamanController::class, 'indexPengembalian']);
});


// ================= PETUGAS =================
Route::middleware(['auth', 'cekrole:petugas'])->prefix('petugas')->group(function () {

    Route::get('/dashboard', [PetugasController::class, 'dashboard'])
        ->name('petugas.dashboard');

    Route::get('/persetujuan', [PetugasController::class, 'persetujuanPinjam'])
        ->name('petugas.pinjam_index');

    Route::post('/setujui/{id}', [PetugasController::class, 'setujuiPinjam'])
        ->name('petugas.pinjam.setujui');

    Route::post('/tolak/{id}', [PetugasController::class, 'tolakPinjam'])
        ->name('petugas.pinjam.tolak');

    Route::get('/pengembalian', [PetugasController::class, 'pengembalianIndex'])
        ->name('petugas.kembali.index');

    Route::post('/kembali/proses/{id}', [PetugasController::class, 'setujuiKembali'])
        ->name('petugas.kembali.proses');

    Route::post('/kembali/tolak/{id}', [PetugasController::class, 'tolakKembali'])
        ->name('petugas.kembali.tolak');

    Route::get('/laporan', [PetugasController::class, 'laporan'])
        ->name('petugas.laporan');

    Route::get('/laporan/excel', [PetugasController::class, 'exportExcel'])
        ->name('petugas.laporan.excel');

    Route::get('/laporan/pdf', [PetugasController::class, 'exportPDF'])
        ->name('petugas.laporan.pdf');
});


// ================= PEMINJAM =================
Route::middleware(['auth', 'cekrole:peminjam'])->prefix('peminjam')->group(function () {
    Route::get('/dashboard', [PeminjamController::class, 'dashboard'])->name('peminjam.dashboard');

    Route::get('/alat', [PeminjamController::class, 'index'])->name('peminjam.alat_daftar');

    Route::post('/pinjam', [PeminjamController::class, 'storePinjam'])->name('peminjam.pinjam.store');

    Route::get('/riwayat', [PeminjamController::class, 'riwayat'])->name('peminjam.riwayat');

    Route::post('/kembali/ajukan/{id}', [PeminjamController::class, 'ajukanKembali'])->name('peminjam.kembali.ajukan');
});
