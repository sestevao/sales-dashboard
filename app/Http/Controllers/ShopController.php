<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Redirect;

class ShopController extends Controller
{
    public function index(Request $request)
    {
        $query = Product::where('status', 'Active')
            ->where('stock', '>', 0);

        if ($request->has('search')) {
            $query->where('name', 'like', '%' . $request->input('search') . '%');
        }

        if ($request->has('category')) {
            $query->where('category', $request->input('category'));
        }

        $products = $query->orderBy('created_at', 'desc')->get();

        $categories = Product::where('status', 'Active')
            ->where('stock', '>', 0)
            ->distinct()
            ->pluck('category');

        return Inertia::render('Shop/Index', [
            'products' => $products,
            'categories' => $categories,
            'filters' => $request->only(['search', 'category']),
        ]);
    }

    public function checkout(Request $request)
    {
        $validated = $request->validate([
            'items' => 'required|array|min:1',
            'items.*.id' => 'required|exists:products,id',
            'items.*.quantity' => 'required|integer|min:1',
        ]);

        try {
            DB::transaction(function () use ($validated, $request) {
                $totalAmount = 0;
                $orderItemsData = [];

                foreach ($validated['items'] as $item) {
                    $product = Product::find($item['id']);
                    
                    // Check stock
                    if ($product->stock < $item['quantity']) {
                        throw new \Exception("Not enough stock for {$product->name}");
                    }

                    $subtotal = $product->price * $item['quantity'];
                    $totalAmount += $subtotal;

                    $orderItemsData[] = [
                        'product_id' => $product->id,
                        'quantity' => $item['quantity'],
                        'price' => $product->price,
                    ];
                    
                    // Decrement stock
                    $product->decrement('stock', $item['quantity']);
                }

                $order = Order::create([
                    'customer_name' => $request->user()->name,
                    'total_amount' => $totalAmount,
                    'status' => 'completed', // Or 'pending'
                ]);

                foreach ($orderItemsData as $data) {
                    $order->items()->create($data);
                }
            });

            return Redirect::route('shop.index')->with('success', 'Order placed successfully!');

        } catch (\Exception $e) {
            return Redirect::back()->withErrors(['error' => $e->getMessage()]);
        }
    }
}
