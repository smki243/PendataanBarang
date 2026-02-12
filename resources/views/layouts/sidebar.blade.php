<aside class="app-sidebar bg-body-secondary shadow" data-bs-theme="dark">
  <!-- Sidebar Brand -->
  <div class="sidebar-brand">
    <a href="/dashboard" class="brand-link">
      <img
        src="./assets/img/AdminLTELogo.png"
        alt="AdminLTE Logo"
        class="brand-image opacity-75 shadow"
      />
      <span class="brand-text fw-light">Pendataan Barang</span>
    </a>
  </div>

  <!-- Sidebar Wrapper -->
  <div class="sidebar-wrapper">
    <nav class="mt-2">
      <ul
        class="nav sidebar-menu flex-column"
        data-lte-toggle="treeview"
        role="navigation"
        aria-label="Main navigation"
        data-accordion="false"
        id="navigation"
      >
        <!-- Dashboard -->
        <li class="nav-item">
          <a href="/dashboard"
             class="nav-link {{ request()->is('dashboard') ? 'active' : '' }}">
            <i class="nav-icon bi bi-speedometer"></i>
            <p>Dashboard</p>
          </a>
        </li>

        <!-- Kategori -->
        <li class="nav-item">
          <a href="/kategoris"
             class="nav-link {{ request()->is('kategoris*') ? 'active' : '' }}">
            <i class="nav-icon bi bi-circle"></i>
            <p>Kategori</p>
          </a>
        </li>

        <!-- Barang -->
        <li class="nav-item">
          <a href="/barangs"
             class="nav-link {{ request()->is('barangs*') ? 'active' : '' }}">
            <i class="nav-icon bi bi-circle"></i>
            <p>Barang</p>
          </a>
        </li>

       <li class="nav-item">
          <a href="{{ route('suppliers.index') }}"
             class="nav-link {{ request()->routeIs('suppliers.*') ? 'active' : '' }}">
            <i class="nav-icon bi bi-clock-history"></i>
            <p>suppliers</p>
          </a>
        </li>

        <!-- Riwayat Stok -->
        <li class="nav-item">
          <a href="{{ route('stok_logs.index') }}"
             class="nav-link {{ request()->routeIs('stok_logs.*') ? 'active' : '' }}">
            <i class="nav-icon bi bi-clock-history"></i>
            <p>Riwayat Stok</p>
          </a>
        </li>

        <!-- Logout -->
        <li class="nav-item mt-3">
          <form method="POST" action="{{ route('logout') }}">
            @csrf
            <a href="{{ route('logout') }}"
               class="nav-link text-danger"
               onclick="event.preventDefault(); this.closest('form').submit();">
              <i class="nav-icon bi bi-box-arrow-right"></i>
              <p>Logout</p>
            </a>
          </form>
        </li>

      </ul>
    </nav>
  </div>
</aside>
