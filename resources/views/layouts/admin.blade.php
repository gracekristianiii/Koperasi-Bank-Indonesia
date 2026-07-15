<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Koperasi Bank Indonesia</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

</head>

<body class="bg-gray-100">

<div class="flex h-screen">

    <!-- Sidebar -->
    <aside class="w-64 bg-blue-900 text-white">

        <div class="p-6 text-2xl font-bold border-b border-blue-800">

            Koperasi BI

        </div>

        <nav class="mt-6">

            <a href="{{ route('admin.dashboard') }}"
               class="block px-6 py-3 hover:bg-blue-800">

                📊 Dashboard

            </a>

            <a href="{{ route('admin.categories.index') }}"
               class="block px-6 py-3 hover:bg-blue-800">

                📂 Kategori

            </a>

            <a href="{{ route('admin.products.index') }}"
               class="block px-6 py-3 hover:bg-blue-800">

                📦 Produk

            </a>

            <a href="{{ route('admin.orders.index') }}"
               class="block px-6 py-3 hover:bg-blue-800">

                🛒 Pesanan

            </a>

            <a href="{{ route('admin.profile') }}"
               class="block px-6 py-3 hover:bg-blue-800">

                👤 User

            </a>

        </nav>

    </aside>

    <!-- Content -->
    <div class="flex-1">

        <!-- Navbar -->

        <header class="bg-white shadow px-8 py-4 flex justify-between">

            <h1 class="text-2xl font-bold">

                Admin Panel

            </h1>

            <div>

                {{ Auth::user()->name }}

            </div>

        </header>

        <main class="p-8">

            @yield('content')

        </main>

    </div>

</div>

</body>

</html>