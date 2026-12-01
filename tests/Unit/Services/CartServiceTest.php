<?php

namespace Tests\Unit\Services;

use App\Models\Cart;
use App\Models\Order;
use App\Services\CartService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Session;
use Tests\TestCase;

class CartServiceTest extends TestCase
{
    use RefreshDatabase;

    private CartService $cartService;

    protected function setUp(): void
    {
        parent::setUp();

        $this->cartService = new CartService;
    }

    public function test_it_returns_a_cart(): void
    {
        $this->assertInstanceOf(Cart::class, $this->cartService->getCart());
    }

    public function test_it_uses_the_user_id_from_the_session(): void
    {
        $userId = 'test-guest-42';
        Session::put('user_id', $userId);

        $this->assertSame($userId, $this->cartService->getCart()->user_id);
    }

    public function test_it_creates_a_new_cart_when_the_current_cart_has_an_order(): void
    {
        $currentCart = $this->cartService->getCart();
        $currentCart->order()->save(Order::factory()->make());

        $nextCart = $this->cartService->getCart();

        $this->assertNotSame($currentCart->id, $nextCart->id);
    }

    public function test_it_reuses_the_same_open_cart_on_repeated_calls(): void
    {
        $cart = $this->cartService->getCart();
        $cartAgain = $this->cartService->getCart();

        $this->assertSame($cart->id, $cartAgain->id);
        $this->assertSame($cart->user_id, $cartAgain->user_id);
    }

    public function test_it_finds_a_cart_item_by_product_id(): void
    {
        $cart = $this->cartService->getCart();
        $this->createCartItem($cart);
        $this->createCartItem($cart);
        $this->createCartItem($cart);
        $expectedItem = $cart->items()->first();

        $actualItem = $this->cartService->getCartItem($expectedItem->product_id);

        $this->assertSame($expectedItem->id, $actualItem->id);
        $this->assertSame($expectedItem->product_id, $actualItem->product_id);
    }

    public function test_it_removes_a_cart_item_and_reports_when_it_is_missing(): void
    {
        $cart = $this->cartService->getCart();
        $this->createCartItem($cart);
        $item = $cart->items()->first();

        $this->assertTrue($this->cartService->removeCartItem($item->product_id));
        $this->assertDatabaseMissing('cart_items', ['id' => $item->id]);
        $this->assertFalse($this->cartService->removeCartItem($item->product_id));
    }

    public function test_it_adds_a_cart_item_with_the_requested_values(): void
    {
        $product = $this->createProduct();
        $cart = $this->cartService->getCart();
        $attributes = [
            'product_id' => $product->id,
            'quantity' => 4,
            'notes' => 'Oat milk',
        ];

        $this->cartService->addCartItem($attributes);

        $this->assertDatabaseHas('cart_items', [
            'cart_id' => $cart->id,
            ...$attributes,
        ]);
    }
}
