<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth; // <--- WAJIB ADA INI
use Symfony\Component\HttpFoundation\Response;

class CekRole
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next, ...$roles): Response
    {
        // 1. Cek apakah user sudah login
        if (!Auth::check()) {
            return redirect('/login');
        }

        // 2. Cek apakah role user ada di dalam daftar role yang diperbolehkan
        // Kita pakai in_array supaya bisa cek lebih dari satu role
        if (!in_array(Auth::user()->role, $roles)) {
            return redirect('/login')->with('error', 'Akses ditolak! Role Anda tidak sesuai.');
        }

        return $next($request);
    }
}
