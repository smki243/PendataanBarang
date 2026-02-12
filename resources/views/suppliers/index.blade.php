@extends('dashboard')

@section('content')
<div class="container mt-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3>Data Supplier</h3>
        <a href="{{ route('suppliers.create') }}" class="btn btn-primary btn-sm">
            <i class="bi bi-plus-circle"></i> Tambah Supplier
        </a>
    </div>

    <!-- SEARCH & FILTER FORM -->
    <div class="card mb-4">
        <div class="card-header bg-light">
            <h5 class="mb-0"><i class="bi bi-funnel"></i> Filter & Pencarian</h5>
        </div>
        <div class="card-body">
            <form method="GET" action="{{ route('suppliers.index') }}">
                <div class="row g-3">
                    <!-- Search Input -->
                    <div class="col-md-8">
                        <div class="input-group">
                            <span class="input-group-text"><i class="bi bi-search"></i></span>
                            <input type="text" 
                                   name="search" 
                                   class="form-control" 
                                   placeholder="Cari supplier (nama, email, telepon, alamat)..."
                                   value="{{ request('search') }}">
                        </div>
                    </div>
                    
                    <!-- Sorting -->
                    <div class="col-md-2">
                        <select name="sort" class="form-select">
                            <option value="latest" {{ request('sort') == 'latest' ? 'selected' : '' }}>Terbaru</option>
                            <option value="nama_asc" {{ request('sort') == 'nama_asc' ? 'selected' : '' }}>Nama A-Z</option>
                            <option value="nama_desc" {{ request('sort') == 'nama_desc' ? 'selected' : '' }}>Nama Z-A</option>
                        </select>
                    </div>
                    
                    <!-- Buttons -->
                    <div class="col-md-2">
                        <button type="submit" class="btn btn-primary w-100">
                            <i class="bi bi-search"></i> Cari
                        </button>
                    </div>
                </div>
                
                <!-- Reset Filter -->
                @if(request()->has('search'))
                <div class="row mt-3">
                    <div class="col-md-12">
                        <a href="{{ route('suppliers.index') }}" class="btn btn-secondary btn-sm">
                            <i class="bi bi-x-circle"></i> Reset Filter
                        </a>
                    </div>
                </div>
                @endif
            </form>
        </div>
    </div>

    <!-- Success Message -->
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="bi bi-check-circle"></i> {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <!-- Active Filter Info -->
    @if(request()->has('search') && !empty(request('search')))
    <div class="alert alert-info">
        <strong><i class="bi bi-info-circle"></i> Filter Aktif:</strong>
        Pencarian: "{{ request('search') }}"
        <span class="float-end">
            Ditemukan: {{ $suppliers->total() }} supplier
        </span>
    </div>
    @endif

    <!-- TABLE -->
    <div class="card">
        <div class="card-body table-responsive">
            @if($suppliers->count() > 0)
            <table class="table table-bordered table-hover">
                <thead class="table-dark">
                    <tr>
                        <th width="50">No</th>
                        <th>Nama Supplier</th>
                        <th>Email</th>
                        <th>Telepon</th>
                        <th>Alamat</th>
                        <th width="120">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($suppliers as $supplier)
                    <tr>
                        <td class="text-center">{{ ($suppliers->currentPage() - 1) * $suppliers->perPage() + $loop->iteration }}</td>
                        <td>
                            <strong>{{ $supplier->name }}</strong>
                        </td>
                        <td>
                            @if($supplier->email)
                                <a href="mailto:{{ $supplier->email }}" class="text-decoration-none">
                                    <i class="bi bi-envelope"></i> {{ $supplier->email }}
                                </a>
                            @else
                                <span class="text-muted">-</span>
                            @endif
                        </td>
                        <td>
                            @if($supplier->phone)
                                <a href="tel:{{ $supplier->phone }}" class="text-decoration-none">
                                    <i class="bi bi-telephone"></i> {{ $supplier->phone }}
                                </a>
                            @else
                                <span class="text-muted">-</span>
                            @endif
                        </td>
                        <td>
                            @if($supplier->address)
                                <span title="{{ $supplier->address }}">
                                    {{ Str::limit($supplier->address, 40) }}
                                </span>
                            @else
                                <span class="text-muted">-</span>
                            @endif
                        </td>
                        <td>
                            <div class="btn-group" role="group">
                                <a href="{{ route('suppliers.edit', $supplier->id) }}" 
                                   class="btn btn-warning btn-sm" title="Edit">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <form action="{{ route('suppliers.destroy', $supplier->id) }}" 
                                      method="POST" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button onclick="return confirm('Hapus supplier {{ $supplier->name }}?')" 
                                            class="btn btn-danger btn-sm" title="Hapus">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
            @else
            <!-- Empty State -->
            <div class="text-center py-5">
                <i class="bi bi-people" style="font-size: 4rem; color: #6c757d;"></i>
                <h4 class="mt-3 text-muted">Tidak ada data supplier</h4>
                <p class="text-muted">
                    @if(request()->has('search'))
                        Tidak ditemukan supplier dengan kata kunci "{{ request('search') }}"
                    @else
                        Belum ada supplier yang ditambahkan
                    @endif
                </p>
                @if(request()->has('search'))
                    <a href="{{ route('suppliers.index') }}" class="btn btn-outline-primary mt-2">
                        <i class="bi bi-list"></i> Tampilkan Semua Supplier
                    </a>
                @endif
            </div>
            @endif
            
            <!-- PAGINATION -->
            @if($suppliers->hasPages())
            <div class="d-flex justify-content-between align-items-center mt-3">
                <div class="text-muted">
                    Menampilkan {{ $suppliers->firstItem() }} - {{ $suppliers->lastItem() }} dari {{ $suppliers->total() }} supplier
                </div>
                <div>
                    {{ $suppliers->onEachSide(1)->links() }}
                </div>
            </div>
            @endif
        </div>
    </div>
</div>

<!-- Bootstrap Icons -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

<!-- CSS Tambahan -->
<style>
    .table th {
        font-weight: 600;
        background-color: #343a40;
        color: white;
    }
    .table td {
        vertical-align: middle;
    }
    .btn-group {
        gap: 5px;
    }
    .alert {
        border-radius: 8px;
        border: none;
    }
    .badge {
        font-size: 0.85em;
    }
    .text-decoration-none:hover {
        text-decoration: underline !important;
    }
</style>
@endsection