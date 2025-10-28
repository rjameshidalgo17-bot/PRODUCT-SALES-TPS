<?php

namespace App\Http\Controllers;

use App\Models\Sales;
use App\Models\Product;
use Illuminate\Http\Request;

class SalesController extends Controller
{
    // Display all sales
    public function index()
    {
        $sales = Sales::all();
        return view('sales.index', compact('sales'));
    }

    // Show form to create a new sale
    public function create()
    {
        return view('sales.create');
    }

    // Store a new sale in the database
    public function store(Request $request)
    {
        Sales::create($request->all());
        return redirect()->route('sales.index');
    }

    public function show(Sales $sale)
    {
        return show('sales.view', compact('sale'));
    }

    // Show form to edit a sale
    public function edit(Sales $sale)
    {
        return view('sales.edit', compact('sale'));
    }

    // Update an existing sale
    public function update(Request $request, Sales $sale)
    {
        $sale->update($request->all());
        return redirect()->route('sales.index');
    }

    // Delete a sale
    public function destroy(Sales $sale)
    {
        $sale->delete();
        return redirect()->route('sales.index');
    }
}
