# Section 2 — REST API Categories/Products

## Trạng thái

- [x] Đọc đề Section 2 và chốt contract API.
- [x] Tạo controllers, Form Requests, API Resources và route fragment riêng.
- [x] Bổ sung tìm kiếm chuỗi con, pagination có giới hạn, product price sort và eager-load allowlist.
- [x] Bảo vệ route bằng `auth:sanctum` và ability riêng theo resource/action.
- [x] Đối chiếu `docs/coordination/contracts.md`, models và migrations thật.
- [x] Khớp route fragment với tám ability trong allowlist Section 6.
- [x] Root đã tích hợp route fragment vào `routes/api.php`; Section 2 không sửa file route chính.
- [x] Section 1 đã cài Sanctum/Scramble và xác nhận seeder 1.000 categories.
- [x] Viết và chạy API feature tests trên SQLite in-memory.
- [x] Kiểm tra Pint, route registration, API auth response và Scramble UI/OpenAPI trong Docker.
- [x] Publish cấu hình Scramble 0.13.47 và bật Bearer security strategy; xác nhận OpenAPI security qua HTTP.

Nền đã sẵn sàng: Laravel 12.69.3, PHP 8.3 trong Docker, MySQL 8.4, Sanctum 4.3.3, Scramble 0.13.47. Host không có PHP/Composer; Docker commands chạy thành công khi được cấp quyền truy cập Docker Desktop.

## Contract API

Base path: `/api/v1`.

| Method | URI | Hành vi |
|---|---|---|
| GET | `/categories` | Danh sách có phân trang; hỗ trợ `search`, `page`, `per_page` |
| POST | `/categories` | Tạo category |
| GET | `/categories/{category}` | Lấy category theo ID (route model binding) |
| PUT/PATCH | `/categories/{category}` | Cập nhật category |
| DELETE | `/categories/{category}` | Xóa category |
| GET | `/products` | Danh sách có phân trang; hỗ trợ `search`, `page`, `per_page`, `with`, và sort giá |
| POST | `/products` | Tạo product |
| GET | `/products/{product}` | Lấy product; `with=category` nạp quan hệ category |
| PUT/PATCH | `/products/{product}` | Cập nhật product |
| DELETE | `/products/{product}` | Xóa product |

Mọi route trong fragment yêu cầu `auth:sanctum`, sau đó gọi trực tiếp Sanctum `CheckForAnyAbility` middleware theo action (không phụ thuộc alias middleware trong `bootstrap/app.php`). Token abilities:

| Resource/action | Ability |
|---|---|
| Đọc categories | `categories:read` |
| Tạo categories | `categories:create` |
| Cập nhật categories | `categories:update` |
| Xóa categories | `categories:delete` |
| Đọc products | `products:read` |
| Tạo products | `products:create` |
| Cập nhật products | `products:update` |
| Xóa products | `products:delete` |

Section 6 cần dùng các tên này trong allowlist token. Sanctum cho phép request qua session guard như tài liệu package; personal access token cần ability đúng với từng hành động.

Quy ước query đã triển khai:

- `search=<text>` tìm trong trường `name`, dùng tìm chuỗi con (`%text%`).
- `page=<positive integer>` dùng phân trang Laravel. `per_page` mặc định 15 và được giới hạn trong khoảng 1–100.
- Products nhận `sort=price` cùng `direction=asc|desc`; mặc định tăng dần khi có `sort=price` nhưng không có `direction`. `id` làm khóa phụ để thứ tự ổn định khi nhiều giá bằng nhau; khi không sort theo giá, danh sách theo `id` tăng dần.
- `with=category` nạp quan hệ category; chỉ chấp nhận quan hệ allowlist, không chuyển trực tiếp chuỗi tùy ý của client vào eager loading.
- Danh sách trả về theo paginator JSON Laravel; resource đơn dùng JSON Resource Laravel. Tạo mới dùng HTTP 201, xóa thành công dùng HTTP 204, lỗi validation dùng HTTP 422, bản ghi thiếu dùng HTTP 404. Căn chỉnh nếu contract chung quy định response envelope khác.

Field theo đề:

- Category: `name` (required khi tạo, max 255, unique), `description` (nullable, max 255 theo schema).
- Product: `name` (required khi tạo, max 255, unique trong `products`), `description` (required khi tạo, max 255), `price` (numeric, không âm), `currency` (tối đa 5 ký tự; DB default `VNĐ`), `display_image_url` (required URL, tối đa 255 ký tự), `category_id` (nullable; nếu có phải tồn tại trong categories).
- Update hỗ trợ payload từng phần; unique rule bỏ qua ID hiện tại. Model Product cast `price` thành float và `category_id` thành integer.

## File Section 2 sở hữu

- `app/Http/Controllers/Api/CategoryController.php`
- `app/Http/Controllers/Api/ProductController.php`
- `app/Http/Requests/Api/IndexCategoriesRequest.php`
- `app/Http/Requests/Api/IndexProductsRequest.php`
- `app/Http/Requests/Api/ShowProductRequest.php`
- `app/Http/Requests/Api/StoreCategoryRequest.php`
- `app/Http/Requests/Api/UpdateCategoryRequest.php`
- `app/Http/Requests/Api/StoreProductRequest.php`
- `app/Http/Requests/Api/UpdateProductRequest.php`
- `app/Http/Resources/CategoryResource.php`
- `app/Http/Resources/ProductResource.php`
- `routes/sections/api.php` — route fragment để điều phối tích hợp; không sửa `routes/api.php`.
- `config/scramble.php` — cấu hình publish từ Scramble 0.13.47, bật middleware auth security strategy.
- `tests/Feature/Api/CategoryApiTest.php` và `tests/Feature/Api/ProductApiTest.php` — feature tests do điều phối cho phép Section 2 bổ sung; Section 5 sở hữu test suite chung và được báo trong note này.
- Seeder 1.000 categories thuộc Section 1 theo điều phối.

