@extends('layouts.user')

@section('content')

<div class="flex justify-between items-center mb-8">

    <div>

        <h1 class="text-4xl font-bold">
            My Orders
        </h1>

        <p class="text-gray-500 mt-2">
            View all your purchase history.
        </p>

    </div>

</div>

{{-- Success Alert --}}
@if(session('success'))

<div class="mb-8 bg-green-50 border border-green-200 rounded-2xl p-6">

    <div class="flex items-start gap-4">

        <div class="text-3xl">
            ✅
        </div>

        <div>

            <h2 class="text-xl font-bold text-green-700">
                Order placed successfully!
            </h2>

            <p class="text-green-600 mt-2">
                Your order has been received.
                Our staff will process your order shortly.
            </p>

            @if(session('order_id'))

                <p class="mt-3 font-semibold text-green-700">
                    Order ID :
                    #{{ session('order_id') }}
                </p>

            @endif

        </div>

    </div>

</div>

@endif

@if($orders->count() == 0)

<div class="bg-white rounded-2xl shadow p-12 text-center">

    <h2 class="text-2xl font-semibold">
        No Orders Yet
    </h2>

    <p class="text-gray-500 mt-3">
        Start shopping and place your first order.
    </p>

    <a
        href="{{ route('user.products') }}"
        class="inline-block mt-6 bg-blue-900 hover:bg-blue-800 text-white px-6 py-3 rounded-xl transition">

        Browse Products

    </a>

</div>

@else

<div class="space-y-6">

    @foreach($orders as $order)

    <div class="bg-white rounded-2xl shadow hover:shadow-lg transition p-6">

        <div class="flex justify-between items-start">

            <div>

                <h2 class="text-2xl font-bold">
                    Order #{{ $order->id }}
                </h2>

                <p class="text-gray-500 mt-1">
                    {{ $order->created_at->format('d M Y H:i') }}
                </p>

            </div>

            <div>

                @switch($order->status)

                    @case('pending')

                        <span class="bg-yellow-100 text-yellow-700 px-4 py-2 rounded-full text-sm font-medium">
                            Pending
                        </span>

                    @break

                    @case('processing')

                        <span class="bg-blue-100 text-blue-700 px-4 py-2 rounded-full text-sm font-medium">
                            Processing
                        </span>

                    @break

                    @case('ready')

                        <span class="bg-indigo-100 text-indigo-700 px-4 py-2 rounded-full text-sm font-medium">
                            Ready
                        </span>

                    @break

                    @case('completed')

                        <span class="bg-green-100 text-green-700 px-4 py-2 rounded-full text-sm font-medium">
                            Completed
                        </span>

                    @break

                    @default

                        <span class="bg-red-100 text-red-700 px-4 py-2 rounded-full text-sm font-medium">
                            Cancelled
                        </span>

                @endswitch

            </div>

        </div>

        <hr class="my-6">

        <div class="flex justify-between items-center">

            <div>

                <p class="text-gray-500">
                    Total Payment
                </p>

                <h3 class="text-2xl font-bold text-blue-900">
                    Rp {{ number_format($order->total, 0, ',', '.') }}
                </h3>

            </div>

            <a
                href="{{ route('orders.show', $order) }}"
                class="bg-blue-900 hover:bg-blue-800 text-white px-6 py-3 rounded-xl transition">

                View Detail

            </a>

        </div>

    </div>

    @endforeach

</div>

@endif

@endsection