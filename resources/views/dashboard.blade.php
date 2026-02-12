<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>Dashboard | Inventory</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">

  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@fontsource/source-sans-3@5.0.12/index.css">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/overlayscrollbars@2.11.0/styles/overlayscrollbars.min.css">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
  <link rel="stylesheet" href="{{ asset('css/adminlte.css') }}">
</head>

<body class="layout-fixed sidebar-expand-lg sidebar-open bg-body-tertiary">
<div class="app-wrapper">

  {{-- NAVBAR --}}
  @include('layouts.navbar')

  {{-- SIDEBAR --}}
  @include('layouts.sidebar')

  <div class="app-content">
    <div class="container-fluid">
      @yield('content')
      @if(Request::is('dashboard') || Request::is('/'))
        @include('layouts.content')
      @endif
    </div>
  </div>

  {{-- FOOTER --}}
  <footer class="app-footer">
    <strong>© {{ date('Y') }} Inventory Barang</strong>
  </footer>

</div>

{{-- SCRIPT --}}
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js"></script>
<script src="{{ asset('js/adminlte.js') }}"></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

{{-- Script khusus untuk chart --}}
@stack('scripts')

</body>
</html>