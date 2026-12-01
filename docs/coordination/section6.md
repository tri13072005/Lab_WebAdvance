# Section 6 — Security (Fortify + Sanctum)

## Status

Section 6 is implemented and integrated into the Laravel 12 application. The shared foundation now provides Fortify, Sanctum, and Livewire; the provider and route fragments are registered; the `User` model has the required verification, token, and 2FA capabilities; and the database migrations are applied. The Docker runtime is available for PHP/Composer and the application responds to HTTP requests.

The installed versions are Laravel Framework 12.69.3, Fortify 1.41.0, Sanctum 4.3.3, and Livewire 3.8.10. Section 6 PHP/Blade Pint checks pass. `php artisan view:cache` succeeds. Guest HTTP checks return 200 for login, registration, and password-reset request pages; `/profile` and `/api-tokens` redirect guests to login. `/two-factor-challenge` redirects without a challenge session, as expected.

Section 5 added forced PHPUnit environment values and a test bootstrap guard that refuses persistent databases. Section 6's Fortify workflow test and the full `Feature/Security` directory pass under explicit SQLite `:memory:` settings. The coordinator's final checkpoint reports the complete suite passing with 60 tests and 200 assertions. An earlier full-suite invocation against Docker MySQL was invalid and is superseded by that isolated final run.

## Ownership and boundaries

Section 6 implementation files:

- `app/Actions/Fortify/**`
- Fortify auth views under `resources/views/auth/**`
- `app/Providers/FortifyServiceProvider.php` and `config/fortify.php`
- `app/Http/Controllers/ProfileController.php` and `ApiTokenManagerController.php`
- Profile views and form partials
- API-token Livewire component and its view
- `routes/sections/security.php`
- `tests/Feature/Security/FortifyWorkflowTest.php` — Section 6 owns Fortify registration, login/throttling, password-reset, email-verification, and 2FA enrollment workflow tests. Section 5 owns the shared PHPUnit/database isolation bootstrap and its existing security test files; coordinate additions to avoid overlapping coverage.
- Section 6-only Blade components: `action-message`, `confirmation-modal`, and `dialog-modal`

Do not edit shared `composer.json`, `bootstrap/**`, `app/Models/User.php`, database migrations, `routes/web.php`, or Section 4 shared UI components. Their owners completed the integration work; changes to those files still belong to the respective owners.

## Feature checklist

- [x] Fortify registration, login, logout, password reset request, reset form, and login throttling.
- [x] Email verification prompt/resend flow and resetting verification when a user changes their email address.
- [x] Profile information and password updates; account deletion with current-password confirmation and session invalidation.
- [x] Fortify two-factor authentication with password confirmation, QR/setup key, OTP challenge, recovery-code challenge, regeneration, and disable flow.
- [x] Sanctum API-token manager: create tokens with allow-listed abilities, show plaintext once, edit abilities, list last-used time, and revoke only the signed-in user's tokens.
- [x] Authenticated API routes use `auth:sanctum`; resource routes require the documented per-resource abilities.
- [x] Security navigation targets `/profile` and `/api-tokens`.

## Integration contract completed

- `App\Providers\FortifyServiceProvider` is registered once in `bootstrap/providers.php`.
- `routes/sections/security.php` is included inside the web middleware group. It supplies authenticated profile and `/api-tokens` routes; Fortify package routes remain package-managed.
- Section 2's API fragment is integrated into `routes/api.php` and protected by Sanctum with the required abilities.
- `App\Models\User` implements `MustVerifyEmail` and uses Sanctum `HasApiTokens` and Fortify `TwoFactorAuthenticatable` traits.
- The users table has nullable Fortify 2FA fields; the Sanctum personal access token table is present. `php artisan migrate:status` showed all nine migrations as applied.
- Section 4's shared UI components and navigation are in place. Section 6 owns its modal wrappers and the Livewire 3 event bridge to the shared modal contract.

## Security and UI details

The login limiter allows five attempts per minute per normalized username and IP; the key is hashed. The 2FA challenge has its own limiter. Profile email changes clear email verification, and deleting an account revokes that account's tokens. Token edit and revoke operations query through the authenticated user's token relationship. The manager validates token abilities against Section 2's exact eight names (`categories:{read,create,update,delete}` and `products:{read,create,update,delete}`), with read access selected by default.

Sanctum's `plainTextToken` is shown only once and includes the `id|secret` value needed as a bearer credential. Closing the token dialog clears its component state. Do not trim the token to just its secret.

Section 6 consumes Section 4's `x-user-layout`, buttons, panel, text input, checkbox, icon, and `x-modal` components without changing them. The `x-dialog-modal` wrapper bridges Livewire 3's named event detail to `x-modal`'s string-ID event contract. Token ability checkboxes pass explicit checked state because the shared checkbox does not derive initial checked state from `wire:model` alone.

## Verification handoff

Completed checks:

- Pint passed for Section 6 PHP and Blade files.
- Fortify login, two-factor, and email-verification routes appeared in route listings.
- The application route listing included `/`, `/profile`, `/api-tokens`, and the API v1 routes.
- All nine migrations were applied.
- Blade view cache compiled successfully.
- Read-only guest requests returned 200 for `/login`, `/register`, and `/forgot-password`; `/profile` and `/api-tokens` returned 302 to authentication. The 2FA challenge returned 302 without its required session.
- `tests/Feature/Security` passed with 15 tests and 81 assertions using explicit SQLite `:memory:` environment variables. This includes six Fortify workflow tests covering registration and verification notification, successful login, the five-attempt login throttle, password reset and subsequent login, signed email verification, and 2FA enrollment plus OTP confirmation.
- The coordinator's final application checkpoint passed 60 tests and 200 assertions. Browser checks covered cart, checkout, signed order confirmation, locale/theme behavior, and receipt of local email in Mailpit.

`FortifyWorkflowTest` fakes Laravel notifications while exercising reset and verification endpoints; it does not assert inbox contents. The coordinator independently confirmed local email receipt in Mailpit during browser validation. Sanctum token ownership and recovery-code challenge coverage are in their separate Section 5 security tests. Test runs use the isolated SQLite database.

## Local runtime notes

- Mailpit is pinned at `axllent/mailpit:v1.27.4`; its local inbox is `http://localhost:8025`, and the app container sends SMTP to `mailpit:1025`. The configured local mail path does not send messages externally.
- The default `node` service runs `npm ci` and builds static assets as a one-shot job. To rebuild assets, use `docker compose run --rm node npm run build`; do not use `docker compose exec node` after that service exits.
- Interactive Vite is available through the `dev` profile with the `vite` service.
- The focused SQLite test command is `docker compose exec -T -e APP_ENV=testing -e DB_CONNECTION=sqlite -e DB_DATABASE=:memory: -e DB_URL= -e TELESCOPE_ENABLED=false -e CACHE_STORE=array -e MAIL_MAILER=array -e SESSION_DRIVER=array -e QUEUE_CONNECTION=sync app php artisan test tests/Feature/Security/FortifyWorkflowTest.php`.
- To run all Section 6/security feature tests with the same isolation, replace the final path with `tests/Feature/Security`.
