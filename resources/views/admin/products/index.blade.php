@extends('layouts.admin')
@section('content')
<div class="py-5">
    <div class="d-flex justify-content mb-3">
        <a href="{{ url('admin/products/create') }}" class="btn btn-success">+ New Product</a>
    </div>
    <table class="table">
  <thead>
    <tr>
      <th scope="col">#</th>
      <th scope="col">product name</th>
      <th scope="col">product's quantity</th>
      <th scope="col">product's price</th>
      <th scope="col">product's category</th>
      <th scope="col">events</th>
    </tr>
  </thead>
  <tbody>
    @forelse ($products as $product)
    <tr>
      <th scope="row">{{ $loop->iteration }}</th>
      <td>{{ $product->name }}</td>
      <td>{{ $product->quantity }}</td>
      <td>{{ $product->price }}</td>
      <td>{{ $product->category_name}}</td>
      <td>
        <form action="{{ url('admin/products/' . $product->id) }}" method="POST" style="display:inline;">
            @csrf
            @method('DELETE')
            <button type="submit" class="btn btn-danger" onclick="return confirm('Are you sure you want to delete this product?')">Delete</button>
        </form>
<a href="{{ url('admin/products/edit') }}?id={{ $product->id }}" class="btn btn-info">Edit</a></td>
    </tr>
    @empty
    <tr>
      <td colspan="6" class="text-center">No products found.</td>
    </tr>
    @endforelse
  </tbody>
</table>
</div>
@endsection
