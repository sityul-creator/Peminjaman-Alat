<?php

namespace App\Http\Controllers\Admin;

use App\Models\Alat;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class AlatController extends Controller
{
    public function index()
    {
        $alat = Alat::all();
        return view('admin.alat', compact('alat'));
    }

    public function store(Request $request)
{
    $request->validate([
        'nama_alat' => 'required',
        'kode_alat' => 'required|unique:alat,kode_alat',
        'jumlah_baik' => 'required|integer',
        'jumlah_rusak' => 'required|integer',
        'status' => 'required',
    ]);

    $gambar = null;

    if ($request->hasFile('gambar')) {
        $gambar = $request->file('gambar')->store('alat', 'public');
    }

    Alat::create([
        'nama_alat' => $request->nama_alat,
        'kode_alat' => $request->kode_alat,
        'jumlah_baik' => $request->jumlah_baik,
        'jumlah_rusak' => $request->jumlah_rusak,
        'status' => $request->status,
        'deskripsi' => $request->deskripsi,
        'gambar' => $gambar
    ]);

    return redirect('/admin/alat')->with('success', 'Data alat berhasil ditambahkan');
}

    public function update(Request $request, $id)
    {
        $alat = Alat::find($id);

        if ($request->hasFile('gambar')) {
            $gambar = $request->file('gambar')->store('alat', 'public');
        } else {
            $gambar = $alat->gambar;
        }

$request->validate([
    'nama_alat' => 'required',
    'kode_alat' => 'required',
    'jumlah_baik' => 'required',
    'jumlah_rusak' => 'required',
    'status' => 'required',
]);

$alat->update([
    'nama_alat' => $request->nama_alat,
    'kode_alat' => $request->kode_alat,
    'jumlah_baik' => $request->jumlah_baik,
    'jumlah_rusak' => $request->jumlah_rusak,
    'status' => $request->status,
    'deskripsi' => $request->deskripsi,
    'gambar' => $gambar
]);
        return back()->with('success', 'Alat diupdate');
    }

    public function delete($id)
    {
        Alat::find($id)->delete();
        return back()->with('success', 'Alat dihapus');
    }
}
