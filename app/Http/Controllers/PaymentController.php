<?php

namespace App\Http\Controllers;

use App\Http\Requests\StorePaymentRequest;
use App\Models\Order;
use App\Models\Payment;
use App\Services\PaymentService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class PaymentController extends Controller
{
    public function __construct(private readonly PaymentService $paymentService)
    {
    }

    public function index(): View
    {
        $this->authorize('viewAny', Payment::class);
        $payments = Payment::query()->with('order.customer')->latest()->paginate(20);
        return view('payments.index', compact('payments'));
    }

    public function create(Order $order): View
    {
        $this->authorize('create', Payment::class);
        return view('payments.create', compact('order'));
    }

    public function store(StorePaymentRequest $request): RedirectResponse
    {
        $this->paymentService->recordPayment($request->validated());
        return redirect()->route('payments.index')->with('success', 'Payment recorded successfully.');
    }
}
