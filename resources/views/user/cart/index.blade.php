@extends('layouts.user')

@section('content')

<h1 class="text-4xl font-bold mb-8">

    Shopping Cart

</h1>

@if(session('success'))

    <div class="bg-green-100 text-green-800 p-4 rounded-lg mb-6">

        {{ session('success') }}

    </div>

@endif

@if(count($cart) > 0)

<table class="w-full bg-white rounded-xl shadow overflow-hidden">

    <thead class="bg-blue-900 text-white">

    <tr>

        <th class="p-4 text-left">Product</th>

        <th>Price</th>

        <th>Quantity</th>

        <th>Subtotal</th>

        <th>Action</th>

    </tr>

</thead>

    <tbody>

        @php

            $total = 0;

        @endphp

        @foreach($cart as $item)

            @php

                $subtotal = $item['price'] * $item['quantity'];

                $total += $subtotal;

            @endphp

            <tr class="border-b">

                <td class="p-4 flex items-center gap-4">

                    <img
                        src="{{ asset('storage/'.$item['image']) }}"
                        class="w-20 h-20 rounded object-cover">

                    <div>

                        {{ $item['name'] }}

                    </div>

                </td>

                <td>

                    Rp {{ number_format($item['price'],0,',','.') }}

                </td>

                <td>

                <form
                    action="{{ route('cart.update', $item['id']) }}"
                    method="POST"
                    class="flex items-center gap-2">

                    @csrf
                    @method('PATCH')

                    <input
                        type="number"
                        name="quantity"
                        value="{{ $item['quantity'] }}"
                        min="1"
                        class="w-20 border rounded-lg text-center py-2">

                    <button
                        class="bg-blue-900 text-white px-3 py-2 rounded-lg">

                        Update

                    </button>

                </form>

</td>

                <td>

                    Rp {{ number_format($subtotal,0,',','.') }}

                </td>

                <td>

                <form
                    action="{{ route('cart.destroy', $item['id']) }}"
                    method="POST">

                    @csrf
                    @method('DELETE')

                    <button
                        class="bg-red-500 text-white px-4 py-2 rounded-lg hover:bg-red-600">

                        Remove

                    </button>

                </form>

                </td>

            </tr>

        @endforeach

    </tbody>

</table>

<div class="mt-8 text-right">

    <h2 class="text-2xl font-bold">

        Total :

        Rp {{ number_format($total,0,',','.') }}

    </h2>

</div>

<div class="mt-8 flex justify-end">

    <div class="text-right">

        <a
            href="{{ route('checkout') }}"
            class="inline-block mt-5 bg-blue-900 text-white px-8 py-3 rounded-xl hover:bg-blue-800">

            Checkout

        </a>

    </div>

</div>

@else

<div class="bg-white rounded-xl shadow p-10 text-center">

    <h2 class="text-2xl font-semibold">

        Your cart is empty.

    </h2>

    <a
        href="{{ route('user.products') }}"
        class="inline-block mt-6 bg-blue-900 text-white px-6 py-3 rounded-lg">

        Continue Shopping

    </a>

</div>

@endif

@endsection