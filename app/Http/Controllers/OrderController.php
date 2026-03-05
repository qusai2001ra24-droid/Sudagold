<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreOrderRequest;
use App\Models\Customer;
use App\Models\Order;
use App\Models\Product;
use App\Services\OrderService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class OrderController extends Controller
{
    public function __construct(private readonly OrderService $orderService)
    {
    }

    public function index(): View
    {
        $this->authorize('viewAny', Order::class);
        $orders = Order::query()->with('customer')->latest()->paginate(20);
        return view('orders.index', compact('orders'));
    }

    public function create(): View
    {
        $this->authorize('create', Order::class);
        return view('orders.create', [
            'customers' => Customer::query()->orderBy('full_name')->get(),
            'products' => Product::query()->where('is_active', true)->orderBy('name')->get(),
        ]);
    }

    public function store(StoreOrderRequest $request): RedirectResponse
    {
        $order = $this->orderService->createOrder($request->validated(), $request->user());
        return redirect()->route('orders.show', $order)->with('success', 'Order created successfully.');
    }

    public function show(Order $order): View
    {
        $this->authorize('view', $order);
        $order->load(['customer', 'items.product', 'payments']);
        return view('orders.show', compact('order'));
    }
}
