@extends('dashboard')

@section('content')
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Detail Barang</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-4">
    <h3>Detail Barang</h3>

    <table class="table table-bordered">
        <tr>
            <th>Nama Barang</th>
            <td>{{ $barang->NamaBarang }}</td>
        </tr>
        <tr>
            <th>Harga</th>
            <td>Rp {{ number_format($barang->Harga) }}</td>
        </tr>
        <tr>
            <th>Stok</th>
            <td>{{ $barang->Stok }}</td>
        </tr>
        <tr>
            <th>Foto</th>
            <td>
                @if($barang->Foto)
                    <img src="{{ asset('storage/'.$barang->Foto) }}" width="150">
                @else
                    -
                @endif
            </td>
        </tr>
        <tr>
            <th>Deskripsi</th>
            <td>{{ $barang->Deskripsi }}</td>
        </tr>
    </table>

    <a href="{{ route('barangs.index') }}" class="btn btn-secondary">Kembali</a>
</div>

</body>
</html>
@endsection