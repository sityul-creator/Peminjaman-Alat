<?php

namespace App\Http\Controllers\Admin;

use App\Models\Alat;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Storage;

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
            'nama_alat'    => 'required',
            'harga_alat'   => 'required|numeric',
            'jumlah_baik'  => 'required|integer',
            'jumlah_rusak' => 'required|integer',
            'status'       => 'required',
            'gambar'       => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        // Logika Status Otomatis
        $status = $request->jumlah_baik <= 0 ? 'dipinjam' : $request->status;

        $gambarPath = null;
        if ($request->hasFile('gambar')) {
            $gambarPath = $request->file('gambar')->store('alat', 'public');
        }

        Alat::create([
            'nama_alat'    => $request->nama_alat,
            'harga_alat'   => $request->harga_alat,
            'jumlah_baik'  => $request->jumlah_baik,
            'jumlah_rusak' => $request->jumlah_rusak,
            'status'       => $status,
            'deskripsi'    => $request->deskripsi,
            'gambar'       => $gambarPath
        ]);

        return redirect('/admin/alat')->with('success', 'Data alat berhasil ditambahkan');
    }

    public function update(Request $request, $id)
    {
        $alat = Alat::findOrFail($id);

        $request->validate([
            'nama_alat'    => 'required',
            'harga_alat'   => 'required|numeric',
            'jumlah_baik'  => 'required|integer',
            'jumlah_rusak' => 'required|integer',
            'gambar'       => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $data = $request->only(['nama_alat', 'harga_alat', 'jumlah_baik', 'jumlah_rusak', 'deskripsi']);

        // Logika Status Otomatis saat Update
        if ($request->jumlah_baik <= 0) {
            $data['status'] = 'dipinjam';
        } else {
            $data['status'] = $request->status;
        }

        if ($request->hasFile('gambar')) {
            if ($alat->gambar) {
                Storage::disk('public')->delete($alat->gambar);
            }
            $data['gambar'] = $request->file('gambar')->store('alat', 'public');
        }

        $alat->update($data);

        return back()->with('success', 'Data alat berhasil diperbarui');
    }

    public function delete($id)
    {
        $alat = Alat::findOrFail($id);
        if ($alat->gambar) {
            Storage::disk('public')->delete($alat->gambar);
        }
        $alat->delete();
        return back()->with('success', 'Alat berhasil dihapus');
    }
}
