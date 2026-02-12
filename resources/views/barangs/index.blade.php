@extends('dashboard')

@section('content')
<div class="container mt-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3>Data Barang</h3>
        <div>
            <a href="{{ route('barangs.export.excel') }}" class="btn btn-success btn-sm">
                <i class="bi bi-file-excel"></i> Excel
            </a>
            <a href="{{ route('barangs.export.pdf') }}" class="btn btn-danger btn-sm">
                <i class="bi bi-file-pdf"></i> PDF
            </a>
            <a href="{{ route('barangs.create') }}" class="btn btn-primary btn-sm">
                <i class="bi bi-plus-circle"></i> Tambah
            </a>
        </div>
    </div>

    <!-- FILTER FORM -->
    <div class="card mb-4">
        <div class="card-header bg-light">
            <h5 class="mb-0">Filter & Pencarian</h5>
        </div>
        <div class="card-body">
            <form method="GET" action="{{ route('barangs.index') }}">
                <div class="row g-3">
                    <div class="col-md-3">
                        <input type="text" name="search" class="form-control" 
                               placeholder="Cari nama barang..." value="{{ request('search') }}">
                    </div>
                    <div class="col-md-3">
                        <select name="kategori_id" class="form-select">
                            <option value="">Semua Kategori</option>
                            @foreach($kategoris as $kategori)
                                <option value="{{ $kategori->KategoriID }}" 
                                    {{ request('kategori_id') == $kategori->KategoriID ? 'selected' : '' }}>
                                    {{ $kategori->NamaKategori }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-2">
                        <input type="number" name="stok_min" class="form-control" 
                               placeholder="Stok min" value="{{ request('stok_min') }}">
                    </div>
                    <div class="col-md-2">
                        <input type="number" name="stok_max" class="form-control" 
                               placeholder="Stok max" value="{{ request('stok_max') }}">
                    </div>
                    <div class="col-md-2">
                        <select name="sort" class="form-select">
                            <option value="latest" {{ request('sort') == 'latest' ? 'selected' : '' }}>Terbaru</option>
                            <option value="nama_asc" {{ request('sort') == 'nama_asc' ? 'selected' : '' }}>Nama A-Z</option>
                            <option value="nama_desc" {{ request('sort') == 'nama_desc' ? 'selected' : '' }}>Nama Z-A</option>
                            <option value="stok_asc" {{ request('sort') == 'stok_asc' ? 'selected' : '' }}>Stok Terendah</option>
                            <option value="stok_desc" {{ request('sort') == 'stok_desc' ? 'selected' : '' }}>Stok Tertinggi</option>
                            <option value="harga_asc" {{ request('sort') == 'harga_asc' ? 'selected' : '' }}>Harga Terendah</option>
                            <option value="harga_desc" {{ request('sort') == 'harga_desc' ? 'selected' : '' }}>Harga Tertinggi</option>
                        </select>
                    </div>
                </div>
                <div class="row mt-3">
                    <div class="col-md-12">
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-filter"></i> Filter
                        </button>
                        <a href="{{ route('barangs.index') }}" class="btn btn-secondary">
                            Reset
                        </a>
                    </div>
                </div>
            </form>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if(request()->hasAny(['search', 'kategori_id', 'stok_min', 'stok_max']))
    <div class="alert alert-info">
        <strong>Filter Aktif:</strong>
        @if(request('search'))
            | Pencarian: "{{ request('search') }}"
        @endif
        @if(request('kategori_id'))
            @php
                $kategoriFilter = $kategoris->firstWhere('KategoriID', request('kategori_id'));
            @endphp
            | Kategori: {{ $kategoriFilter->NamaKategori ?? '' }}
        @endif
        @if(request('stok_min'))
            | Stok Min: {{ request('stok_min') }}
        @endif
        @if(request('stok_max'))
            | Stok Max: {{ request('stok_max') }}
        @endif
        <span class="float-end">Total: {{ $barangs->total() }} data</span>
    </div>
    @endif

    <!-- TABLE -->
    <div class="card">
        <div class="card-body table-responsive">
            <table class="table table-bordered table-hover">
                <thead class="table-dark">
                    <tr>
                        <th>No</th>
                        <th>Nama Barang</th>
                        <th>Kategori</th>
                        <th>Harga</th>
                        <th>Stok</th>
                        <th>Foto</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($barangs as $barang)
                    <tr>
                        <td>{{ ($barangs->currentPage() - 1) * $barangs->perPage() + $loop->iteration }}</td>
                        <td>{{ $barang->NamaBarang }}</td>
                        <td>
                            <span class="badge bg-info">
                                {{ $barang->kategori->NamaKategori ?? '-' }}
                            </span>
                        </td>
                        <td>Rp {{ number_format($barang->Harga) }}</td>
                        <td>
                            <span class="badge {{ $barang->Stok < 10 ? 'bg-danger' : 'bg-success' }}">
                                {{ $barang->Stok }}
                            </span>
                        </td>
                        <td>
                            @if($barang->Foto)
                                <img src="{{ asset('storage/'.$barang->Foto) }}" width="60" height="60" class="img-thumbnail">
                            @else
                                <span class="text-muted">-</span>
                            @endif
                        </td>
                        <td>
                            <a href="{{ route('barangs.edit', $barang->BarangID) }}" class="btn btn-warning btn-sm">
                                <i class="bi bi-pencil"></i>
                            </a>
                            <form action="{{ route('barangs.destroy', $barang->BarangID) }}" method="POST" class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button onclick="return confirm('Hapus data?')" class="btn btn-danger btn-sm">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="text-center text-muted py-4">
                            Tidak ada data barang
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
            
            @if($barangs->hasPages())
            <div class="d-flex justify-content-between align-items-center mt-3">
                <div class="text-muted">
                    Menampilkan {{ $barangs->firstItem() }} - {{ $barangs->lastItem() }} dari {{ $barangs->total() }} data
                </div>
                <div>
                    {{ $barangs->links() }}
                </div>
            </div>
            @endif
        </div>
    </div>
</div>

<!-- Add Bootstrap Icons -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
@endsection