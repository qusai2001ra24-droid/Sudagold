<?php

namespace Tests\Feature;

use Tests\TestCase;

class PaymentProcessTest extends TestCase
{
    public function test_payment_index_requires_authentication(): void
    {
        $response = $this->get('/payments');
        $response->assertRedirect('/login');
    }
}
