<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Alat extends Model
{
    protected $table = 'alat';

    protected $fillable = [
        'nama_alat',
        'harga_alat',
        'jumlah_baik',
        'jumlah_rusak',
        'status',
        'deskripsi',
        'gambar'
    ];
}
