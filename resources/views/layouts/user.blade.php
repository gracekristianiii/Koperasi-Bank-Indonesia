<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Koperasi BI</title>

    @vite(['resources/css/app.css','resources/js/app.js'])
</head>

<body class="bg-gray-100">

    <!-- ================= NAVBAR ================= -->

    <nav class="bg-blue-900 text-white shadow">

        <div class="max-w-7xl mx-auto px-6">

            <div class="flex justify-between items-center h-16">

                <!-- Logo -->
                <a href="{{ route('home') }}"
                    class="text-3xl font-bold">

                    Koperasi BI

                </a>

                <!-- Menu -->
                <div class="flex items-center gap-8">

                    <a href="{{ route('home') }}"
                        class="hover:text-blue-200 transition">

                        Home

                    </a>

                    <a href="{{ route('user.products') }}"
                        class="hover:text-blue-200 transition">

                        Products

                    </a>

                    <a href="{{ route('orders.index') }}"
                        class="hover:text-blue-200 transition">

                        My Orders

                    </a>

                    <a href="{{ route('cart.index') }}"
                        class="hover:text-blue-200 transition">

                        Cart

                    </a>

                    <!-- Dropdown User -->
                    <div class="relative group">

                        <button
                            class="flex items-center gap-2 hover:text-blue-200 transition">

                            {{ Auth::user()->name }}

                            <svg xmlns="http://www.w3.org/2000/svg"
                                class="w-4 h-4"
                                fill="none"
                                viewBox="0 0 24 24"
                                stroke="currentColor">

                                <path stroke-linecap="round"
                                    stroke-linejoin="round"
                                    stroke-width="2"
                                    d="M19 9l-7 7-7-7" />

                            </svg>

                        </button>

                        <div
                            class="absolute right-0  w-44 top-full bg-white rounded-xl shadow-lg opacity-0 invisible group-hover:opacity-100 group-hover:visible transition duration-200 z-50">

                            <form
                                method="POST"
                                action="{{ route('logout') }}">

                                @csrf

                                <button
                                    type="submit"
                                    class="w-full text-left px-4 py-3 text-gray-700 hover:bg-gray-100 rounded-xl">

                                    🚪 Logout

                                </button>

                            </form>

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </nav>

    <!-- ================= CONTENT ================= -->

    <main class="max-w-7xl mx-auto px-6 py-8">

        @yield('content')

    </main>

</body>

</html>