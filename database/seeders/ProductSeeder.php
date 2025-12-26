<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = ['Electronics', 'Clothing', 'Home & Garden', 'Sports', 'Toys'];
        $statuses = ['Active', 'Out of Stock', 'Archived'];

        $products = [];
        for ($i = 0; $i < 50; $i++) {
            $products[] = [
                'name' => 'Product ' . ($i + 1),
                'category' => $categories[array_rand($categories)],
                'price' => rand(1000, 50000) / 100,
                'stock' => rand(0, 100),
                'status' => $statuses[array_rand($statuses)],
                'created_at' => now(),
                'updated_at' => now(),
            ];
        }

        Product::insert($products);
    }
}
