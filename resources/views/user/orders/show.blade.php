@extends('layouts.user')

@section('content')

<a
    href="{{ route('orders.index') }}"
    class="text-blue-900 hover:underline">

    ← Back to My Orders

</a>

<div class="bg-white rounded-2xl shadow p-8 mt-6">

    <div class="flex justify-between items-center">

        <div>

            <h1 class="text-4xl font-bold">

                Order #{{ $order->id }}

            </h1>

            <p class="text-gray-500 mt-2">

                {{ $order->created_at->format('d M Y H:i') }}

            </p>

        </div>

        <span class="bg-yellow-100 text-yellow-700 px-4 py-2 rounded-full">

            {{ ucfirst($order->status) }}

        </span>

    </div>

    <hr class="my-8">

    <div class="grid md:grid-cols-2 gap-8">

        <div>

            <h2 class="font-bold text-xl mb-4">

                Customer

            </h2>

            <p>{{ $order->customer_name }}</p>
            <p>{{ $order->phone }}</p>
            <p>{{ $order->address }}</p>

        </div>

        <div>

            <h2 class="font-bold text-xl mb-4">

                Payment

            </h2>

            <p>{{ $order->payment_method }}</p>

        </div>

    </div>

    <hr class="my-8">

    <h2 class="text-2xl font-bold mb-6">

        Products

    </h2>

    @foreach($order->orderItems as $item)

    <div class="flex justify-between border-b py-4">

        <div>

            {{ $item->product->name }}

            <p class="text-gray-500">

                Qty : {{ $item->quantity }}

            </p>

        </div>

        <div>

            Rp {{ number_format($item->price * $item->quantity,0,',','.') }}

        </div>

    </div>

    @endforeach

    <div class="flex justify-end mt-8">

        <h2 class="text-3xl font-bold">

            Total :

            Rp {{ number_format($order->total,0,',','.') }}

        </h2>

    </div>

</div>

@endsection