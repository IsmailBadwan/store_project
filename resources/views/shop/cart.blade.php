@extends('layouts.shop')
@section('content')

<h2 class="mb-4">Your Cart</h2>

@if (session('error'))
    <div class="alert alert-danger">{{ session('error') }}</div>
@endif
@if (session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif

@if (count($items) > 0)
    <table class="table">
        <thead>
            <tr>
                <th>Product</th>
                <th>Quantity</th>
                <th>Price</th>
                <th>Subtotal</th>
                <th></th>
            </tr>
        </thead>
        <tbody>
            @foreach ($items as $item)
                <tr>
                    <td>{{ $item['product']->name }}</td>
                    <td>{{ $item['quantity'] }}</td>
                    <td>${{ number_format($item['product']->price, 2) }}</td>
                    <td>${{ number_format($item['subtotal'], 2) }}</td>
                    <td>
                        <a href="{{ url('shop/cart/remove/' . $item['product']->id) }}" class="btn btn-sm btn-danger">Remove</a>
                    </td>
                </tr>
            @endforeach
        </tbody>
        <tfoot>
            <tr>
                <th colspan="3">Total</th>
                <th>${{ number_format($total, 2) }}</th>
                <th></th>
            </tr>
        </tfoot>
    </table>

    <hr>

    <h5>Confirm Your Order</h5>
    <form action="{{ url('shop/cart/checkout') }}" method="POST">
        @csrf
        <div class="mb-3">
            <label class="form-label">Your name</label>
            <input type="text" name="customer_name" class="form-control" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Delivery address</label>
            <input type="text" name="address" class="form-control" required>
        </div>
        <button type="submit" class="btn btn-success w-100">Confirm Order</button>
    </form>
@else
    <p>Your cart is empty. <a href="{{ url('shop') }}">Continue shopping</a></p>
@endif

@endsection
