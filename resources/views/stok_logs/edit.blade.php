@extends('dashboard')

@section('content')
<div class="container mt-4">

    <h3>Edit Stok</h3>

    <form method="POST" action="{{ route('stok_logs.update', $stokLog->id) }}">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label class="form-label">Barang</label>
            <select name="barang_id" class="form-control" required>
                @foreach($barangs as $barang)
                    <option value="{{ $barang->id }}"
                        {{ $stokLog->barang_id == $barang->id ? 'selected' : '' }}>
                        {{ $barang->nama }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label class="form-label">Jumlah</label>
            <input type="number" name="jumlah"
                   value="{{ $stokLog->jumlah }}"
                   class="form-control" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Tipe</label>
            <select name="tipe" class="form-control" required>
                <option value="masuk" {{ $stokLog->tipe == 'masuk' ? 'selected' : '' }}>
                    Masuk
                </option>
                <option value="keluar" {{ $stokLog->tipe == 'keluar' ? 'selected' : '' }}>
                    Keluar
                </option>
            </select>
        </div>

        <button type="submit" class="btn btn-primary">
            Update
        </button>
        <a href="{{ route('stok_logs.index') }}" class="btn btn-secondary">
            Kembali
        </a>

    </form>

</div>
@endsection
