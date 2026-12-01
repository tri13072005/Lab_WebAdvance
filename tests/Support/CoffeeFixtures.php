<?php

namespace Tests\Support;

use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Category;
use App\Models\Product;

trait CoffeeFixtures
{
    /** @param array<string, mixed> $attributes */
    protected function createCategory(array $attributes = []): Category
    {
        return Category::factory()->create(array_merge([
            'description' => 'Test category',
        ], $attributes));
    }

    /** @param array<string, mixed> $attributes */
    protected function createProduct(?Category $category = null, array $attributes = []): Product
    {
        $category ??= $this->createCategory();

        return Product::factory()->for($category)->create(array_merge([
            'description' => 'Test coffee product',
            'price' => 25000,
        ], $attributes));
    }

    /** @param array<string, mixed> $attributes */
    protected function createCartItem(Cart $cart, ?Product $product = null, array $attributes = []): CartItem
    {
        $product ??= $this->createProduct();

        return CartItem::factory()->for($cart)->for($product)->create(array_merge([
            'quantity' => 2,
            'notes' => 'Test note',
        ], $attributes));
    }

    /** @param array<string, mixed> $attributes */
    protected function createCartWithItems(int $count = 3, array $attributes = []): Cart
    {
        $cart = Cart::factory()->create($attributes);

        for ($index = 0; $index < $count; $index++) {
            $this->createCartItem($cart, attributes: ['quantity' => $index + 1]);
        }

        return $cart;
    }
}
