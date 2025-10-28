@extends('layouts.app')

@section('content')
<h1>Add New Product</h1>

<form action="{{ route('products.store') }}" method="POST">
    @csrf
    <label for="name">Product Name:</label>
    <input type="text" name="name" required><br><br>

    <label for="price">Price:</label>
    <input type="number" name="price" step="0.01" required><br><br>

    <label for="stock">Stock:</label>
    <input type="number" name="stock" required><br><br>

    <button type="submit">Save</button>
    <a href="{{ route('products.index') }}">Cancel</a>
</form>
@endsection
