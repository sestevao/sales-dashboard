<?php

namespace App\Http\Controllers;

use App\Models\Sale;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        // Key Metrics
        $totalSales = Sale::sum('amount');
        $totalOrders = Sale::count();
        $averageOrderValue = $totalOrders > 0 ? $totalSales / $totalOrders : 0;
        
        // Sales by Region
        $salesByRegion = Sale::select('region', DB::raw('sum(amount) as total'))
            ->groupBy('region')
            ->orderByDesc('total')
            ->get();

        // Recent Sales
        $recentSales = Sale::latest()->take(5)->get();
        
        // Sales Trend (Last 30 days)
        $salesTrend = Sale::select(DB::raw('date(sale_date) as date'), DB::raw('sum(amount) as total'))
            ->where('sale_date', '>=', now()->subDays(30))
            ->groupBy('date')
            ->orderBy('date')
            ->get();

        // 1. Today's Sales Summary
        $todaySales = Sale::whereDate('sale_date', now())->sum('amount');
        $yesterdaySales = Sale::whereDate('sale_date', now()->subDay())->sum('amount');
        $salesGrowth = $yesterdaySales > 0 ? (($todaySales - $yesterdaySales) / $yesterdaySales) * 100 : 0;

        $todayOrders = Sale::whereDate('sale_date', now())->count();
        $yesterdayOrders = Sale::whereDate('sale_date', now()->subDay())->count();
        $ordersGrowth = $yesterdayOrders > 0 ? (($todayOrders - $yesterdayOrders) / $yesterdayOrders) * 100 : 0;

        $todayProductsSold = $todayOrders; // Assuming 1 product per order for now
        $yesterdayProductsSold = $yesterdayOrders;
        $productsGrowth = $yesterdayProductsSold > 0 ? (($todayProductsSold - $yesterdayProductsSold) / $yesterdayProductsSold) * 100 : 0;

        $todayNewCustomers = rand(5, 15); // Mock
        $yesterdayNewCustomers = rand(5, 15); // Mock
        $customersGrowth = $yesterdayNewCustomers > 0 ? (($todayNewCustomers - $yesterdayNewCustomers) / $yesterdayNewCustomers) * 100 : 0;

        // 2. Visitor Insights (Mock Data)
        $visitorInsights = [
            'loyal_customers' => [120, 132, 101, 134, 90, 230, 210, 120, 132, 101, 134, 90],
            'new_customers' => [220, 182, 191, 234, 290, 330, 310, 220, 182, 191, 234, 290],
            'unique_customers' => [150, 232, 201, 154, 190, 330, 410, 150, 232, 201, 154, 190],
        ];

        // 3. Total Revenue (Mock Data - Online vs Offline)
        $revenueData = [
            'online' => [15, 20, 18, 25, 22, 30, 28], // Last 7 days
            'offline' => [10, 12, 15, 11, 14, 18, 16],
            'days' => ['Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat', 'Sun'],
        ];

        // 4. Customer Satisfaction (Mock Data)
        $customerSatisfaction = [
            'last_month' => [3000, 4000], // [Negative, Positive] or similar logic
            'current_month' => [2500, 4500],
        ];

        // 5. Target vs Reality (Mock Data)
        $targetVsReality = [
            'target' => [80, 90, 70, 85, 95, 88, 75],
            'reality' => [60, 75, 65, 80, 85, 70, 72],
            'months' => ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul'],
        ];

        // 6. Top Products
        $topProducts = Sale::select('product_name', DB::raw('count(*) as count'), DB::raw('sum(amount) as total_amount'))
            ->groupBy('product_name')
            ->orderByDesc('total_amount')
            ->take(5)
            ->get()
            ->map(function ($product, $index) use ($totalSales) {
                return [
                    'id' => $index + 1,
                    'name' => $product->product_name,
                    'popularity' => rand(50, 100), // Mock popularity
                    'sales_percentage' => $totalSales > 0 ? round(($product->total_amount / $totalSales) * 100, 1) : 0,
                    'amount' => $product->total_amount,
                ];
            });

        // 7. Sales Mapping by Region (using UK regions as "Country" equivalent for now)
        // Already fetched as $salesByRegion

        // 8. Volume vs Service Level (Mock Data)
        $volumeVsService = [
            'volume' => [1100, 1200, 1300, 900, 1400, 1500],
            'services' => [800, 900, 850, 700, 1100, 1200],
        ];

        return Inertia::render('Dashboard', [
            'stats' => [
                'totalSales' => $totalSales,
                'totalOrders' => $totalOrders,
                'averageOrderValue' => $averageOrderValue,
                'todaySales' => $todaySales,
                'todayOrders' => $todayOrders,
                'salesGrowth' => $salesGrowth,
                'ordersGrowth' => $ordersGrowth,
                'todayProductsSold' => $todayProductsSold,
                'productsGrowth' => $productsGrowth,
                'todayNewCustomers' => $todayNewCustomers,
                'customersGrowth' => $customersGrowth,
            ],
            'salesByRegion' => $salesByRegion,
            'recentSales' => $recentSales,
            'salesTrend' => $salesTrend,
            'visitorInsights' => $visitorInsights,
            'revenueData' => $revenueData,
            'customerSatisfaction' => $customerSatisfaction,
            'targetVsReality' => $targetVsReality,
            'topProducts' => $topProducts,
            'volumeVsService' => $volumeVsService,
        ]);
    }
}
