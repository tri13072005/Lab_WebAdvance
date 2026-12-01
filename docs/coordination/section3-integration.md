# Section 3 — Laravel 12 integration handoff

## Source prepared

- `app/Exceptions/OrderCannotBeProcessedException.php` defines a CoffeeShop order-state conflict with HTTP 409, stable code `ORDER_CANNOT_BE_PROCESSED`, a fixed public message, warning-level context, and HTML/JSON render paths.
- `app/Http/Middleware/AssignRequestId.php` accepts only a bounded safe `X-Request-ID` or generates a UUID, exposes it on the request, shares it with request logs, returns it in the response header, and clears shared context after the request.
- `app/Logging/RedactSensitiveData.php` scrubs sensitive context keys, common inline credential forms, throwable messages/traces, and avoids serializing arbitrary objects.
- `app/Logging/AddSensitiveDataRedactor.php` installs that processor on Laravel log channels.
- `app/Providers/TelescopeServiceProvider.php` limits recording/access to local and hides common sensitive request parameters and headers.
- `config/logging.php` is merged with redaction taps on file and optional output channels. The stack fallback and `.env.example` both use daily rotation.
- `config/telescope.php` is active and mirrored in [config-telescope.php.snippet](config-telescope.php.snippet). Gate recording is on with arguments/message removed by the local filter; ViewWatcher is on and records names, paths, composers, and view data-key names only (never values). Payload-heavy watchers remain disabled by default.

## Shared integration applied by root

Root owns these shared files and integrated the snippets below. Section 3 did not edit them.

### `bootstrap/app.php`: request ID middleware and exception context/response header

Current imports:

```php
use App\Http\Middleware\AssignRequestId;
use App\Http\Middleware\SetLocale;
use Symfony\Component\HttpFoundation\Response;
```

Current middleware integration prepends request ID assignment and preserves locale middleware:

```php
->withMiddleware(function (Middleware $middleware): void {
    $middleware->prepend(AssignRequestId::class);
    $middleware->web(append: [SetLocale::class]);
})
```

Current exception integration negotiates API/Accept JSON, includes request ID in exception log context, and puts it on rendered error responses. The middleware clears shared logger context during unwind, while the request attribute remains available here:

```php
$exceptions->shouldRenderJsonWhen(fn ($request, $exception) =>
    $request->is('api/*') || $request->expectsJson()
);

$exceptions->context(function (): array {
    $id = app()->bound('request')
        ? app('request')->attributes->get('request_id')
        : null;

    return is_string($id) ? ['request_id' => $id] : [];
});

$exceptions->respond(function (Response $response): Response {
    $id = app()->bound('request')
        ? app('request')->attributes->get('request_id')
        : null;

    if (is_string($id)) {
        $response->headers->set('X-Request-ID', $id);
    }

    return $response;
});
```

`OrderCannotBeProcessedException` has its own warning-level report method and safe HTML/JSON response. Do not add a second report callback for that exception; that would duplicate its log entry.

### `config/logging.php`: active channel policy

The active config keeps the scaffold channels and applies redaction taps to file and optional output channels. The core definitions are:

```php
use App\Logging\AddSensitiveDataRedactor;

$redactionTap = [AddSensitiveDataRedactor::class];

// The active stack fallback is daily; LOG_STACK can still override it.
'stack' => [
    'driver' => 'stack',
    'channels' => explode(',', (string) env('LOG_STACK', 'daily')),
    'ignore_exceptions' => false,
],

'daily' => [
    'driver' => 'daily',
    'path' => storage_path('logs/laravel.log'),
    'level' => env('LOG_LEVEL', 'debug'),
    'days' => env('LOG_DAILY_DAYS', 14),
    'replace_placeholders' => true,
    'tap' => $redactionTap,
],

// The active config also adds the tap to single, Slack, Papertrail, stderr,
// syslog, and errorlog. Slack stays out of the default stack and uses
// env('LOG_SLACK_LEVEL', 'error').
```

The active default channel is `stack`, with `LOG_STACK=daily` in `.env.example` and the running app per the coordinator's handoff. Section 3 did not edit environment files.

### Telescope registration and package state

The Composer lock contains dev-only `laravel/telescope` 5.25.0 and `composer.json` excludes it from auto-discovery. Root registers Telescope from `AppServiceProvider::register()` only for local:

