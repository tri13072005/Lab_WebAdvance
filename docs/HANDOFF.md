# Bàn giao CoffeeShop — Section 1–6

## Chạy dự án

Mở Docker Desktop và PowerShell tại thư mục chứa `compose.yaml`:

```powershell
docker compose up -d --build
docker compose exec app php artisan db:seed
```

Lần đầu cần Internet để tải image/dependency. Dịch vụ `node` build assets rồi thoát mã 0 là bình thường. PHP/Composer không cần cài trên Windows. MySQL giữ dữ liệu trong Docker volume.

| Địa chỉ | Chức năng |
| --- | --- |
| http://localhost:8000 | Ứng dụng đặt món |
| http://localhost:8025 | Hộp thư Mailpit thử nghiệm |
| http://localhost:8000/docs/api | Tài liệu REST API |
| http://localhost:8000/docs/api.json | OpenAPI JSON |
| http://localhost:8000/telescope | Telescope local |

Seeder tạo 1.000 danh mục duy nhất và 12 sản phẩm, chạy lại được. Trang chủ chỉ hiện hai danh mục có món; các danh mục còn lại phục vụ bài tập phân trang API.

## Kịch bản demo

1. Chọn món trên trang chủ, tăng/giảm số lượng, nhập ghi chú và thêm vào giỏ. Giỏ khách được lưu theo session.
2. Checkout bằng thông tin thử nghiệm. Trang hoàn tất/chi tiết đơn dùng signed URL; Mailpit nhận thông báo đơn hàng.
3. Đăng ký tài khoản thử nghiệm tại `/register`. Không có tài khoản hay mật khẩu dùng chung cài sẵn. Mở Mailpit để lấy liên kết xác minh.
4. Vào `/profile` để sửa thông tin, đổi mật khẩu và bật 2FA. Quét QR bằng authenticator, xác nhận OTP, lưu recovery codes trước khi đăng xuất.
5. Vào `/api-tokens`, chọn quyền cần dùng và tạo token. Sao chép toàn bộ chuỗi `id|secret` lúc hiển thị; lần sau chỉ có thể thu hồi/tạo token mới. Chỉnh sửa/thu hồi chỉ áp dụng token của chính tài khoản.
6. Thử quên mật khẩu tại `/forgot-password`, mở email trong Mailpit và hoàn thành reset.

Mailpit bắt email trong Docker, không gửi ra hộp thư Internet. Để gửi email thật cần cấu hình SMTP riêng và thay các biến `MAIL_*` trong Compose/môi trường triển khai.

## Sử dụng API

CRUD: `/api/v1/categories` và `/api/v1/products`. Gửi `Accept: application/json` và `Authorization: Bearer <token>`.

Quyền token gồm `categories:read/create/update/delete` và `products:read/create/update/delete` (mỗi quyền là một chuỗi, ví dụ `products:read`). Thiếu xác thực trả 401; thiếu quyền trả 403; validation trả 422.

```powershell
$token = Read-Host 'Dán token id|secret'
Invoke-RestMethod 'http://localhost:8000/api/v1/products?sort=price&direction=asc&with=category' -Headers @{ Accept = 'application/json'; Authorization = "Bearer $token" }
```

Danh sách hỗ trợ search, pagination và giới hạn `per_page` tối đa 100. Xem OpenAPI cho body create/update và query cụ thể.

## Kiểm thử và bảo trì

```powershell
docker compose exec app php artisan test
docker compose exec app php artisan migrate:status
docker compose exec app php artisan app:query-builder-playground --limit=10
docker compose logs --tail=50 app
docker compose run --rm node npm run build
docker compose down
```

Tests dùng SQLite `:memory:`, key riêng, mail giả lập và session/cache array. TestCase chặn database tests trước khi chạy migration nếu đang trỏ tới database bền vững. Không chạy `migrate:fresh` vào database demo. Không dùng `docker compose down -v` nếu muốn giữ dữ liệu MySQL.

Vite hot reload chỉ bật khi phát triển giao diện:

```powershell
docker compose --profile dev up -d vite
```

Trở lại assets tĩnh:

```powershell
docker compose --profile dev stop vite
docker compose run --rm node
```

## Phạm vi đã triển khai

