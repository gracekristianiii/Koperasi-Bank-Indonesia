@extends('layouts.admin')

@section('content')

<div class="w-full">

    <h1 class="text-3xl font-bold mb-6">
        Tambah Produk
    </h1>

    <form
        action="{{ route('admin.products.store') }}"
        method="POST"
        enctype="multipart/form-data"
        class="bg-white p-6 rounded-xl shadow">

        @csrf

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">

            <!-- Nama Produk -->
            <div>

                <label class="block font-medium mb-2">
                    Nama Produk
                </label>

                <input
                    type="text"
                    name="name"
                    value="{{ old('name') }}"
                    class="w-full border rounded-lg p-3">

            </div>

            <!-- Kategori -->
            <div>

                <label class="block font-medium mb-2">
                    Kategori
                </label>

                <select
                    name="category_id"
                    class="w-full border rounded-lg p-3">

                    <option value="">-- Pilih Kategori --</option>

                    @foreach($categories as $category)

                        <option value="{{ $category->id }}">

                            {{ $category->name }}

                        </option>

                    @endforeach

                </select>

            </div>

            <!-- Harga -->
            <div>

                <label class="block font-medium mb-2">
                    Harga
                </label>

                <input
                    type="number"
                    name="price"
                    class="w-full border rounded-lg p-3">

            </div>

            <!-- Stock -->
            <div>

                <label class="block font-medium mb-2">
                    Stock
                </label>

                <input
                    type="number"
                    name="stock"
                    class="w-full border rounded-lg p-3">

            </div>

            <!-- Status -->
            <div>

                <label class="block font-medium mb-2">
                    Status
                </label>

                <select
                    name="status"
                    class="w-full border rounded-lg p-3">

                    <option value="active">Active</option>

                    <option value="inactive">Inactive</option>

                </select>

            </div>

            <!-- Foto -->
            <div>

                <label class="block font-medium mb-2">
                    Foto Produk
                </label>

                <input
                    type="file"
                    name="image"
                    class="w-full border rounded-lg p-2">

            </div>

        </div>

        <!-- Deskripsi -->
        <div class="mt-6">

            <label class="block font-medium mb-2">
                Deskripsi
            </label>

            <textarea
                name="description"
                rows="5"
                class="w-full border rounded-lg p-3"></textarea>

        </div>

        <!-- Tombol -->
        <div class="mt-6 flex gap-3">

            <button
                type="submit"
                class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-3 rounded-lg">

                Simpan Produk

            </button>

            <a
                href="{{ route('admin.products.index') }}"
                class="bg-gray-300 hover:bg-gray-400 px-6 py-3 rounded-lg">

                Batal

            </a>

        </div>

    </form>

</div>

@endsection