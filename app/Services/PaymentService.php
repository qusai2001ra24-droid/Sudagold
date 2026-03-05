<?php

namespace App\Services;

use App\Models\Order;
use App\Models\Payment;
use DomainException;
use Illuminate\Support\Facades\DB;

class PaymentService
{
    public function recordPayment(array $validated): Payment
    {
        return DB::transaction(function () use ($validated): Payment {
            $order = Order::query()->lockForUpdate()->findOrFail($validated['order_id']);
            $balance = $order->balanceDue();

            if ($validated['amount'] > $balance) {
                throw new DomainException('Payment amount cannot exceed outstanding balance.');
            }

            $newBalance = $balance - $validated['amount'];
            $status = $newBalance <= 0 ? 'paid' : 'partial';

            return Payment::create([
                'order_id' => $order->id,
                'method' => $validated['method'],
                'amount' => $validated['amount'],
                'balance_after_payment' => $newBalance,
                'status' => $status,
                'paid_at' => $validated['paid_at'],
                'reference' => $validated['reference'] ?? null,
                'notes' => $validated['notes'] ?? null,
            ]);
        });
    }
}
