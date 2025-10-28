@extends('layouts.app')

@section('content')
<h1>Sales</h1>
<a href="{{ route('sales.create') }}">Add Sale</a>
<table border="1">
    <tr>
        <th>Customer Name</th>
        <th>Sale Date</th>
        <th>Actions</th>
    </tr>
    @foreach($sales as $sale)
    <tr>
        <td>{{ $sale->customer_name }}</td>
        <td>{{ $sale->sale_date }}</td>
        <td>
            <a href="{{ route('sales.show', $sale) }}">View</a> |
            <a href="{{ route('sales.edit', $sale) }}">Edit</a>
            <form action="{{ route('sales.destroy', $sale) }}" method="POST" style="display:inline">
                @csrf @method('DELETE')
                <button type="submit">Delete</button>
            </form>
        </td>
    </tr>
    @endforeach
</table>
@endsection
