@extends('layouts.admin')

@section('content')

<div class="max-w-4xl mx-auto">

    <div class="mb-8">
        <h1 class="text-3xl font-bold text-gray-800">
            Profil Saya
        </h1>

        <p class="text-gray-500 mt-2">
            Kelola informasi akun administrator.
        </p>
    </div>

    <div class="bg-white rounded-2xl shadow-lg overflow-hidden">

        <!-- Header -->
        <div class="bg-blue-900 px-8 py-8 flex items-center gap-6">

            <div class="w-24 h-24 rounded-full bg-white flex items-center justify-center
                        text-blue-900 text-4xl font-bold shadow">

                {{ strtoupper(substr(Auth::user()->name,0,1)) }}

            </div>

            <div>

                <h2 class="text-3xl font-bold text-white">

                    {{ Auth::user()->name }}

                </h2>

                <p class="text-blue-200 mt-1">

                    {{ ucfirst(Auth::user()->role) }}

                </p>

            </div>

        </div>

        <!-- Body -->
        <div class="p-8">

            <div class="grid grid-cols-2 gap-y-6">

                <div>

                    <p class="text-gray-500 text-sm">
                        Nama
                    </p>

                    <p class="font-semibold text-lg">
                        {{ Auth::user()->name }}
                    </p>

                </div>

                <div>

                    <p class="text-gray-500 text-sm">
                        Email
                    </p>

                    <p class="font-semibold text-lg">
                        {{ Auth::user()->email }}
                    </p>

                </div>

                <div>

                    <p class="text-gray-500 text-sm">
                        Role
                    </p>

                    <span class="inline-block mt-1 px-3 py-1 rounded-full bg-blue-100 text-blue-900 font-semibold">

                        {{ ucfirst(Auth::user()->role) }}

                    </span>

                </div>

                <div>

                    <p class="text-gray-500 text-sm">
                        Bergabung
                    </p>

                    <p class="font-semibold text-lg">

                        {{ Auth::user()->created_at->format('d F Y') }}

                    </p>

                </div>

            </div>

            <hr class="my-8">

            <div class="flex gap-4">

                <a href="{{ route('profile.edit') }}"
                   class="px-6 py-3 bg-blue-900 text-white rounded-lg hover:bg-blue-800 transition">

                    Edit Profil

                </a>

                <form action="{{ route('logout') }}" method="POST">

                    @csrf

                    <button
                        class="px-6 py-3 bg-red-600 text-white rounded-lg hover:bg-red-700 transition">

                        Logout

                    </button>

                </form>

            </div>

        </div>

    </div>

</div>

@endsection