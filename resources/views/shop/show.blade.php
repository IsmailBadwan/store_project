@extends('layouts.shop')
@section('content')

<div class="row">
    <div class="col-md-6">
        <div class="bg-light d-flex align-items-center justify-content-center" style="height: 350px;">
            <span class="text-muted">No image</span>
        </div>
    </div>
    <div class="col-md-6">
        <h2>{{ $product->name }}</h2>
        <p class="text-muted">{{ $product->category_name }}</p>
        <p>{{ $product->description }}</p>
        <h4 class="text-primary">${{ number_format($product->price, 2) }}</h4>
        <p>In stock: {{ $product->quantity }}</p>

        <hr>

        <h5>Buy Now</h5>
        <form action="{{ url('shop/order') }}" method="POST">
            @csrf
            <input type="hidden" name="product_id" value="{{ $product->id }}">

            <div class="mb-3">
                <label class="form-label">Your name</label>
                <input type="text" name="customer_name" class="form-control" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Delivery address</label>
                <input type="text" name="address" class="form-control" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Quantity</label>
                <input type="number" name="quantity" value="1" min="1" max="{{ $product->quantity }}" class="form-control" required>
            </div>

            <button type="submit" class="btn btn-success w-100">Place Order</button>
        </form>
    </div>
</div>

@endsection
