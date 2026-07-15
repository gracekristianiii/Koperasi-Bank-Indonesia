@extends('layouts.admin')

@section('content')

<div class="bg-white rounded-xl shadow p-6">

    <div class="flex justify-between items-center mb-6">

        <h1 class="text-3xl font-bold">
            Daftar Kategori
        </h1>

        <a
            href="{{ route('admin.categories.create') }}"
            class="bg-blue-600 hover:bg-blue-700 text-white px-5 py-2 rounded-lg">

            + Tambah Kategori

        </a>

    </div>

    @if(session('success'))

        <div class="bg-green-100 border border-green-300 text-green-700 p-4 rounded-lg mb-5">

            {{ session('success') }}

        </div>

    @endif

    <form method="GET" class="mb-5">

        <div class="flex gap-3">

            <input
                type="text"
                name="search"
                placeholder="Cari kategori..."
                value="{{ request('search') }}"
                class="border rounded-lg px-4 py-2 w-72">

            <button
                class="bg-blue-600 hover:bg-blue-700 text-white px-5 rounded-lg">

                Cari

            </button>

        </div>

    </form>

    <table class="w-full border rounded-lg overflow-hidden">

        <thead class="bg-blue-900 text-white">

            <tr>

                <th class="p-3 text-left">No</th>

                <th class="text-left">Nama</th>

                <th class="text-left">Slug</th>

                <th class="text-center">Aksi</th>

            </tr>

        </thead>

        <tbody>

            @forelse($categories as $category)

                <tr class="border-b hover:bg-gray-50">

                    <td class="p-3">

                        {{ $categories->firstItem() + $loop->index }}

                    </td>

                    <td>

                        {{ $category->name }}

                    </td>

                    <td>

                        {{ $category->slug }}

                    </td>

                    <td>

                        <div class="flex justify-center gap-2">

                            <a
                                href="{{ route('admin.categories.edit',$category) }}"
                                class="bg-yellow-500 hover:bg-yellow-600 text-white px-3 py-1 rounded">

                                Edit

                            </a>

                            <form
                                action="{{ route('admin.categories.destroy',$category) }}"
                                method="POST">

                                @csrf
                                @method('DELETE')

                                <button
                                    onclick="return confirm('Yakin ingin menghapus kategori ini?')"
                                    class="bg-red-600 hover:bg-red-700 text-white px-3 py-1 rounded">

                                    Hapus

                                </button>

                            </form>

                        </div>

                    </td>

                </tr>

            @empty

                <tr>

                    <td colspan="4" class="text-center p-5">

                        Belum ada kategori.

                    </td>

                </tr>

            @endforelse

        </tbody>

    </table>

    <div class="mt-6">

        {{ $categories->links() }}

    </div>

</div>

@endsection