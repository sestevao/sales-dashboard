<?php

namespace Database\Seeders;

use App\Models\Order;
use App\Models\Product;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class OrderSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $products = Product::all();
        
        if ($products->isEmpty()) {
            return;
        }

        // Create 200 orders distributed over last 30 days
        for ($i = 0; $i < 200; $i++) {
            $date = now()->subDays(rand(0, 30));
            
            $order = Order::create([
                'customer_name' => 'Customer ' . ($i + 1),
                'total_amount' => 0,
                'status' => 'completed',
                'created_at' => $date,
                'updated_at' => $date,
            ]);

            $totalAmount = 0;
            $itemsCount = rand(1, 5);
            
            for ($j = 0; $j < $itemsCount; $j++) {
                $product = $products->random();
                $quantity = rand(1, 3);
                $price = $product->price;
                
                DB::table('order_items')->insert([
                    'order_id' => $order->id,
                    'product_id' => $product->id,
                    'quantity' => $quantity,
                    'price' => $price,
                    'created_at' => $date,
                    'updated_at' => $date,
                ]);

                $totalAmount += $quantity * $price;
            }

            $order->update(['total_amount' => $totalAmount]);
        }
    }
}
