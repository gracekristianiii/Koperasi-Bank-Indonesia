@extends('layouts.admin')

@section('content')

@if(session('success'))

<div class="mb-6 bg-green-100 text-green-700 p-4 rounded-lg">

    {{ session('success') }}

</div>

@endif
<div class="bg-white rounded-xl shadow p-8">

    <div class="flex justify-between items-center mb-8">

        <h1 class="text-3xl font-bold">
            Detail Pesanan #{{ $order->id }}
        </h1>

        <a href="{{ route('admin.orders.index') }}"
            class="bg-gray-500 hover:bg-gray-600 text-white px-5 py-3 rounded-lg">

            ← Kembali

        </a>

    </div>

    {{-- Informasi Customer --}}
    <div class="grid md:grid-cols-2 gap-8 mb-8">

        <div>

            <h2 class="text-xl font-semibold mb-4">
                Informasi Customer
            </h2>

            <table class="w-full">

                <tr>
                    <td class="py-2 font-semibold w-40">Nama</td>
                    <td>{{ $order->customer_name }}</td>
                </tr>

                <tr>
                    <td class="py-2 font-semibold">Phone</td>
                    <td>{{ $order->phone }}</td>
                </tr>

                <tr>
                    <td class="py-2 font-semibold">Address</td>
                    <td>{{ $order->address }}</td>
                </tr>

                <tr>
                    <td class="py-2 font-semibold">Notes</td>
                    <td>{{ $order->notes ?: '-' }}</td>
                </tr>

                <tr>
                    <td class="py-2 font-semibold">Payment</td>
                    <td>{{ $order->payment_method }}</td>
                </tr>

            </table>

        </div>

        <div>

            <h2 class="text-xl font-semibold mb-4">
                Status Pesanan
            </h2>

            <form
    action="{{ route('admin.orders.updateStatus',$order) }}"
    method="POST">

    @csrf
    @method('PATCH')

    <select
        name="status"
        onchange="this.form.submit()"
        class="
        w-52
        rounded-lg
        p-3
        font-semibold

        @if($order->status=='pending')
        bg-yellow-100 text-yellow-700
        @endif

        @if($order->status=='processing')
        bg-blue-100 text-blue-700
        @endif

        @if($order->status=='ready')
        bg-purple-100 text-purple-700
        @endif

        @if($order->status=='completed')
        bg-green-100 text-green-700
        @endif

        @if($order->status=='cancelled')
        bg-red-100 text-red-700
        @endif
        ">

        <option value="pending"
            @selected($order->status=='pending')>

            🟡 Pending

        </option>

        <option value="processing"
            @selected($order->status=='processing')>

            🔵 Processing

        </option>

        <option value="ready"
            @selected($order->status=='ready')>

            🟣 Ready

        </option>

        <option value="completed"
            @selected($order->status=='completed')>

            🟢 Completed

        </option>

        <option value="cancelled"
            @selected($order->status=='cancelled')>

            🔴 Cancelled

        </option>

    </select>

</form>

        </div>

    </div>

    {{-- Produk --}}
    <h2 class="text-2xl font-bold mb-4">
        Daftar Produk
    </h2>

    <table class="w-full border">

        <thead class="bg-blue-900 text-white">

            <tr>

                <th class="p-4 text-left">Produk</th>

                <th class="p-4">Qty</th>

                <th class="p-4">Harga</th>

                <th class="p-4">Subtotal</th>

            </tr>

        </thead>

        <tbody>

            @foreach($order->orderItems as $item)

            <tr class="border-b">

                <td class="p-4">

                    {{ $item->product->name }}

                </td>

                <td class="text-center">

                    {{ $item->quantity }}

                </td>

                <td class="text-center">

                    Rp {{ number_format($item->price,0,',','.') }}

                </td>

                <td class="text-center">

                    Rp {{ number_format($item->price * $item->quantity,0,',','.') }}

                </td>

            </tr>

            @endforeach

        </tbody>

        <tfoot>

            <tr class="bg-gray-100 font-bold">

                <td colspan="3" class="text-right p-4">

                    Total

                </td>

                <td class="text-center">

                    Rp {{ number_format($order->total,0,',','.') }}

                </td>

            </tr>

        </tfoot>

    </table>

</div>

@endsection