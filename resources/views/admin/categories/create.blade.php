@extends('layouts.admin')

@section('content')

<div class="max-w-xl">

    <h1 class="text-3xl font-bold mb-6">
        Tambah Kategori
    </h1>

    <form
        action="{{ route('admin.categories.store') }}"
        method="POST"
        class="bg-white p-6 rounded-lg shadow">

        @csrf

        <div class="mb-5">

            <label class="block mb-2 font-medium">
                Nama Kategori
            </label>

            <input
                type="text"
                name="name"
                value="{{ old('name') }}"
                class="border rounded-lg w-full p-3">

            @error('name')

                <p class="text-red-500 mt-2 text-sm">

                    {{ $message }}

                </p>

            @enderror

        </div>

        <div class="flex gap-3">

            <button
                type="submit"
                class="bg-green-600 hover:bg-green-700 text-white px-5 py-3 rounded-lg">

                Simpan

            </button>

            <a
                href="{{ route('admin.categories.index') }}"
                class="bg-gray-300 hover:bg-gray-400 px-5 py-3 rounded-lg">

                Batal

            </a>

        </div>

    </form>

</div>

@endsection