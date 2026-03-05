<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Product;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        $todaySales = Order::query()->whereDate('ordered_at', now()->toDateString())->sum('total_amount');

        return view('dashboard.index', [
            'totalStock' => Product::query()->sum('stock_weight_grams'),
            'dailySales' => $todaySales,
            'monthlyRevenue' => Order::query()->whereMonth('ordered_at', now()->month)->sum('total_amount'),
            'recentOrders' => Order::query()->latest()->with('customer')->limit(5)->get(),
            'lowStockProducts' => Product::query()->whereColumn('stock_weight_grams', '<=', 'low_stock_threshold_grams')->get(),
        ]);
    }
}
