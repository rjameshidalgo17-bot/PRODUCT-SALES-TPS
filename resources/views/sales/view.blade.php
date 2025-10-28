@extends('layouts.app')

@section('content')
<h1>Sale Details</h1>

<p><strong>Customer Name:</strong> {{ $sale->customer_name }}</p>
<p><strong>Sale Date:</strong> {{ $sale->sale_date }}</p>

<a href="{{ route('sales.index') }}">Back to Sales</a>
@endsection
