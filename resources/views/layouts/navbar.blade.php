<nav class="app-header navbar navbar-expand bg-body">
    <!--begin::Container-->
    <div class="container-fluid">
        <!--begin::Start Navbar Links-->
        <ul class="navbar-nav">
            <li class="nav-item">
                <a class="nav-link" data-lte-toggle="sidebar" href="#" role="button">
                    <i class="bi bi-list"></i>
                </a>
            </li>
            <li class="nav-item d-none d-md-block"><a href="{{ route('dashboard') }}" class="nav-link">Home</a></li>
            <li class="nav-item d-none d-md-block"><a href="#" class="nav-link">Contact</a></li>
        </ul>
        <!--end::Start Navbar Links-->
        
        <!--begin::End Navbar Links-->
        <ul class="navbar-nav ms-auto">
            <!--begin::Navbar Search-->
            <li class="nav-item">
                <a class="nav-link" data-widget="navbar-search" href="#" role="button">
                    <i class="bi bi-search"></i>
                </a>
            </li>
            <!--end::Navbar Search-->
            
            <!--begin::Notifications Dropdown Menu-->
            <li class="nav-item dropdown">
                <a class="nav-link" data-bs-toggle="dropdown" href="#">
                    <i class="bi bi-bell-fill"></i>
                    @auth
                        @php
                            // Handle error jika tabel notifications belum ada
                            try {
                                $unreadCount = auth()->user()->unreadNotifications->count();
                            } catch (Exception $e) {
                                $unreadCount = 0;
                            }
                        @endphp
                        @if($unreadCount > 0)
                        <span class="navbar-badge badge text-bg-warning">
                            {{ $unreadCount }}
                        </span>
                        @endif
                    @endauth
                </a>
                <div class="dropdown-menu dropdown-menu-lg dropdown-menu-end">
                    <span class="dropdown-item dropdown-header">
                        @auth
                            @php
                                try {
                                    $notifCount = auth()->user()->unreadNotifications->count();
                                } catch (Exception $e) {
                                    $notifCount = 0;
                                }
                            @endphp
                            {{ $notifCount }} Notifications
                        @else
                            0 Notifications
                        @endauth
                    </span>
                    <div class="dropdown-divider"></div>
                    @auth
                        @php
                            try {
                                $notifications = auth()->user()->unreadNotifications->take(5);
                            } catch (Exception $e) {
                                $notifications = collect([]);
                            }
                        @endphp
                        @forelse($notifications as $notification)
                        <a href="#" class="dropdown-item">
                            <i class="bi bi-envelope me-2"></i> 
                            {{ $notification->data['message'] ?? 'Notifikasi baru' }}
                            <span class="float-end text-secondary fs-7">
                                {{ $notification->created_at->diffForHumans() }}
                            </span>
                        </a>
                        <div class="dropdown-divider"></div>
                        @empty
                        <a href="#" class="dropdown-item text-muted">
                            <i class="bi bi-check-circle me-2"></i> Tidak ada notifikasi baru
                        </a>
                        @endforelse
                    @else
                        <a href="#" class="dropdown-item text-muted">
                            <i class="bi bi-info-circle me-2"></i> Login untuk melihat notifikasi
                        </a>
                    @endauth
                    <div class="dropdown-divider"></div>
                    <a href="#" class="dropdown-item dropdown-footer" onclick="event.preventDefault(); alert('Fitur notifikasi belum siap. Tabel notifications perlu dibuat terlebih dahulu.');">
                        Lihat Semua Notifikasi
                    </a>
                </div>
            </li>
            <!--end::Notifications Dropdown Menu-->
            
            <!--begin::Fullscreen Toggle-->
            <li class="nav-item">
                <a class="nav-link" href="#" data-lte-toggle="fullscreen">
                    <i data-lte-icon="maximize" class="bi bi-arrows-fullscreen"></i>
                    <i data-lte-icon="minimize" class="bi bi-fullscreen-exit" style="display: none"></i>
                </a>
            </li>
            <!--end::Fullscreen Toggle-->
            
            <!--begin::User Menu Dropdown-->
            <li class="nav-item dropdown user-menu">
                <a href="#" class="nav-link dropdown-toggle d-flex align-items-center" data-bs-toggle="dropdown">
                    <!-- User Avatar -->
                    @auth
                        @if(auth()->user()->avatar)
                            <img src="{{ asset('storage/' . auth()->user()->avatar) }}"
                                class="user-image rounded-circle shadow me-2"
                                alt="User Image"
                                style="width: 32px; height: 32px; object-fit: cover;"
                            />
                        @else
                            <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center me-2"
                                style="width: 32px; height: 32px;">
                                <i class="bi bi-person" style="font-size: 1rem;"></i>
                            </div>
                        @endif
                        <span class="d-none d-md-inline">{{ auth()->user()->name ?? 'User' }}</span>
                    @else
                        <div class="bg-secondary text-white rounded-circle d-flex align-items-center justify-content-center me-2"
                            style="width: 32px; height: 32px;">
                            <i class="bi bi-person" style="font-size: 1rem;"></i>
                        </div>
                        <span class="d-none d-md-inline">Guest</span>
                    @endauth
                </a>
                <ul class="dropdown-menu dropdown-menu-lg dropdown-menu-end shadow">
                    <!--begin::User Image-->
                    <li class="user-header text-bg-primary text-center py-3">
                        @auth
                            @if(auth()->user()->avatar)
                                <img src="{{ asset('storage/' . auth()->user()->avatar) }}"
                                    class="rounded-circle shadow mb-2"
                                    alt="User Image"
                                    style="width: 80px; height: 80px; object-fit: cover;"
                                />
                            @else
                                <div class="bg-white text-primary rounded-circle d-flex align-items-center justify-content-center mx-auto mb-2"
                                    style="width: 80px; height: 80px;">
                                    <i class="bi bi-person" style="font-size: 2.5rem;"></i>
                                </div>
                            @endif
                            <p class="mb-0">
                                <strong>{{ auth()->user()->name }}</strong>
                                <small class="d-block">{{ auth()->user()->email }}</small>
                                <small class="d-block">
                                    <span class="badge bg-light text-dark mt-1">
                                        {{ ucfirst(auth()->user()->role ?? 'user') }}
                                    </span>
                                </small>
                            </p>
                        @else
                            <div class="bg-white text-primary rounded-circle d-flex align-items-center justify-content-center mx-auto mb-2"
                                style="width: 80px; height: 80px;">
                                <i class="bi bi-person" style="font-size: 2.5rem;"></i>
                            </div>
                            <p class="mb-0">
                                <strong>Guest User</strong>
                                <small class="d-block">Silakan login</small>
                            </p>
                        @endauth
                    </li>
                    <!--end::User Image-->
                    
                    <!--begin::Menu Body-->
                    <li class="user-body">
                        <!--begin::Row-->
                        <div class="row text-center py-2">
                            <div class="col-4">
                                <a href="{{ route('profile.activity') }}" class="text-decoration-none">
                                    <div class="text-muted small">Aktivitas</div>
                                    <div class="fw-bold">
                                        @auth
                                            {{ auth()->user()->stokLogs()->count() }}
                                        @else
                                            0
                                        @endauth
                                    </div>
                                </a>
                            </div>
                            <div class="col-4">
                                <a href="#" class="text-decoration-none">
                                    <div class="text-muted small">Bergabung</div>
                                    <div class="fw-bold">
                                        @auth
                                            {{ auth()->user()->created_at->format('M Y') }}
                                        @else
                                            -
                                        @endauth
                                    </div>
                                </a>
                            </div>
                            <div class="col-4">
                                <a href="#" class="text-decoration-none">
                                    <div class="text-muted small">Terakhir</div>
                                    <div class="fw-bold">
                                        @auth
                                            {{ auth()->user()->last_login_at ? auth()->user()->last_login_at->diffForHumans() : '-' }}
                                        @else
                                            -
                                        @endauth
                                    </div>
                                </a>
                            </div>
                        </div>
                        <!--end::Row-->
                    </li>
                    <!--end::Menu Body-->
                    
                    <!--begin::Menu Footer-->
                    <li class="user-footer">
                        @auth
                            <div class="d-flex justify-content-between">
                                <a href="{{ route('profile.edit') }}" class="btn btn-default btn-flat">
                                    <i class="bi bi-person-circle me-1"></i> Profile
                                </a>
                                <form method="POST" action="{{ route('logout') }}" class="d-inline">
                                    @csrf
                                    <button type="submit" class="btn btn-default btn-flat">
                                        <i class="bi bi-box-arrow-right me-1"></i> Logout
                                    </button>
                                </form>
                            </div>
                        @else
                            <div class="d-flex justify-content-between">
                                <a href="{{ route('login') }}" class="btn btn-default btn-flat">
                                    <i class="bi bi-box-arrow-in-right me-1"></i> Login
                                </a>
                                <a href="{{ route('register') }}" class="btn btn-default btn-flat">
                                    <i class="bi bi-person-plus me-1"></i> Register
                                </a>
                            </div>
                        @endauth
                    </li>
                    <!--end::Menu Footer-->
                </ul>
            </li>
            <!--end::User Menu Dropdown-->
        </ul>
        <!--end::End Navbar Links-->
    </div>
    <!--end::Container-->
