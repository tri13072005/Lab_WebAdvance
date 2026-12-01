# Coffee Shop

Hướng dẫn tiếng Việt, kịch bản demo và kết quả kiểm chứng: [Bàn giao dự án](docs/HANDOFF.md).

Nội dung của sáu commit theo bài lab và cách xem thay đổi: [Section1–6](docs/SECTIONS.md).

A Laravel 12 coffee shop application with a MySQL database, Livewire, and a Vite frontend.

## Start locally

Install Docker Desktop, then run this from the project root:

```powershell
docker compose up --build
```

Open [http://localhost:8000](http://localhost:8000). The default Compose stack builds static frontend assets and does not keep a Vite server running. On first startup it creates the local `.env`, generates an application key, installs locked Composer and npm dependencies, waits for MySQL, and applies pending migrations. App email is captured by Mailpit over the internal SMTP service; its inbox is at [http://localhost:8025](http://localhost:8025).

For Vite live reload during frontend work, start the development profile:

```powershell
docker compose --profile dev up --build
```

This also exposes Vite at [http://localhost:5173](http://localhost:5173).

Load the repeatable development catalog:

```powershell
docker compose exec app php artisan db:seed
```

This creates 1,000 unique categories and 12 sample products. The MySQL database persists in a Docker volume across restarts.

## Database commands

```powershell
docker compose exec app php artisan migrate:status
docker compose exec app php artisan app:query-builder-playground --limit=10
docker compose exec app php artisan tinker
```

Rebuild frontend assets with `docker compose run --rm node npm run build`. Stop the services with `docker compose down`.

See [`docs/coordination/contracts.md`](docs/coordination/contracts.md) for the shared schema and integration contracts.
