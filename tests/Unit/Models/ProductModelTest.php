<?php

namespace Tests\Unit\Models;

use App\Models\Category;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProductModelTest extends TestCase
{
    use RefreshDatabase;

    public function test_it_returns_its_category(): void
    {
        $product = $this->createProduct();

        $this->assertInstanceOf(Category::class, $product->category);
    }

    public function test_it_formats_its_price_with_currency(): void
    {
        $product = $this->createProduct();

        $this->assertSame(
            number_format((float) $product->price).' '.$product->currency,
            $product->formatted_price,
        );
    }

    public function test_it_formats_total_amount_for_a_quantity(): void
    {
        $quantity = 5;
        $product = $this->createProduct();

        $expected = number_format((float) $product->price * $quantity).' '.$product->currency;

        $this->assertSame($expected, $product->getFormattedTotalAmount($quantity));
    }
}
