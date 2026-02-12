@extends('dashboard')

@section('content')
<div class="container-fluid py-4">
    <div class="card card-primary">
        <div class="card-header">
            <h3 class="card-title"><i class="bi bi-gear me-2"></i>Pengaturan Akun</h3>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-6">
                    <!-- Notification Settings -->
                    <div class="card card-secondary">
                        <div class="card-header">
                            <h3 class="card-title"><i class="bi bi-bell me-2"></i>Notifikasi</h3>
                        </div>
                        <div class="card-body">
                            <div class="form-check form-switch mb-3">
                                <input class="form-check-input" type="checkbox" id="emailNotifications" checked>
                                <label class="form-check-label" for="emailNotifications">
                                    Notifikasi Email
                                </label>
                                <small class="d-block text-muted">
                                    Kirim notifikasi melalui email
                                </small>
                            </div>
                            
                            <div class="form-check form-switch mb-3">
                                <input class="form-check-input" type="checkbox" id="stokNotifications" checked>
                                <label class="form-check-label" for="stokNotifications">
                                    Notifikasi Stok Rendah
                                </label>
                                <small class="d-block text-muted">
                                    Beri tahu ketika stok barang menipis
                                </small>
                            </div>
                            
                            <div class="form-check form-switch">
                                <input class="form-check-input" type="checkbox" id="activityNotifications">
                                <label class="form-check-label" for="activityNotifications">
                                    Notifikasi Aktivitas
                                </label>
                                <small class="d-block text-muted">
                                    Notifikasi untuk setiap aktivitas stok
                                </small>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="col-md-6">
                    <!-- Account Settings -->
                    <div class="card card-info">
                        <div class="card-header">
                            <h3 class="card-title"><i class="bi bi-shield-lock me-2"></i>Keamanan</h3>
                        </div>
                        <div class="card-body">
                            <div class="alert alert-info">
                                <i class="bi bi-info-circle me-2"></i>
                                Fitur keamanan lanjutan akan segera tersedia
                            </div>
                            
                            <ul class="list-group list-group-flush">
                                <li class="list-group-item d-flex justify-content-between align-items-center">
                                    <div>
                                        <i class="bi bi-shield-check text-success me-2"></i>
                                        <span>Verifikasi Email</span>
                                    </div>
                                    @if($user->email_verified_at)
                                        <span class="badge bg-success">Terverifikasi</span>
                                    @else
                                        <span class="badge bg-warning text-dark">Belum</span>
                                    @endif
                                </li>
                                
                                <li class="list-group-item d-flex justify-content-between align-items-center">
                                    <div>
                                        <i class="bi bi-clock-history text-primary me-2"></i>
                                        <span>Login Terakhir</span>
                                    </div>
                                    <span class="small">{{ $user->last_login_at ? $user->last_login_at->format('d/m/Y H:i') : '-' }}</span>
                                </li>
                                
                                <li class="list-group-item d-flex justify-content-between align-items-center">
                                    <div>
                                        <i class="bi bi-device-phone text-info me-2"></i>
                                        <span>Sesi Aktif</span>
                                    </div>
                                    <span class="badge bg-primary">1 Device</span>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Danger Zone -->
            <div class="card card-danger mt-4">
                <div class="card-header">
                    <h3 class="card-title"><i class="bi bi-exclamation-triangle me-2"></i>Zona Berbahaya</h3>
                </div>
                <div class="card-body">
                    <div class="alert alert-warning">
                        <i class="bi bi-exclamation-octagon me-2"></i>
                        <strong>Peringatan:</strong> Aksi di bawah ini tidak dapat dibatalkan
                    </div>
                    
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h5 class="mb-1">Hapus Akun</h5>
                            <p class="text-muted mb-0">
                                Akun Anda akan dihapus secara permanen. Semua data akan hilang.
                            </p>
                        </div>
                        <button class="btn btn-danger" disabled>
                            <i class="bi bi-trash me-1"></i> Hapus Akun
                        </button>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="card-footer">
            <div class="d-flex justify-content-between">
                <a href="{{ route('profile.edit') }}" class="btn btn-outline-primary">
                    <i class="bi bi-arrow-left me-1"></i> Kembali ke Profile
                </a>
                <button type="button" class="btn btn-primary" onclick="saveSettings()">
                    <i class="bi bi-save me-1"></i> Simpan Pengaturan
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Bootstrap Icons -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

<script>
function saveSettings() {
    // Simulasi save settings
    const Toast = Swal.mixin({
        toast: true,
        position: 'top-end',
        showConfirmButton: false,
        timer: 3000,
        timerProgressBar: true,
    });
    
    Toast.fire({
        icon: 'success',
        title: 'Pengaturan berhasil disimpan'
    });
}
</script>

<style>
    .card-secondary:not(.card-outline) > .card-header {
        background-color: #6c757d;
        color: white;
    }
    
    .card-info:not(.card-outline) > .card-header {
        background-color: #0dcaf0;
        color: #212529;
    }
    
    .card-danger:not(.card-outline) > .card-header {
        background-color: #dc3545;
        color: white;
    }
    
    .list-group-item {
        border: none;
        padding: 0.75rem 0;
    }
    
    .form-switch .form-check-input {
        height: 1.5em;
        width: 3em;
    }
</style>
@endsection