@extends('layouts.admin')

@section('content')

<div class="max-w-xl mx-auto">

    <div class="bg-white rounded-xl shadow p-6">

        <h1 class="text-2xl font-bold mb-6">
            ✏️ Edit Kategori
        </h1>

        <form action="{{ route('admin.categories.update', $category) }}" method="POST">

            @csrf
            @method('PUT')

            <div class="mb-5">

                <label class="block text-sm font-medium text-gray-700 mb-2">
                    Nama Kategori
                </label>

                <input
                    type="text"
                    name="name"
                    value="{{ old('name', $category->name) }}"
                    class="w-full rounded-lg border-gray-300 focus:ring-blue-500 focus:border-blue-500">

                @error('name')
                    <p class="text-red-500 text-sm mt-2">
                        {{ $message }}
                    </p>
                @enderror

            </div>

            <div class="flex gap-3">

                <button
                    type="submit"
                    class="bg-blue-600 hover:bg-blue-700 text-white px-5 py-2 rounded-lg">

                    Update

                </button>

                <a
                    href="{{ route('admin.categories.index') }}"
                    class="bg-gray-300 hover:bg-gray-400 px-5 py-2 rounded-lg">

                    Batal

                </a>

            </div>

        </form>

    </div>

</div>

@endsection