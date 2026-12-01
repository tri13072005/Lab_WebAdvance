<?php

namespace Tests\Unit\Models;

use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CategoryModelTest extends TestCase
{
    use RefreshDatabase;

    public function test_it_returns_its_products(): void
    {
        $category = $this->createCategory();
        $this->createProduct($category);
        $this->createProduct($category);
        $this->createProduct($category);
        $category->load('products');

        $this->assertCount(3, $category->products);
        $this->assertInstanceOf(Product::class, $category->products->first());
    }
}
