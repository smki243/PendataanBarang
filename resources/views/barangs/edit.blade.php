@extends('dashboard')

@section('content')
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Edit Barang</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-4">
    <h3>Edit Barang</h3>

    <form action="{{ route('barangs.update', $barang->BarangID) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label>Kategori</label>
            <select name="KategoriID" class="form-control" required>
                @foreach ($kategoris as $kategori)
                    <option value="{{ $kategori->KategoriID }}"
                        {{ $barang->KategoriID == $kategori->KategoriID ? 'selected' : '' }}>
                        {{ $kategori->NamaKategori }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label>Nama Barang</label>
            <input type="text" name="NamaBarang" class="form-control"
                   value="{{ $barang->NamaBarang }}" required>
        </div>

        <div class="mb-3">
            <label>Harga</label>
            <input type="number" name="Harga" class="form-control"
                   value="{{ $barang->Harga }}" required>
        </div>

        <div class="mb-3">
            <label>Stok</label>
            <input type="number" name="Stok" class="form-control"
                   value="{{ $barang->Stok }}" required>
        </div>

        <div class="mb-3">
            <label>Foto</label><br>
            @if($barang->Foto)
                <img src="{{ asset('storage/'.$barang->Foto) }}" width="120" class="mb-2">
            @endif
            <input type="file" name="Foto" class="form-control">
        </div>

        <div class="mb-3">
            <label>Deskripsi</label>
            <textarea name="Deskripsi" class="form-control" rows="4" required>{{ $barang->Deskripsi }}</textarea>
        </div>

        <button type="submit" class="btn btn-success">Update</button>
        <a href="{{ route('barangs.index') }}" class="btn btn-secondary">Kembali</a>
    </form>
</div>

</body>
</html>
@endsection