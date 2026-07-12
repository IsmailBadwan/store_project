@extends('layouts.admin')
@section('content')
<div class="py-5">
    <h3 class="mb-4">Customer Orders</h3>
    <table class="table">
        <thead>
            <tr>
                <th>#</th>
                <th>Customer</th>
                <th>Address</th>
                <th>Product</th>
                <th>Quantity</th>
                <th>Total</th>
                <th>Date</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($orders as $order)
                <tr>
                    <th>{{ $loop->iteration }}</th>
                    <td>{{ $order->customer_name }}</td>
                    <td>{{ $order->address }}</td>
                    <td>{{ $order->product_name }}</td>
                    <td>{{ $order->quantity }}</td>
                    <td>${{ number_format($order->total_price, 2) }}</td>
                    <td>{{ $order->created_at }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" class="text-center">No orders yet.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
