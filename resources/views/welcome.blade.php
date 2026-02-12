<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Aplikasi Inventory Barang</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<nav class="navbar navbar-dark bg-dark">
    <div class="container">
        <span class="navbar-brand fw-bold">Inventory Barang</span>

        @if (Route::has('login'))
            @auth
                <a href="{{ url('/dashboard') }}" class="btn btn-outline-light btn-sm">
                    Dashboard
                </a>
            @else
                <a href="{{ route('login') }}" class="btn btn-outline-light btn-sm">
                    Login
                </a>
            @endauth
        @endif
    </div>
</nav>

<div class="container mt-5">
    <div class="row align-items-center">
        <div class="col-md-6">
            <h1 class="fw-bold mb-3">
                Aplikasi Inventory Barang
            </h1>

            <p class="text-muted">
                Sistem ini digunakan untuk mengelola data barang, kategori,
                supplier, serta pencatatan stok masuk dan keluar secara terkomputerisasi.
            </p>

            <ul class="text-muted">
                <li>Manajemen data barang</li>
                <li>Manajemen supplier</li>
                <li>Pencatatan stok</li>
                <li>Laporan inventory</li>
            </ul>

            <a href="{{ route('login') }}" class="btn btn-primary">
                Masuk ke Sistem
            </a>
        </div>

        <div class="col-md-6 text-center">
            <img
                src="https://cdn-icons-png.flaticon.com/512/2920/2920244.png"
                class="img-fluid"
                style="max-height: 300px"
                alt="Inventory">
        </div>
    </div>
</div>

<footer class="text-center text-muted mt-5 mb-3">
    © {{ date('Y') }} Aplikasi Inventory Barang
</footer>

</body>
</html>
