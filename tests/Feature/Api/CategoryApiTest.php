<?php

namespace Tests\Feature\Api;

use App\Models\Category;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class CategoryApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_category_routes_require_authentication_and_the_matching_ability(): void
    {
        $this->getJson('/api/v1/categories')->assertUnauthorized();

        Sanctum::actingAs(User::factory()->create(), ['products:read']);

        $this->getJson('/api/v1/categories')->assertForbidden();
    }

    public function test_category_index_searches_and_paginates_results(): void
    {
        $first = Category::factory()->create(['name' => 'Coffee beans']);
        Category::factory()->create(['name' => 'Tea leaves']);
        $third = Category::factory()->create(['name' => 'Coffee tools']);

        Sanctum::actingAs(User::factory()->create(), ['categories:read']);

        $this->getJson('/api/v1/categories?search=Coffee&per_page=1&page=2')
            ->assertOk()
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.id', $third->id)
            ->assertJsonPath('links.prev', url('/api/v1/categories?search=Coffee&per_page=1&page=1'));

        $this->assertNotSame($first->id, $third->id);
    }

    public function test_category_can_be_created_with_a_null_description(): void
    {
        Sanctum::actingAs(User::factory()->create(), ['categories:create']);

        $this->postJson('/api/v1/categories', [
            'name' => 'Seasonal drinks',
            'description' => null,
        ])
            ->assertCreated()
            ->assertJsonPath('data.name', 'Seasonal drinks')
            ->assertJsonPath('data.description', null);

        $this->assertDatabaseHas('categories', [
            'name' => 'Seasonal drinks',
            'description' => null,
        ]);
    }

    public function test_category_can_be_updated_and_deleted(): void
    {
        $category = Category::factory()->create(['name' => 'Hot drinks']);
        Sanctum::actingAs(User::factory()->create(), [
            'categories:update',
            'categories:delete',
        ]);

        $this->patchJson('/api/v1/categories/'.$category->id, [
            'name' => 'Warm drinks',
            'description' => null,
        ])
            ->assertOk()
            ->assertJsonPath('data.name', 'Warm drinks')
            ->assertJsonPath('data.description', null);

        $this->deleteJson('/api/v1/categories/'.$category->id)->assertNoContent();
        $this->assertDatabaseMissing('categories', ['id' => $category->id]);
    }

    public function test_category_name_must_be_unique(): void
    {
        Category::factory()->create(['name' => 'Coffee']);
        Sanctum::actingAs(User::factory()->create(), ['categories:create']);

        $this->postJson('/api/v1/categories', ['name' => 'Coffee'])
            ->assertUnprocessable()
            ->assertJsonValidationErrors('name');
    }
}
