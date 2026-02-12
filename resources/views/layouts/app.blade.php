<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Pendataan Barang</title>

    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- TAILWIND CDN (PAKSA STYLING MASUK) -->
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100 min-h-screen">

    <!-- NAVBAR -->
    <nav class="bg-white shadow mb-6">
        <div class="max-w-7xl mx-auto px-6 py-4 flex justify-between">
            <span class="font-bold">Pendataan Barang</span>

            <div>
                <a href="/dashboard" class="mr-4 text-blue-600">Dashboard</a>
                <form action="/logout" method="POST" class="inline">
                    @csrf
                    <button class="text-red-500">Logout</button>
                </form>
            </div>
        </div>
    </nav>

    <!-- CONTENT -->
    <main class="max-w-7xl mx-auto px-6">
        @yield('content')
    </main>

</body>
</html>
