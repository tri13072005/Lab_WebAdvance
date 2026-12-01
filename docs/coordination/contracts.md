# Shared Laravel contracts

## Baseline

- Laravel application skeleton: `laravel/laravel` 12.12.2; the lock file resolves Laravel Framework 12.69.3.
- PHP runtime: 8.3 CLI, with `pdo_mysql`, `pdo_sqlite`, `mbstring`, `zip`, and `bcmath` extensions in Docker.
- Database for local development: MySQL 8.4 in Compose. Migrations also use SQLite-compatible schema features; the current `phpunit.xml` forces `APP_ENV=testing`, `DB_CONNECTION=sqlite`, and `DB_DATABASE=:memory:` even when Compose environment variables are present.
- Locked Composer packages: `livewire/livewire` 3.8.10, `laravel/fortify` 1.41.0, `laravel/sanctum` 4.3.3, `dedoc/scramble` 0.13.47, and dev-only `laravel/telescope` 5.25.0.
- Frontend baseline: Laravel Vite plugin 2, Vite 7.3.7, Tailwind CSS 4, Sass, and Flag Icons. Livewire 3 supplies Alpine; do not initialize a second Alpine runtime.

## Data fields and relations

| Model / table | Persisted fields | Relations and behavior |
|---|---|---|
| `Category` / `categories` | `id`, unique `name`, nullable `description`, timestamps | `products(): HasMany<Product>` |
| `Product` / `products` | `id`, unique `name`, `description`, decimal `price` (12,2; cast to float), `currency` (default `VNĐ`), `display_image_url`, nullable `category_id`, timestamps | `category(): BelongsTo<Category>`; deleting a category sets `category_id` to null. Constants: `DEFAULT_CURRENCY`, `DEFAULT_IMAGE`; accessors/methods: `formatted_price`, `getFormattedTotalAmount($quantity)`. |
| `Cart` / `carts` | `id`, indexed guest/session `user_id` string, timestamps | `items(): HasMany<CartItem>`, `order(): HasOne<Order>`; computed `currency`, `total_amount`, `formatted_total_amount`. `user_id` is a guest session identifier, not a foreign key to `users`. |
| `CartItem` / `cart_items` | `id`, `cart_id`, `product_id`, positive-by-validation `quantity` (default 1, cast integer), nullable text `notes`, timestamps; unique `(cart_id, product_id)` | `cart(): BelongsTo<Cart>`, `product(): BelongsTo<Product>`; deleting its cart or product cascades to the item. `MIN_QUANTITY = 1`. |
| `Order` / `orders` | `id`, unique `cart_id`, unique `code`, `full_name`, `phone_number`, `email`, `shipping_address`, nullable `coupon_code`, nullable `notes`, `status` (default `pending`), timestamps | `cart(): BelongsTo<Cart>`; deleting an ordered cart is restricted. Both `getCheckoutConfirmtionPath()` (tutorial spelling) and correctly spelled `getCheckoutConfirmationPath()` return a signed `checkout.show` URL. |
| `User` / `users` | scaffold fields `name`, unique `email`, nullable `email_verified_at`, hashed `password`, remember token, nullable Fortify `two_factor_secret`, nullable `two_factor_recovery_codes`, nullable `two_factor_confirmed_at`, timestamps | Implements `MustVerifyEmail`; uses `HasApiTokens`, `TwoFactorAuthenticatable`, `HasFactory`, and `Notifiable`. Two-factor secrets are hidden from serialization. Sanctum's `personal_access_tokens` table is package-published. |

`CategorySeeder` deterministically creates 1,000 unique category names (`Cafe`, `Chicken`, then numbered names) for the Section 2 pagination exercise. `ProductSeeder` creates a small repeatable catalog. `db:seed` is safe to run again.

## Cross-section integration

- Section 2 owns API controllers, requests, resources, and `routes/sections/api.php`; the coordinator integrates that fragment into `routes/api.php`.
- Section 3 owns exception handling, redacted logging, and Telescope authorization/configuration. Telescope is installed as dev-only.
- Section 4 owns storefront UI, `UserService`, `CartService`, checkout, notification, and `routes/sections/storefront.php`. Cart creation should pass the current session identifier as `user_id`; the model factory itself uses an isolated random identifier and has no service dependency.
- Section 5 owns `tests/**` and `phpunit.xml`. SQLite is available in the app image. A prior test run reportedly touched the dev MySQL database before isolation was fixed; confirm with Section 5 before the next test run.
- Section 6 owns Fortify routes/actions/UI and `routes/sections/security.php`. Two-factor columns and required User traits are present. Sanctum token storage is included once from its package migration; do not publish a second copy.
- Section 4's shared UI component contract for Section 6: `x-user-layout`, `x-button`, `x-secondary-button`, `x-danger-button`, `x-panel`, `x-text-input`, `x-checkbox`, `x-icon`, and `x-modal`. Section 6 may add its own action-message/dialog/confirmation wrappers.

## Docker commands

From the repository root, start the app, database, mail inbox, and one-shot frontend asset build:

```powershell
docker compose up --build
```

The app is at `http://localhost:8000`; the Mailpit inbox is at `http://localhost:8025`. App mail uses Mailpit's internal SMTP endpoint at `mailpit:1025`, and `LOG_STACK=daily`. On startup, `node` installs npm packages with `npm ci`, clears `public/hot`, builds static assets, and exits successfully. The app waits for that build and a healthy MySQL service, then applies pending migrations. Compose creates `.env` and an application key on first start. It does not seed demo data automatically. `mysql_data` preserves the development database between container restarts. Vite on port 5173 is only started by the `dev` profile.

For frontend live reload, start the development profile:

```powershell
docker compose --profile dev up --build
```

```powershell
docker compose exec app php artisan db:seed
docker compose exec app php artisan migrate:status
docker compose exec app php artisan app:query-builder-playground
docker compose exec app php artisan tinker
docker compose run --rm node npm run build
docker compose down
```

MySQL data stays in the `mysql_data` named volume when containers stop. Tests can run inside the app container with `docker compose exec app php artisan test`; the current `phpunit.xml` forces the in-memory SQLite configuration.
