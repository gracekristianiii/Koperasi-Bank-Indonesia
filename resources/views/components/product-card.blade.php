<div class="bg-white rounded-xl border border-gray-200 shadow-sm hover:shadow-lg transition duration-300 overflow-hidden flex flex-col">
    <a href="{{ route('user.products.show', $product) }}">

    <img
        src="{{ asset('storage/'.$product->image) }}"
        alt="{{ $product->name }}"
        class="w-full aspect-square object-cover">
    </a>
    <div class="p-4 flex flex-col flex-1">

        <span class="text-xs text-blue-700 bg-blue-100 px-2 py-1 rounded-full w-fit">
            {{ $product->category->name }}
        </span>

        <a href="{{ route('user.products.show', $product) }}">

        <h2 class="mt-3 font-semibold hover:text-blue-700">

        {{ $product->name }}

    </h2>

</a>

        <p class="mt-2 text-2xl font-bold text-blue-900">
            Rp {{ number_format($product->price,0,',','.') }}
        </p>

        <button
            class="mt-auto w-full bg-blue-900 hover:bg-blue-800 text-white py-2 rounded-lg transition">
            Add to Cart
        </button>

    </div>

</div>