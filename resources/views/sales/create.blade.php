@extends('layouts.app')

@section('content')
<h1>Add New Sale</h1>

<form action="{{ route('sales.store') }}" method="POST">
    @csrf
    <label for="customer_name">Customer Name:</label>
    <input type="text" name="customer_name" required><br><br>

    <label for="sale_date">Sale Date:</label>
    <input type="date" name="sale_date" required><br><br>

    <button type="submit">Save</button>
    <a href="{{ route('sales.index') }}">Cancel</a>
</form>
@endsection
