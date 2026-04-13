<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;

class AuthController extends Controller
{
    // ================= LOGIN =================
    public function login()
    {
        return view('auth.login');
    }

    public function loginProses(Request $request)
    {
        $data = $request->only('email', 'password');

        if (Auth::attempt($data)) {

            $request->session()->regenerate();

            // CEK ROLE
            if (auth()->user()->role == 'admin') {
                return redirect('/admin/dashboard');
            } elseif (auth()->user()->role == 'petugas') {
                return redirect('/petugas/dashboard');
            } else {
                return redirect('/peminjam/dashboard');
            }
        }

        return back()->with('error', 'Email atau password salah!');
    }

    // ================= REGISTER =================
    public function register()
    {
        return view('auth.register');
    }

    public function prosesRegister(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'email' => 'required|email|unique:users',
            'password' => 'required|min:6',
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => 'peminjam'
        ]);

        Auth::login($user);

        return redirect('/peminjam/dashboard');
    }

    // ================= LOGOUT =================
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/login');
    }
}
