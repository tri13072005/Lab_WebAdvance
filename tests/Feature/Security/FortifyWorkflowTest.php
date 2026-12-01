<?php

namespace Tests\Feature\Security;

use App\Models\User;
use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Auth\Notifications\VerifyEmail;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Facades\URL;
use Laravel\Fortify\Fortify;
use PragmaRX\Google2FA\Google2FA;
use Tests\TestCase;

class FortifyWorkflowTest extends TestCase
{
    use RefreshDatabase;

    public function test_registration_creates_an_unverified_user_and_sends_a_verification_notification(): void
    {
        Notification::fake();

        $this->post(route('register'), [
            'name' => 'Coffee Customer',
            'email' => '  NEW.CUSTOMER@example.test  ',
            'password' => 'StrongPassword123!',
            'password_confirmation' => 'StrongPassword123!',
        ])->assertStatus(302);

        $user = User::query()->where('email', 'new.customer@example.test')->firstOrFail();

        $this->assertAuthenticatedAs($user);
        $this->assertNull($user->email_verified_at);
        $this->assertTrue(Hash::check('StrongPassword123!', $user->password));
        Notification::assertSentTo($user, VerifyEmail::class);
    }

    public function test_a_registered_user_can_sign_in_with_valid_credentials(): void
    {
        $user = User::factory()->create(['password' => Hash::make('CorrectPassword123!')]);

        $this->post(route('login'), [
            'email' => $user->email,
            'password' => 'CorrectPassword123!',
        ])->assertStatus(302);

        $this->assertAuthenticatedAs($user);
    }

    public function test_login_throttles_after_five_failed_attempts_for_the_same_email_and_ip(): void
    {
        $credentials = [
            'email' => 'not-registered@example.test',
            'password' => 'WrongPassword123!',
        ];

        for ($attempt = 0; $attempt < 5; $attempt++) {
            $this->from(route('login'))
                ->post(route('login'), $credentials)
                ->assertRedirect(route('login'));
        }

        $this->post(route('login'), $credentials)->assertTooManyRequests();
        $this->assertGuest();
    }

    public function test_password_reset_link_updates_the_password_and_authenticates_the_user(): void
    {
        Notification::fake();
        $user = User::factory()->create(['password' => Hash::make('OldPassword123!')]);

        $this->from(route('password.request'))
            ->post(route('password.email'), ['email' => $user->email])
            ->assertRedirect(route('password.request'))
            ->assertSessionHas('status', trans(Password::RESET_LINK_SENT));

        $resetToken = null;
        Notification::assertSentTo($user, ResetPassword::class, function (ResetPassword $notification) use (&$resetToken): bool {
            $resetToken = $notification->token;

            return true;
        });
        $this->assertNotEmpty($resetToken);

        $this->post(route('password.update'), [
            'token' => $resetToken,
            'email' => $user->email,
            'password' => 'NewStrongPassword123!',
            'password_confirmation' => 'NewStrongPassword123!',
        ])->assertRedirect(route('login'));

        $this->assertTrue(Hash::check('NewStrongPassword123!', $user->fresh()->password));

        $this->post(route('login'), [
            'email' => $user->email,
            'password' => 'NewStrongPassword123!',
        ])->assertStatus(302);

        $this->assertAuthenticatedAs($user);
    }

    public function test_an_unverified_user_can_request_and_complete_signed_email_verification(): void
    {
        Notification::fake();
        $user = User::factory()->unverified()->create();

        $this->actingAs($user)
            ->post(route('verification.send'))
            ->assertStatus(302);

        Notification::assertSentTo($user, VerifyEmail::class);

        $verificationUrl = URL::temporarySignedRoute(
            'verification.verify',
            now()->addMinutes(60),
            ['id' => $user->getKey(), 'hash' => sha1($user->getEmailForVerification())],
        );

        $this->actingAs($user)
            ->get($verificationUrl)
            ->assertStatus(302);

        $this->assertNotNull($user->fresh()->email_verified_at);
    }

    public function test_two_factor_authentication_is_not_enabled_until_a_valid_code_confirms_enrollment(): void
    {
        $user = User::factory()->create();
        $confirmedPasswordSession = ['auth.password_confirmed_at' => now()->timestamp];

        $this->actingAs($user)
            ->withSession($confirmedPasswordSession)
            ->post(route('two-factor.enable'))
            ->assertStatus(302);

        $pendingUser = $user->fresh();
        $this->assertNotNull($pendingUser->two_factor_secret);
        $this->assertNull($pendingUser->two_factor_confirmed_at);

        $secret = Fortify::currentEncrypter()->decrypt($pendingUser->two_factor_secret);
        $code = app(Google2FA::class)->getCurrentOtp($secret);

        $this->actingAs($pendingUser)
            ->withSession($confirmedPasswordSession)
            ->post(route('two-factor.confirm'), ['code' => $code])
            ->assertStatus(302);

        $this->assertNotNull($pendingUser->fresh()->two_factor_confirmed_at);
        $this->assertTrue($pendingUser->fresh()->hasEnabledTwoFactorAuthentication());
    }
}
