@extends('dashboard')

@section('content')
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Kategori</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>

<div class="container mt-4">
    <h3>Edit Data Kategori</h3>

    <form action="{{ route('kategoris.update', $kategori->KategoriID) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label class="form-label">Nama Kategori</label>
            <input type="text"
                   name="NamaKategori"
                   class="form-control"
                   value="{{ $kategori->NamaKategori }}"
                   required>
        </div>

        <div class="mb-3">
            <label class="form-label">Deskripsi</label>
            <textarea name="Deskripsi"
                      class="form-control"
                      rows="4"
                      required>{{ $kategori->Deskripsi }}</textarea>
        </div>

        <button type="submit" class="btn btn-success">
            Update
        </button>

        <a href="{{ route('kategoris.index') }}" class="btn btn-secondary">
            Kembali
        </a>
    </form>
</div>

</body>
</html>
@endsection