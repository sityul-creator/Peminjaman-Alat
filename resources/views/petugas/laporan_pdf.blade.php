<!DOCTYPE html>
<html>
<head>
    <title>Laporan</title>
    <style>
        body { font-family: sans-serif; }
        table {
            width: 100%;
            border-collapse: collapse;
        }
        table, th, td {
            border: 1px solid black;
        }
        th, td {
            padding: 6px;
            text-align: center;
        }
    </style>
</head>
<body>

<h3 style="text-align:center;">LAPORAN PENGEMBALIAN</h3>

<table>
    <tr>
        <th>No</th>
        <th>Peminjam</th>
        <th>Alat</th>
        <th>Jumlah</th>
        <th>Kondisi</th>
        <th>Denda</th>
    </tr>

    @foreach($data as $item)
    <tr>
        <td>{{ $loop->iteration }}</td>
        <td>{{ $item->user->name }}</td>
        <td>{{ $item->alat->nama_alat }}</td>
        <td>{{ $item->jumlah }}</td>
        <td>{{ $item->kondisi_barang }}</td>
        <td>{{ number_format($item->denda,0,',','.') }}</td>
    </tr>
    @endforeach
</table>

</body>
</html>
