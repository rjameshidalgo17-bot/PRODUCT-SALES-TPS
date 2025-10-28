@extends('layouts.app')

@section('content')
<h1>Edit Product</h1>

<form action="{{ route('products.update', $product) }}" method="POST">
    @csrf
    @method('PUT')

    <label for="name">Product Name:</label>
    <input type="text" name="name" value="{{ $product->name }}" required><br><br>

    <label for="price">Price:</label>
    <input type="number" name="price" step="0.01" value="{{ $product->price }}" required><br><br>

    <label for="stock">Stock:</label>
    <input type="number" name="stock" value="{{ $product->stock }}" required><br><br>

    <button type="submit">Update</button>
    <a href="{{ route('products.index') }}">Cancel</a>
</form>
@endsection
