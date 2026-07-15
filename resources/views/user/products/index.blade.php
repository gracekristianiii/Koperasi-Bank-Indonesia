@extends('layouts.user')

@section('content')

<h1 class="text-4xl font-bold mb-8">

    @if(request('category'))

        {{ $categories->firstWhere('id', request('category'))->name }}

    @else

        All Products

    @endif

</h1>

<form action="{{ route('user.products') }}" method="GET" class="mb-8">

    <input
        type="text"
        name="search"
        value="{{ request('search') }}"
        placeholder="🔍 Search products..."
        class="w-full md:w-96 rounded-xl border border-gray-300 px-5 py-3 shadow-sm focus:ring-2 focus:ring-blue-600 focus:outline-none">

    @if(request('category'))
        <input
            type="hidden"
            name="category"
            value="{{ request('category') }}">
    @endif

</form>

<div class="flex gap-3 mb-8 overflow-x-auto">

    {{-- ALL --}}
    <a
        href="{{ route('user.products') }}"
        class="px-4 py-2 rounded-full transition
        {{ request('category')
            ? 'border bg-white hover:bg-blue-50'
            : 'bg-blue-900 text-white'
        }}">

        All

    </a>

    @foreach($categories as $category)

        <a
            href="{{ route('user.products', [
                'category' => $category->id
            ]) }}"

            class="px-4 py-2 rounded-full transition

            {{ request('category') == $category->id
                ? 'bg-blue-900 text-white'
                : 'border bg-white hover:bg-blue-50'
            }}">

            {{ $category->name }}

        </a>

    @endforeach

</div>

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

<div class="mt-10">

    {{ $products->withQueryString()->links() }}

</div>

@endsection