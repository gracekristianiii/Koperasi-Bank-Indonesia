@extends('layouts.admin')

@section('content')

<div class="bg-white rounded-xl shadow p-6">

    {{-- Header --}}
    <div class="flex justify-between items-start mb-6">

        <div>

            <h1 class="text-3xl font-bold mb-5">
                Daftar Produk
            </h1>

            <form
                action="{{ route('admin.products.index') }}"
                method="GET"
                class="flex gap-3">

                <input
                    type="text"
                    name="search"
                    value="{{ request('search') }}"
                    placeholder="Cari produk atau kategori..."
                    class="border rounded-lg px-4 py-3 w-80">

                <button
                    type="submit"
                    class="bg-blue-600 hover:bg-blue-700 text-white px-6 rounded-lg">

                    Cari

                </button>

                @if(request('search'))

                    <a
                        href="{{ route('admin.products.index') }}"
                        class="bg-gray-500 hover:bg-gray-600 text-white px-6 py-3 rounded-lg">

                        Reset

                    </a>

                @endif

            </form>

        </div>

        <a
            href="{{ route('admin.products.create') }}"
            class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-3 rounded-lg">

            + Tambah Produk

        </a>

    </div>

    {{-- Alert --}}
    @if(session('success'))

        <div class="bg-green-100 border border-green-300 text-green-700 rounded-lg p-4 mb-6">

            {{ session('success') }}

        </div>

    @endif

    {{-- Table --}}
    <div class="overflow-x-auto">

        <table class="w-full">

            <thead>

                <tr class="bg-blue-900 text-white">

                    <th class="p-4 w-16">No</th>

                    <th class="p-4">Foto</th>

                    <th class="p-4 text-left">Nama</th>

                    <th class="p-4 text-left">Kategori</th>

                    <th class="p-4 text-right">Harga</th>

                    <th class="p-4 text-center">Stock</th>

                    <th class="p-4 text-center">Status</th>

                    <th class="p-4 text-center">Aksi</th>

                </tr>

            </thead>

            <tbody>

            @forelse($products as $product)

                <tr class="border-b hover:bg-gray-50">

                    <td class="p-4 text-center">

                        {{ $loop->iteration + ($products->currentPage()-1) * $products->perPage() }}

                    </td>

                    <td class="p-3">

                        @if($product->image)

                            <img
                                src="{{ asset('storage/'.$product->image) }}"
                                class="w-16 h-16 object-cover rounded-lg border">

                        @else

                            <div class="w-16 h-16 bg-gray-200 rounded-lg flex items-center justify-center">

                                -

                            </div>

                        @endif

                    </td>

                    <td>

                        {{ $product->name }}

                    </td>

                    <td>

                        {{ $product->category->name }}

                    </td>

                    <td class="text-right">

                        Rp {{ number_format($product->price,0,',','.') }}

                    </td>

                    <td class="text-center">

                        {{ $product->stock }}

                    </td>

                    <td class="text-center">

                        @if($product->status=='active')

                            <span class="bg-green-100 text-green-700 px-3 py-1 rounded-full text-sm">

                                Aktif

                            </span>

                        @else

                            <span class="bg-red-100 text-red-700 px-3 py-1 rounded-full text-sm">

                                Tidak Aktif

                            </span>

                        @endif

                    </td>

                    <td>

                        <div class="flex justify-center gap-2">

                            <a
                                href="{{ route('admin.products.edit',$product) }}"
                                class="bg-yellow-400 hover:bg-yellow-500 text-white px-4 py-2 rounded">

                                Edit

                            </a>

                            <form
                                action="{{ route('admin.products.destroy',$product) }}"
                                method="POST">

                                @csrf
                                @method('DELETE')

                                <button
                                    type="submit"
                                    onclick="return confirm('Yakin ingin menghapus produk ini?')"
                                    class="bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded">

                                    Hapus

                                </button>

                            </form>

                        </div>

                    </td>

                </tr>

            @empty

                <tr>

                    <td
                        colspan="8"
                        class="text-center p-8 text-gray-500">

                        Belum ada produk.

                    </td>

                </tr>

            @endforelse

            </tbody>

        </table>

    </div>

    {{-- Pagination --}}
    <div class="mt-6">

        {{ $products->links() }}

    </div>

</div>

@endsection