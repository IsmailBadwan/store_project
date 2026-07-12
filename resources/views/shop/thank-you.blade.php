@extends('layouts.shop')
@section('content')

<div class="text-center py-5">
    <h2 class="text-success mb-3">🎉 Thank you for your order!</h2>
    <p>We've received your order and will process it shortly.</p>
    <a href="{{ url('shop') }}" class="btn btn-primary mt-3">Continue Shopping</a>
</div>

@endsection
