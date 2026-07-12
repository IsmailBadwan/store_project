@extends('layouts.admin')
@section('content')
<div class="py-3">
<form action="{{ url('admin/products') }}" method="POST">
    @csrf

    <div class="mb-3">
       <label for="name" class="form-label">product name</label>
       <input type="text" class="form-control" id="name" name="name" placeholder="product name">
    </div>

    <div class="mb-3">
       <label for="quantity" class="form-label">product's quantity</label>
       <input type="number" class="form-control" id="quantity" name="quantity" placeholder="product's quantity">
    </div>

    <div class="mb-3">
       <label for="price" class="form-label">product's price</label>
       <input type="number" class="form-control" id="price" name="price" placeholder="product's price">
    </div>

    <div class="mb-3">
        <label for="description" class="form-label">product's description</label>
        <textarea class="form-control" id="description" name="description" rows="3"></textarea>
    </div>

    <div class="mb-3">
        <label for="category" class="form-label">choose product's category</label>
        <select class="form-control" name="category_id" id="category">
                <option value="#"></option>
            @foreach ($categories as $category)
                <option value="{{$category->id}}">{{$category->name}}</option>
            @endforeach
        </select>
    </div>

    <div class="mb-3">
        <input type="submit" value="save" class="btn btn-info">
    </div>
</form>
</div>
@endsection
