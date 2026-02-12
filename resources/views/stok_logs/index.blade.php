@extends('dashboard')

@section('content')
<div class="container mt-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3>Riwayat Stok</h3>
        <a href="{{ route('stok_logs.create') }}" class="btn btn-primary btn-sm">
            <i class="bi bi-plus-circle"></i> Tambah Stok
        </a>
    </div>

    <!-- FILTER FORM -->
    <div class="card mb-4">
        <div class="card-header bg-light">
            <h5 class="mb-0">Filter Riwayat</h5>
        </div>
        <div class="card-body">
            <form method="GET" action="{{ route('stok_logs.index') }}">
                <div class="row g-3">
                    <div class="col-md-3">
                        <input type="text" name="search" class="form-control" 
                               placeholder="Cari nama barang..." value="{{ request('search') }}">
                    </div>
                    <div class="col-md-2">
                        <select name="tipe" class="form-select">
                            <option value="">Semua Tipe</option>
                            <option value="masuk" {{ request('tipe') == 'masuk' ? 'selected' : '' }}>Masuk</option>
                            <option value="keluar" {{ request('tipe') == 'keluar' ? 'selected' : '' }}>Keluar</option>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <input type="date" name="start_date" class="form-control" 
                               value="{{ request('start_date') }}">
                    </div>
                    <div class="col-md-3">
                        <input type="date" name="end_date" class="form-control" 
                               value="{{ request('end_date') }}">
                    </div>
                    <div class="col-md-1">
                        <select name="sort" class="form-select">
                            <option value="latest" {{ request('sort') == 'latest' ? 'selected' : '' }}>↓</option>
                            <option value="oldest" {{ request('sort') == 'oldest' ? 'selected' : '' }}>↑</option>
                        </select>
                    </div>
                </div>
                <div class="row mt-3">
                    <div class="col-md-12">
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-filter"></i> Filter
                        </button>
                        <a href="{{ route('stok_logs.index') }}" class="btn btn-secondary">
                            Reset
                        </a>
                    </div>
                </div>
            </form>
        </div>
    </div>

    @if(request()->hasAny(['search', 'tipe', 'start_date', 'end_date']))
    <div class="alert alert-info">
        <strong>Filter Aktif:</strong>
        @if(request('search'))
            | Pencarian: "{{ request('search') }}"
        @endif
        @if(request('tipe'))
            | Tipe: {{ ucfirst(request('tipe')) }}
        @endif
        @if(request('start_date'))
            | Dari: {{ request('start_date') }}
        @endif
        @if(request('end_date'))
            | Sampai: {{ request('end_date') }}
        @endif
        <span class="float-end">Total: {{ $stokLogs->total() }} data</span>
    </div>
    @endif

    <div class="card">
        <div class="card-body table-responsive">
            <table class="table table-bordered table-striped table-hover">
                <thead class="table-dark">
                    <tr class="text-center">
                        <th>No</th>
                        <th>Barang</th>
                        <th>User</th>
                        <th>Jumlah</th>
                        <th>Tipe</th>
                        <th>Tanggal</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($stokLogs as $log)
                    <tr class="text-center">
                        <td>{{ ($stokLogs->currentPage() - 1) * $stokLogs->perPage() + $loop->iteration }}</td>
                        <td>{{ $log->barang->NamaBarang ?? '-' }}</td>
                        <td>{{ $log->user->name ?? '-' }}</td>
                        <td>{{ $log->jumlah }}</td>
                        <td>
                            <span class="badge {{ $log->tipe == 'masuk' ? 'bg-success' : 'bg-danger' }}">
                                {{ strtoupper($log->tipe) }}
                            </span>
                        </td>
                        <td>{{ $log->created_at->format('d-m-Y H:i') }}</td>
                        <td>
                            <a href="{{ route('stok_logs.edit', $log->id) }}" class="btn btn-warning btn-sm">
                                <i class="bi bi-pencil"></i>
                            </a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="text-center text-muted py-4">
                            Tidak ada data riwayat stok
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
            
            @if($stokLogs->hasPages())
            <div class="d-flex justify-content-center mt-3">
                {{ $stokLogs->links() }}
            </div>
            @endif
        </div>
    </div>
</div>

<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
@endsection