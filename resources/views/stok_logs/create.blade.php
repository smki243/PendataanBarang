@extends('dashboard')

@section('content')
<div class="container mt-4">

    <h3>Tambah Stok</h3>

    <form method="POST" action="{{ route('stok_logs.store') }}">
        @csrf

        <div class="mb-3">
            <label class="form-label">Barang</label>
            <select name="barang_id" class="form-control" required>
                <option value="">-- Pilih Barang --</option>
                @foreach ($barangs as $barang)
                    <option value="{{ $barang->BarangID }}">
                        {{ $barang->NamaBarang }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label class="form-label">Jumlah</label>
            <input type="number" name="jumlah" class="form-control" min="1" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Tipe</label>
            <select name="tipe" class="form-control" required>
                <option value="masuk">Masuk</option>
                <option value="keluar">Keluar</option>
            </select>
        </div>

        <button type="submit" class="btn btn-success">
            Simpan
        </button>
        <a href="{{ route('stok_logs.index') }}" class="btn btn-secondary">
            Kembali
        </a>
    </form>

</div>
@endsection