</nav>

<!-- Search Form (Hidden by default) -->
<div class="navbar-search-block" style="display: none;">
    <form class="form-inline">
        <div class="input-group">
            <input type="search" class="form-control" placeholder="Search..." aria-label="Search">
            <div class="input-group-append">
                <button class="btn btn-navbar" type="submit">
                    <i class="bi bi-search"></i>
                </button>
                <button class="btn btn-navbar" type="button" data-widget="navbar-search">
                    <i class="bi bi-x"></i>
                </button>
            </div>
        </div>
    </form>
</div>

<!-- CSS Tambahan -->
<style>
    .user-image {
        width: 32px;
        height: 32px;
        object-fit: cover;
    }
    
    .user-header {
        padding: 1.5rem 1rem;
    }
    
    .user-header img {
        width: 80px;
        height: 80px;
        border: 3px solid rgba(255,255,255,0.3);
    }
    
    .user-body {
        padding: 0.75rem;
        border-top: 1px solid #dee2e6;
        border-bottom: 1px solid #dee2e6;
    }
    
    .user-footer {
        padding: 0.75rem;
    }
    
    .btn-flat {
        border: none;
        background: transparent;
    }
    
    .btn-flat:hover {
        background-color: #f8f9fa;
    }
    
    .dropdown-menu-lg {
        min-width: 300px;
    }
    
    .navbar-badge {
        position: absolute;
        top: 5px;
        right: 5px;
        font-size: 0.6rem;
        padding: 0.2rem 0.4rem;
    }
    
    .nav-link {
        position: relative;
    }
</style>

<!-- JavaScript untuk toggle search -->
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Toggle search bar
    const searchToggle = document.querySelector('[data-widget="navbar-search"]');
    const searchBlock = document.querySelector('.navbar-search-block');
    
    if (searchToggle && searchBlock) {
        searchToggle.addEventListener('click', function(e) {
            e.preventDefault();
            searchBlock.style.display = searchBlock.style.display === 'none' ? 'block' : 'none';
        });
    }
    
    // Close search when clicking close button
    const closeSearchBtn = searchBlock ? searchBlock.querySelector('[data-widget="navbar-search"]') : null;
    if (closeSearchBtn) {
        closeSearchBtn.addEventListener('click', function() {
            searchBlock.style.display = 'none';
        });
    }
});
</script>