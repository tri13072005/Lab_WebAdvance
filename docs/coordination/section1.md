# Section 1 — Working with Database

## Status

- [x] Inspected all six section notes/specs and established the shared schema contract.
- [x] Started Docker Desktop; Docker engine reports version 29.8.2.
- [x] Generated the Laravel 12.12.2 skeleton and copied it into the shared workspace, preserving `docs/coordination/**`.
- [x] Installed and locked Composer/Node dependencies; Composer resolves Laravel Framework 12.69.3, Livewire 3.8.10, Fortify 1.41.0, Sanctum 4.3.3, Scramble 0.13.47, and dev-only Telescope 5.25.0.
- [x] Added the CoffeeShop models, migrations, factories, seeders, and Query Builder playground.
- [x] Bounded Category and Product factory descriptions to 240 characters for their `VARCHAR(255)` columns.
- [x] Started the app, healthy MySQL and Mailpit services in Docker; the one-shot Node asset builder exits successfully. All nine migration rows showed `Ran` before the root task's latest Compose update.
- [x] Ran `db:seed`; verified 1,000 categories, 1,000 distinct category names, and 12 products. Re-running the seeder is idempotent.
- [x] Verified the Query Builder playground output, Laravel route registration, an internal HTTP 200 from `/up`, all migrations against ephemeral in-memory SQLite, the Section 1 PHP formatting check, and `npm run build` (Vite 7.3.7).
- [x] **FOUNDATION_READY** — Sections 2–6 can use the stable schema, package, and Docker contracts below.

## Ownership

Section 1 owns the Laravel/Docker scaffold, Composer and npm manifests during foundation setup, `bootstrap/app.php`, `routes/web.php`, `routes/api.php`, `app/Models/**`, database foundation files, and the Query Builder command. Other sections own their paths as listed in `docs/coordination/README.md`.

## Confirmed integration decisions

- Laravel 12 matches the supplied tutorials; scaffold version is 12.12.2. PHP 8.3 is the Docker runtime.
- User fields include the Fortify two-factor columns; Sanctum's personal access token migration is included once from the installed package.
- Category names are unique and the default seeder creates 1,000 categories as requested by Section 2.
- Cart `user_id` is a guest-session key and intentionally has no users foreign key.
- Order status defaults to `pending`; cart-to-order is one-to-one; order confirmation paths use signed route `checkout.show`.
- Docker Compose runs MySQL 8.4, the PHP app, and Node/Vite. The PHP image includes both MySQL and SQLite drivers for local development and Section 5's isolated test database.
- The shared contract is in `docs/coordination/contracts.md`.

## Commands executed

