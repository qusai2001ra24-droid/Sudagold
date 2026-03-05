<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\Order;
use App\Models\Product;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\View\View;

class ReportController extends Controller
{
    public function index(): View
    {
        return view('reports.index', [
            'dailySales' => Order::query()->whereDate('ordered_at', now()->toDateString())->get(),
            'monthlySales' => Order::query()->whereMonth('ordered_at', now()->month)->get(),
            'products' => Product::query()->get(),
            'customers' => Customer::query()->with('orders')->get(),
        ]);
    }

    public function exportDailySalesPdf()
    {
        $orders = Order::query()->whereDate('ordered_at', now()->toDateString())->with('customer')->get();
        return Pdf::loadView('reports.pdf.daily-sales', compact('orders'))->download('daily-sales.pdf');
    }
}
