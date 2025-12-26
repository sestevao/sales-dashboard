<?php

namespace Database\Seeders;

use App\Models\Sale;
use Illuminate\Database\Seeder;

class SaleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $regions = [
            'London', 'South East', 'South West', 'West Midlands', 
            'North West', 'North East', 'Yorkshire and the Humber', 
            'East Midlands', 'East of England', 'Scotland', 'Wales', 'Northern Ireland'
        ];
        
        $categories = ['Electronics', 'Clothing', 'Home & Garden', 'Sports', 'Toys'];
        $statuses = ['Completed', 'Pending', 'Cancelled', 'Refunded'];

        $sales = [];
        for ($i = 0; $i < 500; $i++) {
            $sales[] = [
                'product_name' => 'Product ' . rand(1, 100),
                'amount' => rand(1000, 50000) / 100,
                'region' => $regions[array_rand($regions)],
                'category' => $categories[array_rand($categories)],
                'status' => $statuses[array_rand($statuses)],
                'sale_date' => now()->subDays(rand(0, 60))->toDateString(),
                'created_at' => now(),
                'updated_at' => now(),
            ];
        }

        foreach (array_chunk($sales, 50) as $chunk) {
            Sale::insert($chunk);
        }
    }
}
