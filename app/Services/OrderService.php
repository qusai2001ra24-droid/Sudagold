<?php

namespace App\Services;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class OrderService
{
    public function __construct(private readonly InventoryService $inventoryService)
    {
    }

    public function createOrder(array $validated, User $user): Order
    {
        return DB::transaction(function () use ($validated, $user): Order {
            $subtotal = 0;
            $totalWeight = 0;

            $order = Order::create([
                'order_number' => $this->generateOrderNumber(),
                'customer_id' => $validated['customer_id'],
                'created_by' => $user->id,
                'status' => 'confirmed',
                'discount' => $validated['discount'] ?? 0,
                'tax' => $validated['tax'] ?? 0,
                'ordered_at' => $validated['ordered_at'],
                'notes' => $validated['notes'] ?? null,
            ]);

            foreach ($validated['items'] as $itemData) {
                $product = Product::query()->lockForUpdate()->findOrFail($itemData['product_id']);
                $itemSubtotal = $itemData['weight_grams'] * $product->price_per_gram;

                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $product->id,
                    'quantity' => $itemData['quantity'],
                    'weight_grams' => $itemData['weight_grams'],
                    'price_per_gram' => $product->price_per_gram,
                    'subtotal' => $itemSubtotal,
                ]);

                $this->inventoryService->deductStock($product, $itemData['quantity'], (float) $itemData['weight_grams'], $user);

                $subtotal += $itemSubtotal;
                $totalWeight += $itemData['weight_grams'];
            }

            $order->update([
                'subtotal' => $subtotal,
                'total_weight_grams' => $totalWeight,
                'total_amount' => $subtotal - ($validated['discount'] ?? 0) + ($validated['tax'] ?? 0),
            ]);

            return $order->fresh(['items.product', 'customer']);
        });
    }

    private function generateOrderNumber(): string
    {
        return 'SG-' . now()->format('Ymd') . '-' . str_pad((string) random_int(1, 99999), 5, '0', STR_PAD_LEFT);
    }
}
