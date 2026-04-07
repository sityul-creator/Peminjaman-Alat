<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\AlatController;
use App\Http\Controllers\Admin\PeminjamanController;
use App\Http\Controllers\Admin\PengembalianController;
use App\Http\Controllers\AuthController;

Route::get('/', function () {
    return view('welcome');
});

Auth::routes();

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');

//login
Route::get('/login', [AuthController::class, 'loginPeminjam']);
Route::get('/login_admin', [AuthController::class, 'loginAdmin']);
Route::get('/login_petugas', [AuthController::class, 'loginPetugas']);
Route::post('/register', [AuthController::class, 'register']);

// proses login
Route::post('/login_admin', [AuthController::class, 'prosesLoginAdmin']);
Route::post('/login_petugas', [AuthController::class, 'prosesLoginPetugas']);
Route::post('/login', [AuthController::class, 'prosesLoginPeminjam']);
Route::post('/register', [AuthController::class, 'prosesRegister']);

//
Route::get('/dashboard_admin', function () {
    return "Dashboard Admin";
})->middleware('cekrole:admin');

Route::get('/dashboard_petugas', function () {
    return "Dashboard Petugas";
})->middleware('cekrole:petugas');

Route::get('/dashboard_peminjam', function () {
    return "Dashboard Peminjam";
})->middleware('cekrole:peminjam');

//Admin
Route::get('/admin/dashboard', [AdminController::class, 'dashboard']);
Route::get('/admin/user', [UserController::class, 'index']);
Route::get('/admin/user/create', [UserController::class, 'create']);
Route::post('/admin/user/store', [UserController::class, 'store']);
Route::post('/admin/user/update/{id}', [UserController::class, 'update']);
Route::post('/admin/user/delete/{id}', [UserController::class, 'delete']);
//alat
Route::get('/admin/alat', [AlatController::class, 'index']);
Route::post('/admin/alat/store', [AlatController::class, 'store']);
Route::post('/admin/alat/update/{id}', [AlatController::class, 'update']);
Route::post('/admin/alat/delete/{id}', [AlatController::class, 'delete']);
//peminjamna
Route::get('/admin/peminjaman', [PeminjamanController::class, 'index']);
Route::post('/admin/peminjaman/store', [PeminjamanController::class, 'store']);
Route::post('/admin/peminjaman/delete/{id}', [PeminjamanController::class, 'delete']);
//penggembalian
Route::get('/admin/pengembalian', [PengembalianController::class, 'index']);
Route::post('/admin/pengembalian/{id}', [PengembalianController::class, 'kembali']);
