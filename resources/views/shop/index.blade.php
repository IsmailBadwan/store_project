@extends('layouts.shop')
@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Our Products</h2>
    <a href="{{ url('shop/cart') }}" class="btn btn-outline-dark">🛒 View Cart</a>
</div>

@if (session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif

<div class="row g-4">
    @forelse ($products as $product)
        <div class="col-md-4">
            <div class="card h-100">
                <div class="bg-light d-flex align-items-center justify-content-center" style="height: 200px;">
                    <span class="text-muted">No image</span>
                </div>
                <div class="card-body d-flex flex-column">
                    <h5 class="card-title">{{ $product->name }}</h5>
                    <p class="text-muted mb-1">{{ $product->category_name }}</p>
                    <p class="fw-bold">${{ number_format($product->price, 2) }}</p>

                    <a href="{{ url('shop/product/' . $product->id) }}" class="btn btn-primary mb-2">View Details</a>

                    <form action="{{ url('shop/cart/add') }}" method="POST">
                        @csrf
                        <input type="hidden" name="product_id" value="{{ $product->id }}">
                        <input type="hidden" name="quantity" value="1">
                        <button type="submit" class="btn btn-success w-100">Add to Cart</button>
                    </form>
                </div>
            </div>
        </div>
    @empty
        <p>No products available right now.</p>
    @endforelse
</div>

@endsection
