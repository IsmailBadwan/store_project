@extends('layouts.admin')
@section('content')
<div class="py-5">
    <div class="d-flex justify-content mb-3">
        <a href="{{ url('admin/categories/create') }}" class="btn btn-success">+ New Category</a>
    </div>
    <table class="table">
  <thead>
    <tr>
      <th scope="col">#</th>
      <th scope="col">category name</th>
      <th scope="col">events</th>
    </tr>
  </thead>
  <tbody>
    @forelse ($categories as $category)
    <tr>
      <th scope="row">{{ $loop->iteration }}</th>
      <td>{{ $category->name }}</td>
      <td>
        <form action="{{ url('admin/categories/' . $category->id) }}" method="POST" style="display:inline;">
            @csrf
            @method('DELETE')
            <button type="submit" class="btn btn-danger" onclick="return confirm('Are you sure you want to delete this category?')">Delete</button>
        </form>
            <a href="{{ url('admin/categories/edit') }}?id={{ $category->id }}" class="btn btn-info">Edit</a>
    </td>
    </tr>
    @empty
    <tr>
      <td colspan="6" class="text-center">No category found.</td>
    </tr>
    @endforelse
  </tbody>
</table>
</div>
@endsection
