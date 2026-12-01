<?php

namespace Tests\Feature\Api;

use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class ProductApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_product_index_sorts_by_price_and_can_load_its_category(): void
    {
        $category = Category::factory()->create(['name' => 'Coffee']);
        $latte = Product::factory()->create([
            'name' => 'Latte',
            'price' => 39000,
            'category_id' => $category->id,
        ]);
        $cheaper = Product::factory()->create([
            'name' => 'Espresso',
            'price' => 29000,
            'category_id' => $category->id,
        ]);
        $costlier = Product::factory()->create([
            'name' => 'Mocha',
            'price' => 42000,
            'category_id' => $category->id,
        ]);

        Sanctum::actingAs(User::factory()->create(), ['products:read']);

        $this->getJson('/api/v1/products?sort=price&direction=desc&with=category&per_page=2')
            ->assertOk()
            ->assertJsonCount(2, 'data')
            ->assertJsonPath('data.0.id', $costlier->id)
            ->assertJsonPath('data.0.category.id', $category->id)
            ->assertJsonPath('data.1.id', $latte->id);

        $this->getJson('/api/v1/products?sort=price&direction=asc')
            ->assertOk()
            ->assertJsonPath('data.0.id', $cheaper->id);
    }

    public function test_product_can_be_created_with_database_defaults_and_without_a_category(): void
    {
        Sanctum::actingAs(User::factory()->create(), ['products:create']);

        $this->postJson('/api/v1/products', [
            'name' => 'Black coffee',
            'description' => 'Freshly brewed coffee.',
            'price' => 25000,
            'display_image_url' => 'https://example.test/black-coffee.jpg',
        ])
            ->assertCreated()
            ->assertJsonPath('data.currency', 'VNĐ')
            ->assertJsonPath('data.category_id', null);
    }

    public function test_product_show_can_include_its_category(): void
    {
        $category = Category::factory()->create(['name' => 'Tea']);
        $product = Product::factory()->create(['category_id' => $category->id]);
        Sanctum::actingAs(User::factory()->create(), ['products:read']);

        $this->getJson('/api/v1/products/'.$product->id.'?with=category')
            ->assertOk()
            ->assertJsonPath('data.id', $product->id)
            ->assertJsonPath('data.category.id', $category->id);
    }

    public function test_product_can_be_reassigned_to_no_category_and_deleted(): void
    {
        $category = Category::factory()->create();
        $product = Product::factory()->create(['category_id' => $category->id]);
        Sanctum::actingAs(User::factory()->create(), [
            'products:update',
            'products:delete',
        ]);

        $this->patchJson('/api/v1/products/'.$product->id, ['category_id' => null])
            ->assertOk()
            ->assertJsonPath('data.category_id', null);

        $this->deleteJson('/api/v1/products/'.$product->id)->assertNoContent();
        $this->assertDatabaseMissing('products', ['id' => $product->id]);
    }

    public function test_product_name_must_be_unique_and_create_ability_is_required(): void
    {
        Product::factory()->create(['name' => 'Cappuccino']);
        $payload = [
            'name' => 'Cappuccino',
            'description' => 'Espresso with steamed milk.',
            'price' => 35000,
            'display_image_url' => 'https://example.test/cappuccino.jpg',
        ];

        Sanctum::actingAs(User::factory()->create(), ['products:read']);

        $this->postJson('/api/v1/products', $payload)->assertForbidden();

        Sanctum::actingAs(User::factory()->create(), ['products:create']);

        $this->postJson('/api/v1/products', $payload)
            ->assertUnprocessable()
            ->assertJsonValidationErrors('name');
    }
}
