<?php

namespace Tests\Unit\Models;

use App\Models\Cart;
use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CartItemModelTest extends TestCase
{
    use RefreshDatabase;

    public function test_it_returns_its_cart(): void
    {
        $cartItem = $this->createCartItem(Cart::factory()->create());

        $this->assertInstanceOf(Cart::class, $cartItem->cart);
    }

    public function test_it_returns_its_product(): void
    {
        $cartItem = $this->createCartItem(Cart::factory()->create());

        $this->assertInstanceOf(Product::class, $cartItem->product);
    }
}
