<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;

class AuthController extends Controller
{

    public function loginPeminjam()
{
    return view('auth.login'); // halaman login peminjam
}

public function loginAdmin()
{
    return view('auth.login_admin'); // halaman login admin
}

public function loginPetugas()
{
    return view('auth.login_petugas'); // halaman login petugas
}

public function register()
{
    return view('auth.register'); // halaman register peminjam
}


public function prosesLoginPeminjam(Request $request) //proses login peminjam
{
    $data = $request->only('email', 'password');

    if (Auth::attempt($data)) {
        if (Auth::user()->role == 'peminjam') {
            return redirect('/peminjam/dashboard');
        } else {
            Auth::logout();
            return back()->with('error', 'Bukan akun peminjam!');
        }
    }

    return back()->with('error', 'Email atau password salah!');
}

public function prosesLoginAdmin(Request $request) //proses login admin
{
    $data = $request->only('email', 'password');

    if (Auth::attempt($data)) {
        if (Auth::user()->role == 'admin') {
            return redirect('/admin/dashboard');
        } else {
            Auth::logout();
            return back()->with('error', 'Bukan akun admin!');
        }
    }

    return back()->with('error', 'Email atau password salah!');
}

public function prosesLoginPetugas(Request $request) //proses login petugas
{
    $data = $request->only('email', 'password');

    if (Auth::attempt($data)) {
        if (Auth::user()->role == 'petugas') {
            return redirect('/petugas/dashboard');
        } else {
            Auth::logout();
            return back()->with('error', 'Bukan akun petugas!');
        }
    }

    return back()->with('error', 'Email atau password salah!');
}

public function prosesRegister(Request $request)
{
    $request->validate([
        'name' => 'required',
        'email' => 'required|email|unique:users',
        'password' => 'required|min:6',
    ]);

    // SIMPAN USER
    $user = User::create([
        'name' => $request->name,
        'email' => $request->email,
        'password' => Hash::make($request->password),
        'role' => 'peminjam' // default peminjam
    ]);

    // AUTO LOGIN
    Auth::login($user);

    // REDIRECT KE DASHBOARD PEMINJAM
    return redirect('/peminjam/dashboard');
}
}
