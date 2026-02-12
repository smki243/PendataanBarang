@extends('dashboard')

@section('content')
<div class="container-fluid py-4">
    <div class="card card-primary">
        <div class="card-header">
            <h3 class="card-title"><i class="bi bi-clock-history me-2"></i>Aktivitas Terakhir</h3>
            <div class="card-tools">
                <span class="badge bg-primary">{{ $activities->count() }} aktivitas</span>
            </div>
        </div>
        <div class="card-body">
            @if($activities->count() > 0)
            <div class="table-responsive">
                <table class="table table-hover table-striped">
                    <thead class="table-dark">
                        <tr>
                            <th width="50">#</th>
                            <th>Waktu</th>
                            <th>Aktivitas</th>
                            <th>Barang</th>
                            <th>Jumlah</th>
                            <th>Tipe</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($activities as $index => $activity)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>
                                <div class="small">{{ $activity->created_at->format('d/m/Y') }}</div>
                                <div class="text-muted smaller">{{ $activity->created_at->format('H:i:s') }}</div>
                            </td>
                            <td>
                                <strong>Stok {{ $activity->tipe == 'masuk' ? 'Masuk' : 'Keluar' }}</strong>
                                <div class="small text-muted">
                                    {{ $activity->created_at->diffForHumans() }}
                                </div>
                            </td>
                            <td>
                                @if($activity->barang)
                                    <div class="fw-bold">{{ $activity->barang->NamaBarang }}</div>
                                    <div class="small text-muted">Kode: {{ $activity->barang->KodeBarang }}</div>
                                @else
                                    <span class="text-muted">Barang dihapus</span>
                                @endif
                            </td>
                            <td>
                                <span class="badge bg-secondary fs-6">{{ $activity->jumlah }}</span>
                            </td>
                            <td>
                                @if($activity->tipe == 'masuk')
                                    <span class="badge bg-success">
                                        <i class="bi bi-arrow-down-circle me-1"></i> Masuk
                                    </span>
                                @else
                                    <span class="badge bg-danger">
                                        <i class="bi bi-arrow-up-circle me-1"></i> Keluar
                                    </span>
                                @endif
                            </td>
                            <td>
                                @if($activity->created_at->diffInHours(now()) < 24)
                                    <span class="badge bg-info">Hari Ini</span>
                                @elseif($activity->created_at->diffInDays(now()) < 7)
                                    <span class="badge bg-warning text-dark">Minggu Ini</span>
                                @else
                                    <span class="badge bg-secondary">Lebih Lama</span>
                                @endif
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            @else
            <div class="text-center py-5">
                <i class="bi bi-activity" style="font-size: 4rem; color: #6c757d;"></i>
                <h4 class="mt-3 text-muted">Belum ada aktivitas</h4>
                <p class="text-muted">Anda belum melakukan aktivitas stok apapun</p>
                <a href="{{ route('stok_logs.create') }}" class="btn btn-primary mt-2">
                    <i class="bi bi-plus-circle me-1"></i> Tambah Stok
                </a>
                <a href="{{ route('barangs.index') }}" class="btn btn-outline-primary mt-2">
                    <i class="bi bi-box me-1"></i> Lihat Barang
                </a>
            </div>
            @endif
        </div>
        
        @if($activities->count() > 0)
        <div class="card-footer">
            <div class="d-flex justify-content-between align-items-center">
                <div class="text-muted">
                    Menampilkan {{ $activities->count() }} aktivitas terakhir
                </div>
                <a href="{{ route('stok_logs.index') }}" class="btn btn-sm btn-outline-primary">
                    <i class="bi bi-list me-1"></i> Lihat Semua Riwayat
                </a>
            </div>
        </div>
        @endif
    </div>
</div>

<!-- Bootstrap Icons -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

<style>
    .table th {
        font-weight: 600;
        background-color: #343a40;
        color: white;
    }
    
    .smaller {
        font-size: 0.75rem;
    }
    
    .badge {
        font-size: 0.85em;
        padding: 0.35em 0.65em;
    }
</style>
@endsection