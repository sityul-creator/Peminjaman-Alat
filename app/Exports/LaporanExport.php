<?php

namespace App\Exports;

use App\Models\Peminjaman;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class LaporanExport implements FromCollection, WithHeadings
{
    public function collection()
    {
        return Peminjaman::with('user','alat')
            ->where('status','selesai')
            ->get()
            ->map(function($item){
                return [
                    'Peminjam' => $item->user->name,
                    'Alat' => $item->alat->nama_alat,
                    'Jumlah' => $item->jumlah,
                    'Tanggal Pinjam' => $item->tanggal_pinjam,
                    'Tanggal Kembali' => $item->tanggal_real_kembali,
                    'Kondisi' => $item->kondisi_barang,
                    'Denda' => $item->denda,
                ];
            });
    }

    public function headings(): array
    {
        return [
            'Peminjam',
            'Alat',
            'Jumlah',
            'Tanggal Pinjam',
            'Tanggal Kembali',
            'Kondisi',
            'Denda'
        ];
    }
}
