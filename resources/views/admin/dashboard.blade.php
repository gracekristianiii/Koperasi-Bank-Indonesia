@extends('layouts.admin')

@section('content')

<h1 class="text-3xl font-bold mb-8">
    Dashboard
</h1>

<div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-6">

    <div class="bg-blue-600 text-white rounded-xl p-6 shadow">
        <h2 class="text-lg">Total Produk</h2>
        <p class="text-4xl font-bold mt-3">
            {{ $totalProducts }}
        </p>
    </div>

    <div class="bg-green-600 text-white rounded-xl p-6 shadow">
        <h2 class="text-lg">Total Kategori</h2>
        <p class="text-4xl font-bold mt-3">
            {{ $totalCategories }}
        </p>
    </div>

    <div class="bg-purple-600 text-white rounded-xl p-6 shadow">
        <h2 class="text-lg">Total User</h2>
        <p class="text-4xl font-bold mt-3">
            {{ $totalUsers }}
        </p>
    </div>

    <div class="bg-emerald-600 text-white rounded-xl p-6 shadow">
        <h2 class="text-lg">Produk Aktif</h2>
        <p class="text-4xl font-bold mt-3">
            {{ $activeProducts }}
        </p>
    </div>

    <div class="bg-red-600 text-white rounded-xl p-6 shadow">
        <h2 class="text-lg">Produk Tidak Aktif</h2>
        <p class="text-4xl font-bold mt-3">
            {{ $inactiveProducts }}
        </p>
    </div>

    <div class="bg-orange-500 text-white rounded-xl p-6 shadow">
        <h2 class="text-lg">Total Stock</h2>
        <p class="text-4xl font-bold mt-3">
            {{ $totalStock }}
        </p>
    </div>

</div>

<div class="grid grid-cols-1 xl:grid-cols-2 gap-6 mt-8">

    <div class="bg-white rounded-xl shadow p-6">

        <h2 class="text-xl font-bold mb-4">
            Produk Terbaru
        </h2>

        <table class="w-full">

            <thead class="bg-blue-900 text-white">

                <tr>

                    <th class="p-3 text-left">Nama</th>

                    <th class="text-left">Kategori</th>

                    <th class="text-right">Stock</th>

                </tr>

            </thead>

            <tbody>

                @foreach($latestProducts as $product)

                    <tr class="border-b">

                        <td class="p-3">

                            {{ $product->name }}

                        </td>

                        <td>

                            {{ $product->category->name }}

                        </td>

                        <td class="text-right">

                            {{ $product->stock }}

                        </td>

                    </tr>

                @endforeach

            </tbody>

        </table>

    </div>

    <div class="bg-white rounded-xl shadow p-6">

        <h2 class="text-xl font-bold mb-4">
            Kategori Terbaru
        </h2>

        <table class="w-full">

            <thead class="bg-blue-900 text-white">

                <tr>

                    <th class="p-3 text-left">Nama</th>

                    <th class="text-left">Slug</th>

                </tr>

            </thead>

            <tbody>

                @foreach($latestCategories as $category)

                    <tr class="border-b">

                        <td class="p-3">

                            {{ $category->name }}

                        </td>

                        <td>

                            {{ $category->slug }}

                        </td>

                    </tr>

                @endforeach

            </tbody>

        </table>

    </div>

</div>

@endsection