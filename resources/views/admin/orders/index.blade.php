@extends('layouts.admin')

@section('content')

<div class="bg-white rounded-xl shadow p-6">

    <div class="flex justify-between items-center mb-6">

        <h1 class="text-3xl font-bold">

            Daftar Pesanan

        </h1>

    </div>

    <div class="overflow-x-auto">

        <table class="w-full">

            <thead>

                <tr class="bg-blue-900 text-white">

                    <th class="p-4">Order</th>

                    <th class="p-4">Customer</th>

                    <th class="p-4">Phone</th>

                    <th class="p-4">Total</th>

                    <th class="p-4">Status</th>

                    <th class="p-4">Action</th>

                </tr>

            </thead>

            <tbody>

                @forelse($orders as $order)

                <tr class="border-b">

                    <td class="p-4">

                        #{{ $order->id }}

                    </td>

                    <td>

                        {{ $order->customer_name }}

                    </td>

                    <td>

                        {{ $order->phone }}

                    </td>

                    <td>

                        Rp {{ number_format($order->total,0,',','.') }}

                    </td>

                    <td>

                        {{ ucfirst($order->status) }}

                    </td>

                    <td>

                        <a
                            href="{{ route('admin.orders.show',$order) }}"
                            class="bg-blue-900 text-white px-4 py-2 rounded">

                            Detail

                        </a>

                    </td>

                </tr>

                @empty

                <tr>

                    <td colspan="6" class="text-center p-8">

                        Belum ada pesanan.

                    </td>

                </tr>

                @endforelse

            </tbody>

        </table>

    </div>

</div>

@endsection