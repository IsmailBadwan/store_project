@extends('layouts.admin')
@section('content')
<div class="py-3">
    <form action="{{ url('admin/categories/update') }}" method="POST">
        @csrf
        <input type="hidden" name="id" value="{{ $category->id }}">

        <div class="mb-3">
            <label for="name" class="form-label">category name</label>
            <input type="text" class="form-control" id="name" name="name" value="{{ $category->name }}">
        </div>
        <div class="mb-3">
            <input type="submit" value="save" class="btn btn-info">
        </div>
    </form>
</div>
@endsection
