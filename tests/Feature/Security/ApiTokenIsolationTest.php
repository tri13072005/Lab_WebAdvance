<?php

namespace Tests\Feature\Security;

use App\Livewire\ApiTokenManager;
use App\Models\User;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\PersonalAccessToken;
use Livewire\Livewire;
use Tests\TestCase;

class ApiTokenIsolationTest extends TestCase
{
    use RefreshDatabase;

    public function test_a_user_can_create_a_token_with_only_allowed_abilities_and_view_it_once(): void
    {
        $user = User::factory()->create();
        $component = Livewire::actingAs($user)
            ->test(ApiTokenManager::class)
            ->set('createApiTokenForm.name', 'Catalog read access')
            ->set('createApiTokenForm.permissions', ['categories:read'])
            ->call('createApiToken')
            ->assertHasNoErrors();

        $plainTextToken = $component->get('plainTextToken');
        $storedToken = $user->tokens()->where('name', 'Catalog read access')->firstOrFail();
        $secret = substr($plainTextToken, strpos($plainTextToken, '|') + 1);

        $this->assertIsString($plainTextToken);
        $this->assertSame(['categories:read'], $storedToken->abilities);
        $this->assertSame(hash('sha256', $secret), $storedToken->token);

        $component->call('closeTokenModal')
            ->assertSet('plainTextToken', null);
    }

    public function test_it_rejects_an_ability_outside_the_allow_list(): void
    {
        $user = User::factory()->create();

        Livewire::actingAs($user)
            ->test(ApiTokenManager::class)
            ->set('createApiTokenForm.name', 'Invalid token')
            ->set('createApiTokenForm.permissions', ['users:delete'])
            ->call('createApiToken')
            ->assertHasErrors('createApiTokenForm.permissions.0');

        $this->assertDatabaseMissing('personal_access_tokens', [
            'tokenable_id' => $user->id,
            'name' => 'Invalid token',
        ]);
    }

    public function test_the_manager_lists_only_the_signed_in_users_tokens(): void
    {
        $alice = User::factory()->create();
        $bob = User::factory()->create();
        $alice->createToken('Alice private token');
        $bob->createToken('Bob private token');

        Livewire::actingAs($alice)
            ->test(ApiTokenManager::class)
            ->assertSee('Alice private token')
            ->assertDontSee('Bob private token');
    }

    public function test_a_user_cannot_manage_update_or_delete_another_users_token(): void
    {
        $alice = User::factory()->create();
        $bob = User::factory()->create();
        $foreignToken = $bob->createToken('Bob private token')->accessToken;
        $originalAbilities = $foreignToken->abilities;

        $this->assertForeignTokenActionFails(fn () => Livewire::actingAs($alice)
            ->test(ApiTokenManager::class)
            ->call('manageApiTokenPermissions', $foreignToken->id));

        $this->assertForeignTokenActionFails(fn () => Livewire::actingAs($alice)
            ->test(ApiTokenManager::class)
            ->set('managingTokenId', $foreignToken->id)
            ->set('updateApiTokenForm.permissions', ['products:delete'])
            ->call('updateApiToken'));

        $this->assertForeignTokenActionFails(fn () => Livewire::actingAs($alice)
            ->test(ApiTokenManager::class)
            ->set('apiTokenIdBeingDeleted', $foreignToken->id)
            ->call('deleteApiToken'));

        $this->assertDatabaseHas('personal_access_tokens', [
            'id' => $foreignToken->id,
            'tokenable_id' => $bob->id,
            'abilities' => json_encode($originalAbilities),
        ]);
    }

    public function test_a_sanctum_token_authenticates_as_its_owner(): void
    {
        $alice = User::factory()->create();
        $bob = User::factory()->create();
        $aliceToken = $alice->createToken('Alice API')->plainTextToken;

        $this->withToken($aliceToken)
            ->getJson('/api/user')
            ->assertOk()
            ->assertJsonPath('id', $alice->id)
            ->assertJsonMissing(['id' => $bob->id]);
    }

    public function test_a_second_users_token_authenticates_as_its_owner(): void
    {
        $user = User::factory()->create();
        $token = $user->createToken('Another user API')->plainTextToken;

        $this->withToken($token)
            ->getJson('/api/user')
            ->assertOk()
            ->assertJsonPath('id', $user->id);
    }

    private function assertForeignTokenActionFails(callable $action): void
    {
        try {
            $action();
            $this->fail('An action on another user’s token should fail.');
        } catch (ModelNotFoundException $exception) {
            $this->assertSame(PersonalAccessToken::class, $exception->getModel());
        }
    }
}
