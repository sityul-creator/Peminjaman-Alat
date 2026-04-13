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
            'nama_alat'    => 'required|string|max:255',
            'harga_alat'   => 'required|numeric|min:0',
            'jumlah_baik'  => 'required|integer|min:0',
            'jumlah_rusak' => 'required|integer|min:0',
            'status'       => 'required|in:tersedia,dipinjam,rusak',
            'gambar'       => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ], [
            'nama_alat.required' => 'Nama alat wajib diisi!',
            'harga_alat.required' => 'Harga wajib diisi!',
            'jumlah_baik.required' => 'Jumlah baik wajib diisi!',
            'jumlah_rusak.required' => 'Jumlah rusak wajib diisi!',
            'status.required' => 'Status wajib dipilih!',
            'gambar.image' => 'File harus berupa gambar!',
        ]);

        // status otomatis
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

        return back()->with('success', 'Data alat berhasil ditambahkan');
    }

    public function update(Request $request, $id)
    {
        $alat = Alat::findOrFail($id);

        $request->validate([
            'nama_alat'    => 'required|string|max:255',
            'harga_alat'   => 'required|numeric|min:0',
            'jumlah_baik'  => 'required|integer|min:0',
            'jumlah_rusak' => 'required|integer|min:0',
            'status'       => 'required|in:tersedia,dipinjam,rusak',
            'gambar'       => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $data = $request->only([
            'nama_alat',
            'harga_alat',
            'jumlah_baik',
            'jumlah_rusak',
            'deskripsi',
            'status'
        ]);

        // status otomatis
        if ($request->jumlah_baik <= 0) {
            $data['status'] = 'dipinjam';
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
