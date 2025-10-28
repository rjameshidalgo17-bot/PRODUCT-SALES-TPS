@extends('layouts.app')

@section('content')
<h1>Product Details</h1>

<p><strong>Name:</strong> {{ $product->name }}</p>
<p><strong>Price:</strong> {{ $product->price }}</p>
<p><strong>Stock:</strong> {{ $product->stock }}</p>

<a href="{{ route('products.index') }}">Back to Products</a>
@endsection
