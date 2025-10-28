@extends('layouts.app')

@section('content')
<h1>Edit Sale</h1>

<form action="{{ route('sales.update', $sale) }}" method="POST">
    @csrf
    @method('PUT')

    <label for="customer_name">Customer Name:</label>
    <input type="text" name="customer_name" value="{{ $sale->customer_name }}" required><br><br>

    <label for="sale_date">Sale Date:</label>
    <input type="date" name="sale_date" value="{{ $sale->sale_date }}" required><br><br>

    <button type="submit">Update</button>
    <a href="{{ route('sales.index') }}">Cancel</a>
</form>
@endsection
