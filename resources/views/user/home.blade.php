@extends('layouts.user')

@section('content')

<!-- HERO -->

<div class="bg-gradient-to-r from-blue-900 to-blue-700 rounded-3xl p-12 text-white">

    <div class="max-w-3xl">

        <h1 class="text-5xl font-bold mb-4">

            UMKM PRODUCTS

        </h1>

        <p class="text-lg text-blue-100 mb-8">

            Discover quality products from local MSMEs
            at the best prices.

        </p>

        <a href="#products"
            class="bg-white text-blue-900 px-6 py-3 rounded-xl font-semibold hover:bg-gray-200">

            Shop Now

        </a>

    </div>

</div>

<!-- SEARCH -->

<div class="mt-10 flex justify-center">

    <form
        action="{{ route('user.products') }}"
        method="GET"
        class="w-full max-w-xl">

        <input
            type="text"
            name="search"
            placeholder="🔍 Search products..."
            class="w-full rounded-xl border border-gray-300 px-5 py-3 shadow-sm
                   focus:outline-none
                   focus:ring-2
                   focus:ring-blue-600">

    </form>

</div>

<!-- CATEGORY -->

<div class="mt-10">

    <h2 class="text-2xl font-bold mb-4">

        Categories

    </h2>

    <div class="flex flex-wrap gap-3">

        <button class="bg-blue-900 text-white px-5 py-2 rounded-full">

            All

        </button>

        @foreach($categories as $category)

            <button
                class="bg-white shadow px-5 py-2 rounded-full hover:bg-blue-100">

                {{ $category->name }}

            </button>

        @endforeach

    </div>

</div>

<!-- PRODUCTS -->

<div id="products" class="mt-12">

    <h2 class="text-2xl font-bold mb-6">

        Featured Products

    </h2>

    <div class="grid
    grid-cols-2
    sm:grid-cols-2
    md:grid-cols-3
    lg:grid-cols-4
    xl:grid-cols-5
    gap-6">


        @foreach($products as $product)

            @include('components.product-card', [
                'product' => $product
    ])

        @endforeach

        

    </div>

</div>

@endsection