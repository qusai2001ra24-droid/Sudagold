<?php

namespace Tests\Unit;

use App\Models\Product;
use App\Models\User;
use App\Services\InventoryService;
use DomainException;
use Tests\TestCase;

class InventoryServiceTest extends TestCase
{
    public function test_it_throws_when_stock_is_insufficient(): void
    {
        $this->expectException(DomainException::class);

        $product = new Product(['name' => 'Bar', 'stock_quantity' => 1, 'stock_weight_grams' => 10]);
        $user = new User(['id' => 1]);

        (new InventoryService())->deductStock($product, 2, 12, $user);
    }
}