Section 2 sở hữu API source cùng `config/scramble.php`. Không sửa model, migration, factory, `DatabaseSeeder`, `composer.json`/lockfile, `bootstrap/app.php`, `routes/api.php`, hoặc file thuộc sections khác. API source đã được đối chiếu với contract/schema thật; root tích hợp route chính và shared manifest.

## Dependency và cấu hình OpenAPI

- Composer packages đã được Section 1 cài: `dedoc/scramble` 0.13.47 và `laravel/sanctum` 4.3.3.
- `/docs/api` và `/docs/api.json` chạy trong môi trường `local`. Config được publish từ package 0.13.47 và bật `MiddlewareAuthSecurityStrategy`; provider riêng không cần thiết. Scramble docs mô tả strategy này là opt-in và ánh xạ middleware `auth`/`auth:*` sang HTTP Bearer scheme: [Scramble Authentication](https://scramble.dedoc.co/usage/authentication).
- Route fragment tự thêm prefix `v1`, import `Route` và đăng ký từng action để gắn ability riêng; root đã tích hợp bằng `require __DIR__.'/sections/api.php';` trong routes API file.

## Yêu cầu gửi Section 1 / điều phối viên

1. Đã xác nhận contract/schema/mass assignment từ Section 1.
2. Đã xác nhận `Product::category()`, `Category::products()`, khóa ngoại nullable, precision `price`, defaults và unique indexes.
3. Section 1 sở hữu và đã xác minh `CategorySeeder` với 1.000 tên duy nhất.
4. Root đã tích hợp fragment; packages đã có trong manifest và Sanctum migration đã publish một lần.

## Lưu ý cần xử lý khi triển khai

- Ví dụ trong tài liệu có một số lỗi cần tránh: tìm kiếm `LIKE` thiếu wildcard cuối; Product unique validation trỏ nhầm bảng `categories`; `exists:categories` thiếu cột `id`; resource delete trả dữ liệu sau khi xóa; update dùng `nullable` có thể làm rõ ranh giới giữa bỏ qua field và ghi `null` chưa tốt.
- Dùng validation riêng cho create/update; PATCH cho phép field bỏ qua, còn giá trị null chỉ được chấp nhận nếu schema/contract cho phép.
- Chỉ hỗ trợ eager load `category` cho Products trừ khi contract chung mở rộng allowlist.
- Scramble suy ra query params, response/status và resource routes; security strategy đã bật. Tài liệu dùng security requirement cấp document (`security: [{"http":[]}]`), được mọi operation API kế thừa vì toàn bộ route cần `auth:sanctum`.

## Kiểm chứng và bàn giao hiện tại

- `docker compose exec -T app php artisan route:list --path=api/v1`: 10 routes (5 cho từng resource), gồm index/store/show/update/destroy.
- `docker compose exec -T app vendor/bin/pint --test ...`: PASS, 14 file Section 2.
- `docker compose exec -T app vendor/bin/pint --test config/scramble.php`: PASS, 1 file.
- `docker compose exec -T -e APP_ENV=testing -e DB_CONNECTION=sqlite -e DB_DATABASE=:memory: -e TELESCOPE_ENABLED=false app php artisan test tests/Feature/Api`: PASS, 10 tests / 42 assertions. Bao gồm 401/403, CRUD/status, validation, search, pagination, eager loading, sort giá và default currency.
- HTTP trong app container: `/docs/api` 200; `/docs/api.json` 200, OpenAPI 3.1.0, 5 paths (10 operations, gồm `/user` và đủ operation Category/Product). `/api/v1/categories` và `/api/v1/products` không có token đều trả 401.
- OpenAPI JSON sau cấu hình trả `components.securitySchemes.http = {"type":"http","scheme":"bearer"}` và document-level `security = [{"http":[]}]`. Các operations Category/Product kế thừa security này; mỗi operation cũng ghi status 401. Query params `search`, `page`, `per_page`, `with`, `sort`, `direction` và CRUD response/status đều hiện trong spec.
- Một lần chạy API suite ban đầu không ép biến môi trường và thất bại 1 assertion do URL `links.prev` có `page=1`; lần chạy này có thể đã dùng MySQL dev vì config PHPUnit lúc đó chưa khóa. Root đã yêu cầu reseed demo. Assertion đã sửa; lượt kiểm tra Section 2 cuối cùng dùng rõ SQLite in-memory. Root báo full suite sau đó PASS 60 tests / 200 assertions; root sẽ chạy suite cuối sau khi format toàn repo.
- Section 5 sở hữu `tests/**`; hai file API test được thêm theo ủy quyền điều phối. Báo Section 5 để họ ghi nhận vào suite chung.

## Docker runtime note

- Compose `node` là one-shot service chạy `npm ci`, xóa `public/hot`, rồi build assets; `app` đợi node hoàn tất thành công. Không chạy `docker compose exec node`.
- Nếu cần build assets thủ công sau này: `docker compose run --rm node npm run build`.
- Vite dev server là service riêng trong profile `dev`: `docker compose --profile dev up vite`. Mailpit web inbox ở `http://localhost:8025`; app log stack dùng `daily`.
