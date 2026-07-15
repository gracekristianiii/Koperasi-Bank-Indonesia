@extends('layouts.user')

@section('content')

<div class="mb-8">

    <a href="{{ route('user.products') }}"
        class="text-blue-900 hover:underline">

        ← Back to Products

    </a>

</div>

<div class="bg-white rounded-2xl shadow-lg p-8">

    <div class="grid md:grid-cols-2 gap-10">

        {{-- IMAGE --}}

        <div>

            <img
                src="{{ asset('storage/'.$product->image) }}"
                alt="{{ $product->name }}"
                class="w-full rounded-xl shadow">

        </div>

        {{-- INFORMATION --}}

        <div>

            <span
                class="bg-blue-100 text-blue-900 px-3 py-1 rounded-full text-sm">

                {{ $product->category->name }}

            </span>

            <h1 class="text-4xl font-bold mt-4">

                {{ $product->name }}

            </h1>

            <h2 class="text-3xl font-bold text-blue-900 mt-5">

                Rp {{ number_format($product->price,0,',','.') }}

            </h2>

            <div class="mt-8">

                <h3 class="font-semibold text-lg">

                    Description

                </h3>

                <p class="text-gray-600 mt-2">

                    {{ $product->description }}

                </p>

            </div>

            <div class="mt-8">

                <p>

                    <strong>Stock :</strong>

                    {{ $product->stock }}

                </p>

            </div>

            <div class="mt-8">

    <h3 class="font-semibold mb-3">

        Quantity

    </h3>

    <div class="flex items-center gap-4">

        <button
            type="button"
            onclick="decreaseQty()"
            class="w-10 h-10 rounded-lg bg-gray-200 hover:bg-gray-300">

            -

        </button>

        <input
            id="quantity"
            type="number"
            value="1"
            min="1"
            max="{{ $product->stock }}"
            class="w-20 text-center border rounded-lg py-2">

        <button
            type="button"
            onclick="increaseQty()"
            class="w-10 h-10 rounded-lg bg-gray-200 hover:bg-gray-300">

            +

        </button>

    </div>

</div>

<div class="mt-10">

    <form action="{{ route('cart.store') }}" method="POST">

    @csrf

    <input
        type="hidden"
        name="product_id"
        value="{{ $product->id }}">

    <input
        type="hidden"
        id="qtyInput"
        name="quantity"
        value="1">

    <button
        type="submit"
        class="bg-blue-900 text-white px-8 py-3 rounded-xl hover:bg-blue-800 transition">

        Add to Cart

    </button>

</form>

</div>

        </div>

    </div>

</div>

<script>

function increaseQty(){

    let qty = document.getElementById('quantity');

    let max = parseInt(qty.max);

    let value = parseInt(qty.value);

    if(value < max){

        qty.value = value + 1;

    }

    syncQty();
}

function decreaseQty(){

    let qty = document.getElementById('quantity');

    let value = parseInt(qty.value);

    if(value > 1){

        qty.value = value - 1;

    }

    syncQty();
}

function syncQty(){

    document.getElementById('qtyInput').value =
        document.getElementById('quantity').value;

}
</script>
@endsection
