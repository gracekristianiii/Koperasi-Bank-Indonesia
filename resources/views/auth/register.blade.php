<x-guest-layout>

    <div class="w-full max-w-md">

        <div class="bg-white shadow-xl rounded-2xl p-8">

            <h1 class="text-3xl font-bold text-center text-blue-900">
                Koperasi BI
            </h1>

            <p class="text-center text-gray-500 mt-2 mb-8">
                Create Account
            </p>

            <form method="POST" action="{{ route('register') }}">

                @csrf

                {{-- Nama --}}
                <div>

                    <x-input-label
                        for="name"
                        :value="'Nama'" />

                    <x-text-input
                        id="name"
                        class="block mt-2 w-full rounded-lg"
                        type="text"
                        name="name"
                        :value="old('name')"
                        required
                        autofocus />

                    <x-input-error
                        :messages="$errors->get('name')"
                        class="mt-2" />

                </div>

                {{-- Email --}}
                <div class="mt-6">

                    <x-input-label
                        for="email"
                        :value="'Email'" />

                    <x-text-input
                        id="email"
                        class="block mt-2 w-full rounded-lg"
                        type="email"
                        name="email"
                        :value="old('email')"
                        required />

                    <x-input-error
                        :messages="$errors->get('email')"
                        class="mt-2" />

                </div>

                {{-- Password --}}
                <div class="mt-6">

                    <x-input-label
                        for="password"
                        :value="'Password'" />

                    <x-text-input
                        id="password"
                        class="block mt-2 w-full rounded-lg"
                        type="password"
                        name="password"
                        required />

                    <x-input-error
                        :messages="$errors->get('password')"
                        class="mt-2" />

                </div>

                {{-- Konfirmasi Password --}}
                <div class="mt-6">

                    <x-input-label
                        for="password_confirmation"
                        :value="'Konfirmasi Password'" />

                    <x-text-input
                        id="password_confirmation"
                        class="block mt-2 w-full rounded-lg"
                        type="password"
                        name="password_confirmation"
                        required />

                    <x-input-error
                        :messages="$errors->get('password_confirmation')"
                        class="mt-2" />

                </div>

                {{-- Button --}}
                <div class="mt-8">

                    <button
                        type="submit"
                        class="w-full bg-blue-900 hover:bg-blue-800 text-white font-semibold py-3 rounded-xl transition">

                        Register

                    </button>

                </div>

                {{-- Login --}}
                <div class="mt-6 text-center">

                    <span class="text-gray-600">

                        Sudah punya akun?

                    </span>

                    <a
                        href="{{ route('login') }}"
                        class="text-blue-900 font-semibold hover:underline">

                        Login

                    </a>

                </div>

            </form>

        </div>

    </div>

</x-guest-layout>