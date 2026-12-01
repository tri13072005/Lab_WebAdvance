<?php

namespace Tests\Feature\Orders;

use App\Models\Order;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class OrderConfirmationTest extends TestCase
{
    use RefreshDatabase;

    public function test_a_signed_confirmation_path_renders_the_order_page(): void
    {
        $order = Order::factory()->create();

        $this->get($order->getCheckoutConfirmtionPath())
            ->assertOk();
    }

    public function test_an_unsigned_confirmation_path_is_rejected(): void
    {
        $order = Order::factory()->create();

        $this->get(route('checkout.show', ['order' => $order->id]))
            ->assertForbidden();
    }
}
