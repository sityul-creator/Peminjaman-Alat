<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Peminjaman extends Model
{
    protected $table = 'peminjaman';

    protected $fillable = [
    'user_id',
    'alat_id',
    'jumlah',
    'tanggal_pinjam',
    'tanggal_kembali',
    'tanggal_dikembalikan',
    'status',
    'denda',
    'kondisi_barang',
    'catatan',
    'catatan_peminjam' // 🔥 WAJIB
];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function alat()
    {
        return $this->belongsTo(Alat::class);
    }
}
