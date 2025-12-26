<?php

namespace App\Http\Controllers;

use App\Models\Sale;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Illuminate\Support\Facades\DB;

class LeaderboardController extends Controller
{
    public function index()
    {
        // Top Products by Revenue
        $topProductsByRevenue = Sale::select('product_name', DB::raw('sum(amount) as total_revenue'), DB::raw('count(*) as total_sales'))
            ->groupBy('product_name')
            ->orderByDesc('total_revenue')
            ->take(10)
            ->get();

        // Top Products by Volume
        $topProductsByVolume = Sale::select('product_name', DB::raw('count(*) as total_sales'), DB::raw('sum(amount) as total_revenue'))
            ->groupBy('product_name')
            ->orderByDesc('total_sales')
            ->take(10)
            ->get();

        // Top Regions
        $topRegions = Sale::select('region', DB::raw('sum(amount) as total_revenue'), DB::raw('count(*) as total_sales'))
            ->groupBy('region')
            ->orderByDesc('total_revenue')
            ->get();

        // Top Categories
        $topCategories = Sale::select('category', DB::raw('sum(amount) as total_revenue'), DB::raw('count(*) as total_sales'))
            ->groupBy('category')
            ->orderByDesc('total_revenue')
            ->get();

        return Inertia::render('Leaderboard', [
            'topProductsByRevenue' => $topProductsByRevenue,
            'topProductsByVolume' => $topProductsByVolume,
            'topRegions' => $topRegions,
            'topCategories' => $topCategories,
        ]);
    }
}
