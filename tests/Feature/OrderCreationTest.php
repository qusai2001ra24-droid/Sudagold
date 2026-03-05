<?php

namespace Tests\Feature;

use Tests\TestCase;

class OrderCreationTest extends TestCase
{
    public function test_order_creation_route_requires_authentication(): void
    {
        $response = $this->get('/orders/create');
        $response->assertRedirect('/login');
    }
}
