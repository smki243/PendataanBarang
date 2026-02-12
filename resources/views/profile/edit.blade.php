@extends('dashboard')

@section('content')
<div class="container-fluid py-4">
    <div class="row">
        <!-- Left Column: Profile Card -->
        <div class="col-md-4">
            <!-- Profile Card -->
            <div class="card card-primary card-outline">
                <div class="card-body box-profile">
                    <div class="text-center">
                        @if($user->avatar)
                            <img class="profile-user-img img-fluid img-circle" 
                                 src="{{ asset('storage/' . $user->avatar) }}" 
                                 alt="User profile picture"
                                 style="width: 150px; height: 150px; object-fit: cover;">
                        @else
                            <div class="profile-user-img img-fluid img-circle bg-primary d-flex align-items-center justify-content-center mx-auto"
                                 style="width: 150px; height: 150px;">
                                <i class="bi bi-person" style="font-size: 4rem; color: white;"></i>
                            </div>
                        @endif
                    </div>
                    
                    <h3 class="profile-username text-center mt-3">{{ $user->name }}</h3>
                    
                    <p class="text-muted text-center">
                        <i class="bi bi-envelope me-1"></i> {{ $user->email }}
                    </p>
                    
                    <ul class="list-group list-group-unbordered mb-3">
                        <li class="list-group-item">
                            <b>Role</b>
                            <span class="float-end">
                                <span class="badge bg-{{ $user->role == 'admin' ? 'danger' : 'primary' }}">
                                    {{ ucfirst($user->role ?? 'user') }}
                                </span>
                            </span>
                        </li>
                        <li class="list-group-item">
                            <b>Telepon</b>
                            <span class="float-end">{{ $user->phone ?? '-' }}</span>
                        </li>
                        <li class="list-group-item">
                            <b>Bergabung</b>
                            <span class="float-end">{{ $user->created_at->format('d M Y') }}</span>
                        </li>
                        <li class="list-group-item">
                            <b>Login Terakhir</b>
                            <span class="float-end">
                                {{ $user->last_login_at ? $user->last_login_at->diffForHumans() : '-' }}
                            </span>
                        </li>
                    </ul>
                    
                    <div class="text-center">
                        <form action="{{ route('logout') }}" method="POST">
                            @csrf
                            <button type="submit" class="btn btn-danger btn-sm">
                                <i class="bi bi-box-arrow-right me-1"></i> Logout
                            </button>
                        </form>
                    </div>
                </div>
            </div>
            
            <!-- About Me Box -->
            <div class="card card-primary">
                <div class="card-header">
                    <h3 class="card-title">Tentang Saya</h3>
                </div>
                <div class="card-body">
                    <strong><i class="bi bi-geo-alt me-1"></i> Alamat</strong>
                    <p class="text-muted">{{ $user->address ?? 'Belum diisi' }}</p>
                    <hr>
                    
                    <strong><i class="bi bi-file-text me-1"></i> Bio</strong>
                    <p class="text-muted">{{ $user->bio ?? 'Belum diisi' }}</p>
                </div>
            </div>
        </div>
        
        <!-- Right Column: Edit Forms -->
        <div class="col-md-8">
            <!-- Success Message -->
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show">
                    <i class="bi bi-check-circle me-2"></i> {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif
            
            @if($errors->any())
                <div class="alert alert-danger alert-dismissible fade show">
                    <i class="bi bi-exclamation-triangle me-2"></i> Terdapat kesalahan pada input
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif
            
            <!-- Edit Profile Card -->
            <div class="card card-primary">
                <div class="card-header">
                    <h3 class="card-title"><i class="bi bi-person-badge me-2"></i>Edit Profile</h3>
                </div>
                <div class="card-body">
                    <form action="{{ route('profile.update') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')
                        
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Nama Lengkap <span class="text-danger">*</span></label>
                                    <input type="text" 
                                           name="name" 
                                           class="form-control @error('name') is-invalid @enderror" 
                                           value="{{ old('name', $user->name) }}" 
                                           required>
                                    @error('name')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Email <span class="text-danger">*</span></label>
                                    <input type="email" 
                                           name="email" 
                                           class="form-control @error('email') is-invalid @enderror" 
                                           value="{{ old('email', $user->email) }}" 
                                           required>
                                    @error('email')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>
                        
                        <div class="row mt-3">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Telepon</label>
                                    <input type="text" 
                                           name="phone" 
                                           class="form-control @error('phone') is-invalid @enderror" 
                                           value="{{ old('phone', $user->phone) }}">
                                    @error('phone')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Foto Profile</label>
                                    <div class="custom-file">
                                        <input type="file" 
                                               name="avatar" 
                                               class="form-control @error('avatar') is-invalid @enderror" 
                                               accept="image/*">
                                        <small class="text-muted">Maksimal 2MB (JPEG, PNG, JPG, GIF)</small>
                                        @error('avatar')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="form-group mt-3">
                            <label>Alamat</label>
                            <textarea name="address" 
                                      class="form-control @error('address') is-invalid @enderror" 
                                      rows="3">{{ old('address', $user->address) }}</textarea>
                            @error('address')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <div class="form-group mt-3">
                            <label>Bio / Deskripsi</label>
                            <textarea name="bio" 
                                      class="form-control @error('bio') is-invalid @enderror" 
                                      rows="3">{{ old('bio', $user->bio) }}</textarea>
                            @error('bio')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <div class="mt-4">
                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-save me-1"></i> Simpan Perubahan
                            </button>
                            <a href="{{ route('dashboard') }}" class="btn btn-secondary">
                                <i class="bi bi-arrow-left me-1"></i> Kembali ke Dashboard
                            </a>
                        </div>
                    </form>
                </div>
            </div>
            
            <!-- Change Password Card -->
            <div class="card card-warning mt-4">
                <div class="card-header">
                    <h3 class="card-title"><i class="bi bi-key me-2"></i>Ubah Password</h3>
                </div>
                <div class="card-body">
                    <form action="{{ route('profile.update.password') }}" method="POST">
                        @csrf
                        @method('PUT')
                        
                        <div class="form-group">
                            <label>Password Saat Ini <span class="text-danger">*</span></label>
                            <input type="password" 
                                   name="current_password" 
                                   class="form-control @error('current_password') is-invalid @enderror" 
                                   required>
                            @error('current_password')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <div class="row mt-3">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Password Baru <span class="text-danger">*</span></label>
                                    <input type="password" 
                                           name="password" 
                                           class="form-control @error('password') is-invalid @enderror" 
                                           required>
                                    @error('password')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Konfirmasi Password Baru <span class="text-danger">*</span></label>
                                    <input type="password" 
                                           name="password_confirmation" 
                                           class="form-control" 
                                           required>
                                </div>
                            </div>
                        </div>
                        
                        <div class="mt-3">
                            <button type="submit" class="btn btn-warning">
                                <i class="bi bi-key me-1"></i> Ubah Password
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Bootstrap Icons -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

<style>
    .profile-user-img {
        border: 3px solid #adb5bd;
        padding: 3px;
    }
    
    .card-primary:not(.card-outline) > .card-header {
        background-color: #0d6efd;
        color: white;
    }
    
    .card-warning:not(.card-outline) > .card-header {
        background-color: #ffc107;
        color: #212529;
    }
    
    .list-group-item {
        border-left: 0;
        border-right: 0;
        border-radius: 0;
    }
    
    .list-group-item:first-child {
        border-top: 0;
    }
    
    .list-group-item:last-child {
        border-bottom: 0;
    }
</style>
@endsection