```php
if ($this->app->environment('local')
    && class_exists(\Laravel\Telescope\TelescopeServiceProvider::class)) {
    $this->app->register(\Laravel\Telescope\TelescopeServiceProvider::class);
    $this->app->register(TelescopeServiceProvider::class);
}
```

`App\Providers\TelescopeServiceProvider` filters recorded entries to local, removes authenticated user identity/Auth tags, strips Gate arguments/messages, hides common credential/PII request fields, and denies its gate outside local. Local Telescope routes are registered. Root applied `2026_10_11_191010_create_telescope_entries_table`; read-only `migrate:status` reports batch 2 / Ran.

### `.env.example` follow-up

Section 3 did not change environment files. Root owns `.env.example` and has set `LOG_STACK=daily`. Optional Slack alerts require `LOG_STACK=daily,slack` plus a real `LOG_SLACK_WEBHOOK_URL`; never commit the webhook. No external logging service is required for normal local use. An email channel is not configured because no admin recipient or mail transport was provided; business exceptions write locally at warning level.

## Security and behavior decisions

- The redactor is a defense-in-depth measure, not a license to log secrets. Arbitrary credentials cannot be recognized reliably in every free-form message; callers must keep secrets, full request bodies, authorization headers, SQL bindings, and payment details out of log messages/context.
- Telescope's `LogWatcher` is disabled by default because Laravel's `MessageLogged` event can be observed before a Monolog processor redacts its record. Request, query, model, event, job, exception, mail, notification, cache, command, and outgoing-client watchers are also off by default because their payloads may contain personal or secret values. Enable an individual watcher only after reviewing its captured fields and local data.
- Telescope request parameter/header hiding is configured as defense in depth; Request watcher remains off. ViewWatcher is safe for the local demo because Telescope's implementation stores view names, app-relative paths, composer names, and keys from view data, not the values. GateWatcher is also enabled and the local filter removes its arguments and messages.
- The custom order exception records only the stable error code, order reference, and request ID at warning level. It does not log its stack trace or expose internal exception details to clients.
- Laravel's emergency fallback channel cannot use the configured Monolog processor if channel construction itself fails. Avoid placing credentials in exception messages so the fallback does not receive them.

## Verification state and remaining ownership

- `docker compose exec -T app vendor/bin/pint --test` on the eight Section 3 PHP files passed after one style fix.
- `docker compose exec -T -e APP_ENV=testing -e DB_CONNECTION=sqlite -e DB_DATABASE=:memory: -e TELESCOPE_ENABLED=false app php artisan test --filter=ObservabilityTest`: 5 tests / 28 assertions passed. PHPUnit now forces the same test settings; this command also explicitly isolates the DB from seeded MySQL.
- `docker compose exec -T app php artisan route:list --path=telescope` showed 44 local routes. With `APP_ENV=production` and `TELESCOPE_ENABLED=false`, the read-only route listing found no matching routes.
- A PHP HTTP request from the app container to `/up` returned `HTTP/1.1 200 OK` and an `X-Request-ID` header.
- An initial targeted run caught an empty-string `TELESCOPE_ENABLED` value; `config/telescope.php` now normalizes explicit booleans and treats an empty setting as the APP_ENV default. A rotating-log filename assumption in the test was also corrected; the final isolated run passed.
- PHPUnit still emits an XML schema warning at `phpunit.xml` line 20: `<server>` is unexpected. Section 3 did not edit this Section 5-owned file; explicit test env overrides were used for the passing run.
- Read-only migration status showed Telescope's migration Ran in batch 2. Local dashboard GET `/telescope` returned HTTP 200 and a Telescope marker. Entry counts were empty before the GET; after it, a count-only query showed 2 `view` entries. No entry payloads were read; the GET may have produced those entries, so it had a possible recording side effect.
- The latest `ObservabilityTest` adds an assertion for ViewWatcher being enabled by default; the prior isolated result was 5 tests / 28 assertions before this assertion. Root reported its suite at 60 tests / 200 assertions before the watcher update and will rerun the final suite.
- Root retains bootstrap/provider/env/Composer files.
- Compose is moving `node` to a one-shot asset build and `vite` to a separate dev-profile service. Section 3 used only `docker compose exec -T app`; if assets need a build, use `docker compose run --rm node npm run build`, not `exec node`.
- After the coordinator's Compose restart, `docker compose ps app` showed the app Up and a fresh `/up` request still returned HTTP 200 with `X-Request-ID`.
- The workspace currently has no `.git` metadata, so a Git diff/status is unavailable.
