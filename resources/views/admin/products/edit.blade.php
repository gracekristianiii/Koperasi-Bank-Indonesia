@extends('layouts.admin')

@section('content')

<div class="w-full">

    <h1 class="text-3xl font-bold mb-6">
        Edit Produk
    </h1>

    <form
        action="{{ route('admin.products.update', $product) }}"
        method="POST"
        enctype="multipart/form-data"
        class="bg-white p-6 rounded-xl shadow">

        @csrf
        @method('PUT')

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">

            <!-- Nama Produk -->
            <div>

                <label class="block font-medium mb-2">
                    Nama Produk
                </label>

                <input
                    type="text"
                    name="name"
                    value="{{ old('name', $product->name) }}"
                    class="w-full border rounded-lg p-3">

                @error('name')
                    <p class="text-red-500 text-sm mt-2">
                        {{ $message }}
                    </p>
                @enderror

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

                        <option
                            value="{{ $category->id }}"
                            {{ old('category_id', $product->category_id) == $category->id ? 'selected' : '' }}>

                            {{ $category->name }}

                        </option>

                    @endforeach

                </select>

                @error('category_id')
                    <p class="text-red-500 text-sm mt-2">
                        {{ $message }}
                    </p>
                @enderror

            </div>

            <!-- Harga -->
            <div>

                <label class="block font-medium mb-2">
                    Harga
                </label>

                <input
                    type="number"
                    name="price"
                    value="{{ old('price', $product->price) }}"
                    class="w-full border rounded-lg p-3">

                @error('price')
                    <p class="text-red-500 text-sm mt-2">
                        {{ $message }}
                    </p>
                @enderror

            </div>

            <!-- Stock -->
            <div>

                <label class="block font-medium mb-2">
                    Stock
                </label>

                <input
                    type="number"
                    name="stock"
                    value="{{ old('stock', $product->stock) }}"
                    class="w-full border rounded-lg p-3">

                @error('stock')
                    <p class="text-red-500 text-sm mt-2">
                        {{ $message }}
                    </p>
                @enderror

            </div>

            <!-- Status -->
            <div>

                <label class="block font-medium mb-2">
                    Status
                </label>

                <select
                    name="status"
                    class="w-full border rounded-lg p-3">

                    <option
                        value="active"
                        {{ old('status', $product->status) == 'active' ? 'selected' : '' }}>
                        Active
                    </option>

                    <option
                        value="inactive"
                        {{ old('status', $product->status) == 'inactive' ? 'selected' : '' }}>
                        Inactive
                    </option>

                </select>

                @error('status')
                    <p class="text-red-500 text-sm mt-2">
                        {{ $message }}
                    </p>
                @enderror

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

                @if($product->image)

                    <img
                        src="{{ asset('storage/' . $product->image) }}"
                        class="w-32 h-32 object-cover rounded-lg mt-3 border">

                @endif

                @error('image')
                    <p class="text-red-500 text-sm mt-2">
                        {{ $message }}
                    </p>
                @enderror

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
                class="w-full border rounded-lg p-3">{{ old('description', $product->description) }}</textarea>

            @error('description')
                <p class="text-red-500 text-sm mt-2">
                    {{ $message }}
                </p>
            @enderror

        </div>

        <!-- Tombol -->
        <div class="mt-6 flex gap-3">

            <button
                type="submit"
                class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-3 rounded-lg">

                Update Produk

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