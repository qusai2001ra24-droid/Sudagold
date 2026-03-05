<?php

namespace App\Services;

use App\Models\InventoryLog;
use App\Models\Product;
use App\Models\User;
use DomainException;

class InventoryService
{
    public function deductStock(Product $product, int $quantity, float $weightGrams, User $user, string $reason = 'Sale order'): void
    {
        if ($product->stock_quantity < $quantity || $product->stock_weight_grams < $weightGrams) {
            throw new DomainException('Insufficient stock for product: ' . $product->name);
        }

        $previousWeight = $product->stock_weight_grams;

        $product->decrement('stock_quantity', $quantity);
        $product->decrement('stock_weight_grams', $weightGrams);

        InventoryLog::create([
            'product_id' => $product->id,
            'performed_by' => $user->id,
            'type' => 'sale',
            'weight_change_grams' => -$weightGrams,
            'quantity_change' => -$quantity,
            'previous_weight_grams' => $previousWeight,
            'current_weight_grams' => $product->fresh()->stock_weight_grams,
            'reason' => $reason,
        ]);
    }

    public function addStock(Product $product, int $quantity, float $weightGrams, User $user, string $reason = 'Stock addition'): void
    {
        $previousWeight = $product->stock_weight_grams;
        $product->increment('stock_quantity', $quantity);
        $product->increment('stock_weight_grams', $weightGrams);

        InventoryLog::create([
            'product_id' => $product->id,
            'performed_by' => $user->id,
            'type' => 'addition',
            'weight_change_grams' => $weightGrams,
            'quantity_change' => $quantity,
            'previous_weight_grams' => $previousWeight,
            'current_weight_grams' => $product->fresh()->stock_weight_grams,
            'reason' => $reason,
        ]);
    }
}
