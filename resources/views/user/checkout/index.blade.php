@extends('layouts.user')

@section('content')

<h1 class="text-4xl font-bold mb-8">
    Checkout
</h1>

@php
    $total = 0;

    foreach ($cart as $item) {
        $total += $item['price'] * $item['quantity'];
    }
@endphp

<div class="grid lg:grid-cols-3 gap-8">

    {{-- FORM CHECKOUT --}}
    <div class="lg:col-span-2">

        <div class="bg-white rounded-2xl shadow p-8">

            <form
                id="checkoutForm"
                action="{{ route('checkout.place') }}"
                method="POST">

                @csrf

                <div class="mb-6">
                    <label class="block font-semibold mb-2">
                        Full Name
                    </label>

                    <input
                        type="text"
                        name="customer_name"
                        value="{{ old('customer_name', auth()->user()->name) }}"
                        class="w-full border rounded-xl p-3"
                        required>
                </div>

                <div class="mb-6">
                    <label class="block font-semibold mb-2">
                        Phone Number
                    </label>

                    <input
                        type="text"
                        name="phone"
                        value="{{ old('phone') }}"
                        class="w-full border rounded-xl p-3"
                        required>
                </div>

                <div class="mb-6">
                    <label class="block font-semibold mb-2">
                        Delivery Address
                    </label>

                    <textarea
                        name="address"
                        rows="4"
                        class="w-full border rounded-xl p-3"
                        required>{{ old('address') }}</textarea>
                </div>

                <div class="mb-6">
                    <label class="block font-semibold mb-2">
                        Notes
                    </label>

                    <textarea
                        name="notes"
                        rows="3"
                        class="w-full border rounded-xl p-3">{{ old('notes') }}</textarea>
                </div>

                <div class="mb-6">
                    <label class="block font-semibold mb-3">
                        Payment Method
                    </label>

                    <div class="border rounded-xl p-4 bg-gray-50">

                        <label class="flex items-center gap-3">

                            <input
                                type="radio"
                                name="payment_method"
                                value="Cash"
                                checked>

                            <span>Cash</span>

                        </label>

                    </div>

                </div>

            </form>

        </div>

    </div>

    {{-- ORDER SUMMARY --}}
    <div>

        <div class="bg-white rounded-2xl shadow p-6">

            <h2 class="text-xl font-bold mb-6">
                Order Summary
            </h2>

            @foreach($cart as $item)

                <div class="flex justify-between mb-4">

                    <div>

                        <p class="font-medium">
                            {{ $item['name'] }}
                        </p>

                        <small class="text-gray-500">
                            Qty : {{ $item['quantity'] }}
                        </small>

                    </div>

                    <div class="font-semibold">

                        Rp {{ number_format($item['price'] * $item['quantity'],0,',','.') }}

                    </div>

                </div>

            @endforeach

            <hr class="my-5">

            <div class="flex justify-between text-2xl font-bold">

                <span>Total</span>

                <span>

                    Rp {{ number_format($total,0,',','.') }}

                </span>

            </div>

            <button
                type="submit"
                form="checkoutForm"
                class="w-full mt-6 bg-blue-900 hover:bg-blue-800 text-white py-3 rounded-xl transition">

                Place Order

            </button>

        </div>

    </div>

</div>

@endsection