- `docker info --format '{{.ServerVersion}}'` first failed because sandboxed execution could not access Docker Desktop's named pipe; after Docker Desktop was launched, the same read-only command was run with escalation and returned `29.8.2`.
- `docker run --rm -v "${PWD}:/app" -w /app composer:2 create-project laravel/laravel:^12.0 .scaffold --no-install --no-interaction` pulled `composer:2` and created Laravel skeleton `v12.12.2`; the post-create key generation step exited 255 because `--no-install` left `vendor/autoload.php` absent. The generated app files were copied to the repository root, where dependencies were installed from the finalized manifests. `.scaffold/` is ignored as a staging copy.
- `docker run --rm -v "${PWD}:/app" -w /app composer:2 composer require --no-interaction "livewire/livewire:^3.0" "laravel/fortify:^1.0" "laravel/sanctum:^4.0" dedoc/scramble` resolved and locked the runtime packages.
- `docker run --rm -v "${PWD}:/app" -w /app composer:2 composer require --dev --no-interaction "laravel/telescope:^5.0"` added the development-only Telescope package.
- `docker run --rm -v "${PWD}:/app" -w /app composer:2 php artisan vendor:publish --provider='Laravel\Sanctum\SanctumServiceProvider' --tag=sanctum-migrations --no-interaction` published the Sanctum token migration once.
- `docker compose up -d --build` built the PHP image. The first DB health check referenced an absent script; Compose now uses `mysqladmin ping`, and the database reports `healthy`.
- `docker compose up -d` starts PHP 8.3, MySQL 8.4, Mailpit, and the Node 22 one-shot asset builder. Composer and npm dependencies live in named volumes so Windows bind mounts stay responsive. The app waits for healthy MySQL and successful asset build; it sends mail to the internal `mailpit:1025` SMTP endpoint and uses `LOG_STACK=daily`. Its entrypoint creates `.env`/`APP_KEY`, installs dependencies when the Composer manifests change, applies migrations, and serves port 8000. Vite is only available through `docker compose --profile dev up -d`.
- `docker compose exec -T app php artisan db:seed` completed both seeders.
- `docker compose exec -T app php artisan tinker --execute='dump(\App\Models\Category::query()->count(), \App\Models\Category::query()->distinct()->count("name"), \App\Models\Product::query()->count());'` returned `1000`, `1000`, `12`.
- `docker compose exec -T app php artisan migrate:status` reported all nine migrations as `Ran`; `php artisan route:list --except-vendor` registered `/` and `api/user`.
- `docker compose exec -T -e DB_CONNECTION=sqlite -e DB_DATABASE=:memory: app php artisan migrate --database=sqlite --force` successfully applied all nine migrations to a fresh in-memory SQLite database.
- `docker compose exec -T app php artisan app:query-builder-playground --limit=3` printed the first two populated categories and the third empty category with eager-loaded product counts.
- `docker compose exec -T node npm run build` completed successfully with Vite 7.3.7 before the node service became one-shot. The current manual rebuild command is `docker compose run --rm node npm run build`; the latest Compose startup's one-shot builder is `Exited (0)`, which is expected. A Windows-side `Invoke-WebRequest` to `localhost:8000` was blocked by the sandbox socket policy; the equivalent request from inside the app container returned `HTTP/1.1 200 OK` for `/up`.
- `docker compose exec -T app vendor/bin/pint --test app/Models database/migrations database/factories database/seeders app/Console/Commands` found four style issues in `User` and three factories; `docker compose exec -T app vendor/bin/pint app/Models/User.php database/factories/CartFactory.php database/factories/CartItemFactory.php database/factories/CategoryFactory.php` fixed them. The check-only command then passed.
- `docker compose exec -T app vendor/bin/pint --test database/factories/CategoryFactory.php database/factories/ProductFactory.php` passed after the factory length fix. A no-database Faker sample of 1,000 descriptions returned a maximum of 239 bytes for `fake()->text(240)`; no test suite or database operation was run during the follow-up.
- Host PHP and Composer are not on PATH. Host Node is `v24.19.0`, npm `11.17.0`, and Docker Compose is `v5.5.1`.

## File preservation

At initial inspection the workspace contained only `docs/coordination/`; no manually generated Laravel source files from the earlier Section 4 note were present. That note was preserved. No other section implementation files have been overwritten.

## Docker first-start review

- On a fresh `vendor_data` volume, the app entrypoint installs Composer packages, creates `.env` and `APP_KEY` if needed, waits for healthy MySQL and successful Node asset build through Compose, applies migrations, then serves HTTP. It does not seed catalog rows. The one-shot Node service runs `npm ci` from `package-lock.json`, removes `public/hot`, builds static assets, and exits; Vite stays stopped unless the `dev` profile is enabled.
- Dependencies are lockfile-backed, but image references (`php:8.3-cli-bookworm`, `mysql:8.4`, `node:22-alpine`, `composer:2`) are floating tags. Exact image digests would be needed for byte-identical rebuilds; no Docker or manifest changes were made in this review.
- `mysql_data` persists across ordinary `docker compose down`; a pre-initialized volume keeps its data and original MySQL initialization state. No volume reset or database operation was performed for this review.
- The current `phpunit.xml` has `force="true"` on its testing and in-memory SQLite settings. Since an earlier run reportedly reached the dev database before isolation was fixed, no test suite was run here; confirm isolation with Section 5 before the next run.