| Section | Phần triển khai |
| --- | --- |
| 1 | Migrations, Eloquent relations/accessors, factories, seeders, Query Builder |
| 2 | REST CRUD, validation, search/pagination/sort, Scramble/OpenAPI |
| 3 | Exception, request ID, daily logging có redaction, Telescope local |
| 4 | Blade/Tailwind/Alpine/Livewire, menu/cart/checkout, notification, theme, Anh/Việt/Nhật |
| 5 | Model/service/checkout/API/security/observability tests |
| 6 | Fortify/Sanctum, profile, verification/reset, throttle, 2FA, token manager |

## Kết quả kiểm chứng

Kiểm chứng cuối của điều phối:

- `docker compose exec -T app php artisan test --compact`: **63 tests passed, 208 assertions**, exit code 0, 15,44 giây. Bao gồm model, service, checkout, notification, signed URL, CRUD API/abilities, đăng ký/đăng nhập/throttle/reset/verification/2FA, token isolation, log redaction và guard database kiểm thử.
- Pint kiểm tra **111 file PHP** trong app/config/database/routes/tests và bootstrap nguồn: PASS. Không format cache PHP sinh tự động.
- Vite production build: PASS. Assets tĩnh được trình duyệt tải từ `/build`; không cần Vite server khi chạy mặc định.
- Route cache và Blade view cache: tạo thành công. Route cache kiểm chứng đã được dọn để thay đổi môi trường không giữ route local cũ.
- `composer validate --no-check-publish`: manifest hợp lệ; lockfile tương ứng.
- MySQL sau toàn bộ test vẫn có **1.000 danh mục, 1.000 tên duy nhất, 12 sản phẩm**. Các bảng nền, Sanctum và Telescope đã migrate.
- Trình duyệt: thêm 2 Cappuccino và ghi chú, tổng 70.000 VNĐ; checkout tạo đơn demo, signed completion và confirmation hiển thị đúng. Đổi tiếng Việt/theme sáng được lưu qua tải lại. Hộp thư Mailpit nhận email đơn demo.
- Scramble UI và JSON trả 200; OpenAPI có Bearer security scheme và yêu cầu xác thực cho các operation được bảo vệ.
- Telescope dashboard trả 200, storage nhận entry loại view. Chỉ bật mặc định View/Gate metadata; watchers chứa request/mail/query payload tắt. Production không đăng ký Telescope provider/routes khi không dùng cache route từ local.

Docker hiện để chạy app/MySQL/Mailpit; `node` đã kết thúc mã 0. Không có tài khoản production hay thông tin khách thật được tạo. Một đơn hàng thử nghiệm được giữ trong database local để tiện xem lại; bản ZIP chỉ chứa source và assets, không chứa database này.

Ảnh giao diện đã kiểm tra: [storefront tiếng Việt](screenshots/storefront-vi.jpg). Kiểm tra breakpoint điện thoại tự động chưa xác nhận được vì browser viewport override không đổi kích thước thực tế; ảnh và tương tác bàn giao đã được kiểm chứng ở viewport desktop.

Trong quá trình tích hợp, test ban đầu đã dùng nhầm database demo do biến Docker thắng XML PHPUnit. Catalog đã được nạp lại; cấu hình test hiện ép môi trường trước khi boot và có guard chống migration vào database bền vững. Đây là lỗi đã xử lý, không phải bước cần người nhận thực hiện.

## Ghi chú

- Đây là môi trường thực hành local với `APP_DEBUG=true` và credentials MySQL demo. Triển khai Internet cần môi trường production, HTTPS, key/credentials riêng, tắt debug, SMTP thực và kiểm soát truy cập phù hợp.
- Coupon được lưu theo đề, chưa có quy tắc giảm giá hay cổng thanh toán.
- Ảnh Unsplash và font Google cần Internet; dữ liệu và nghiệp vụ không phụ thuộc tải thành công ảnh/font.
- Lockfiles khóa phiên bản dependency. Không đưa `.env`, token, log, `vendor/` hoặc `node_modules/` vào kho mã/bản nộp source.
- Chi tiết schema và phân công nằm trong `docs/coordination/`. Các note có ghi lịch sử lỗi và giới hạn ở từng mốc; mục kiểm chứng cuối của tài liệu này là kết quả bàn giao.
