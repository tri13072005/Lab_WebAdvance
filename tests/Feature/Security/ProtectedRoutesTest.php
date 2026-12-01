<?php

namespace Tests\Feature\Security;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProtectedRoutesTest extends TestCase
{
    use RefreshDatabase;

    public function test_guests_are_redirected_from_profile_and_token_management(): void
    {
        $this->get(route('profile.edit'))
            ->assertRedirect(route('login'));

        $this->get(route('apiTokens.index'))
            ->assertRedirect(route('login'));
    }

    public function test_an_authenticated_user_can_open_profile_and_token_management(): void
    {
        $this->actingAs(User::factory()->create());

        $this->get(route('profile.edit'))->assertOk();
        $this->get(route('apiTokens.index'))->assertOk();
    }
}
