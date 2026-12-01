<?php

namespace Tests\Unit\Models;

use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Order;
use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CartModelTest extends TestCase
{
    use RefreshDatabase;

    public function test_it_returns_its_items(): void
    {
        $cart = $this->createCartWithItems();

        $this->assertCount(3, $cart->items);
        $this->assertInstanceOf(CartItem::class, $cart->items->first());
    }

    public function test_it_returns_its_order(): void
    {
        $cart = Cart::factory()->create();
        $cart->order()->save(Order::factory()->make());

        $this->assertInstanceOf(Order::class, $cart->order);
    }

    public function test_its_currency_uses_the_product_default(): void
    {
        $cart = Cart::factory()->create();

        $this->assertSame(Product::DEFAULT_CURRENCY, $cart->currency);
    }

    public function test_it_sums_item_price_times_quantity(): void
    {
        $cart = $this->createCartWithItems();

        $expected = $cart->items->sum(
            fn (CartItem $item): float => (float) $item->product->price * $item->quantity,
        );

        $this->assertEquals($expected, $cart->total_amount);
    }

    public function test_it_formats_its_total_amount_with_currency(): void
    {
        $cart = $this->createCartWithItems();

        $expected = number_format((float) $cart->total_amount).' '.$cart->currency;

        $this->assertSame($expected, $cart->formatted_total_amount);
    }
}
