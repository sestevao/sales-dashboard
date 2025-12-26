<?php

namespace App\Http\Controllers;

use App\Models\Sale;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Illuminate\Support\Facades\Redirect;

class OrderController extends Controller
{
    public function index(Request $request)
    {
        $query = Sale::query();

        if ($request->has('search')) {
            $search = $request->input('search');
            $query->where(function ($q) use ($search) {
                $q->where('product_name', 'like', "%{$search}%")
                  ->orWhere('region', 'like', "%{$search}%")
                  ->orWhere('category', 'like', "%{$search}%")
                  ->orWhere('status', 'like', "%{$search}%");
            });
        }

        $orders = $query->orderBy('sale_date', 'desc')
                        ->paginate(10)
                        ->withQueryString();

        return Inertia::render('Orders/Index', [
            'orders' => $orders,
            'filters' => $request->only(['search']),
        ]);
    }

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

        return Redirect::route('orders.index')->with('success', 'Order created successfully.');
    }

    public function update(Request $request, Sale $order)
    {
        $validated = $request->validate([
            'product_name' => 'required|string|max:255',
            'amount' => 'required|numeric|min:0',
            'region' => 'required|string|max:255',
            'category' => 'required|string|max:255',
            'status' => 'required|string|max:255',
            'sale_date' => 'required|date',
        ]);

        $order->update($validated);

        return Redirect::route('orders.index')->with('success', 'Order updated successfully.');
    }

    public function destroy(Sale $order)
    {
        $order->delete();

        return Redirect::route('orders.index')->with('success', 'Order deleted successfully.');
    }
}
