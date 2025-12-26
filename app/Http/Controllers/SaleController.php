<?php

namespace App\Http\Controllers;

use App\Models\Sale;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Redirect;

class SaleController extends Controller
{
    public function store(Request $request)
    {
        $validated = $request->validate([
            'product_name' => 'required|string|max:255',
            'amount' => 'required|numeric|min:0',
            'region' => 'required|string|max:255',
            'category' => 'required|string|max:255',
            'status' => 'required|string|max:255',
            'sale_date' => 'required|date',
        ]);

        Sale::create($validated);

        return Redirect::back()->with('success', 'Sale created successfully.');
    }

    public function update(Request $request, Sale $sale)
    {
        $validated = $request->validate([
            'product_name' => 'required|string|max:255',
            'amount' => 'required|numeric|min:0',
            'region' => 'required|string|max:255',
            'category' => 'required|string|max:255',
            'status' => 'required|string|max:255',
            'sale_date' => 'required|date',
        ]);

        $sale->update($validated);

        return Redirect::back()->with('success', 'Sale updated successfully.');
    }

    public function destroy(Sale $sale)
    {
        $sale->delete();

        return Redirect::back()->with('success', 'Sale deleted successfully.');
    }
}
