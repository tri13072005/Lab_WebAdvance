<?php

namespace Tests\Feature\Controllers;

use App\Models\Order;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CheckoutControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_it_renders_the_checkout_page(): void
    {
        $this->get(route('checkout.index'))
            ->assertOk();
    }

    public function test_it_displays_the_current_cart_items_and_totals(): void
    {
        $userId = 'checkout-guest-42';
        $cart = $this->createCartWithItems(3, ['user_id' => $userId]);

        $response = $this->withSession(['user_id' => $userId])
            ->get(route('checkout.index'));

        foreach ($cart->items as $item) {
            $response
                ->assertSee($item->product->name)
                ->assertSee($item->product->getFormattedTotalAmount($item->quantity));
        }
    }

    public function test_it_validates_required_checkout_fields(): void
    {
        $this->post(route('checkout.store'))
            ->assertInvalid([
                'full_name',
                'phone_number',
                'email',
                'shipping_address',
            ]);
    }

    public function test_it_creates_an_order_and_redirects_to_its_signed_completion_page(): void
    {
        $userId = 'checkout-guest-42';
        $cart = $this->createCartWithItems(3, ['user_id' => $userId]);
        $payload = [
            'full_name' => 'John Doe',
            'phone_number' => '+84111122222',
            'email' => 'john@example.com',
            'shipping_address' => '1 Coffee Street, Hanoi',
        ];

        $response = $this->withSession(['user_id' => $userId])
            ->post(route('checkout.store'), $payload);

        $order = Order::query()->where('cart_id', $cart->id)->firstOrFail();

        $this->assertDatabaseHas('orders', [
            'id' => $order->id,
            'cart_id' => $cart->id,
            ...$payload,
        ]);

        $response->assertRedirectToSignedRoute('orders.complete', ['order' => $order->id]);
    }

    public function test_it_rejects_checkout_when_the_cart_is_empty(): void
    {
        $userId = 'empty-checkout-guest-42';
        $this->createCartWithItems(0, ['user_id' => $userId]);
        $payload = [
            'full_name' => 'John Doe',
            'phone_number' => '+84111122222',
            'email' => 'john@example.com',
            'shipping_address' => '1 Coffee Street, Hanoi',
        ];

        $this->withSession(['user_id' => $userId])
            ->post(route('checkout.store'), $payload)
            ->assertSessionHasErrors('cart');

        $this->assertDatabaseCount('orders', 0);
    }
}
