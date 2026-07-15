<x-guest-layout>

    <div class="w-full max-w-md">

        <div class="bg-white shadow-xl rounded-2xl p-8">

            <h1 class="text-3xl font-bold text-center text-blue-900">
                Koperasi BI
            </h1>

            <p class="text-center text-gray-500 mt-2 mb-8">
                Welcome Back
            </p>

            <x-auth-session-status class="mb-4" :status="session('status')" />

            <form method="POST" action="{{ route('login') }}">

                @csrf

                {{-- Email --}}
                <div>

                    <x-input-label
                        for="email"
                        :value="'Email'" />

                    <x-text-input
                        id="email"
                        class="block mt-2 w-full rounded-lg"
                        type="email"
                        name="email"
                        :value="old('email')"
                        required
                        autofocus />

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

                {{-- Remember --}}
                <div class="mt-5 flex items-center">

                    <input
                        id="remember_me"
                        type="checkbox"
                        name="remember"
                        class="rounded border-gray-300">

                    <label
                        for="remember_me"
                        class="ml-2 text-sm text-gray-600">

                        Remember Me

                    </label>

                </div>

                {{-- Button --}}
                <div class="mt-8">

                    <button
                        type="submit"
                        class="w-full bg-blue-900 hover:bg-blue-800 text-white font-semibold py-3 rounded-xl transition">

                        Login

                    </button>

                </div>

                {{-- Register --}}
                <div class="mt-6 text-center">

                    <span class="text-gray-600">

                        Belum punya akun?

                    </span>

                    <a
                        href="{{ route('register') }}"
                        class="text-blue-900 font-semibold hover:underline">

                        Register

                    </a>

                </div>

            </form>

        </div>

    </div>

</x-guest-layout>