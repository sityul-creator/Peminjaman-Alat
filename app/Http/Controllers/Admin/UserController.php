<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;

class UserController extends Controller
{
    public function index()
    {
        // Mengambil semua user kecuali Admin
        $users = User::whereIn('role', ['peminjam', 'petugas'])->get();
        return view('admin.user', compact('users'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:6',
            'role' => 'required|in:peminjam,petugas' // Validasi role
        ]);

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => bcrypt($request->password),
            'role' => $request->role
        ]);

        return back()->with('success', 'User ' . $request->role . ' berhasil ditambahkan');
    }

    public function update(Request $request, $id)
    {
        $user = User::findOrFail($id);

        $request->validate([
            'name' => 'required',
            'email' => 'required|email|unique:users,email,' . $id,
            'role' => 'required|in:peminjam,petugas'
        ]);

        $user->name = $request->name;
        $user->email = $request->email;
        $user->role = $request->role; // Update role

        if ($request->password) {
            $user->password = bcrypt($request->password);
        }

        $user->save();

        return back()->with('success', 'Data berhasil diperbarui');
    }

    public function delete($id)
    {
        User::findOrFail($id)->delete();
        return back()->with('success', 'User dihapus');
    }
}
