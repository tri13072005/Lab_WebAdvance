# Section 3 — Error Handling, Logging & Telescope

## Trạng thái

- [x] Đọc đề Section 3 trong nội dung người dùng cung cấp.
- [x] Foundation Laravel 12 đã sẵn sàng; Composer/Telescope 5.25.0 dev dependency và Docker PHP 8.3 khả dụng.
- [x] Tạo domain exception, request ID middleware, redaction processor/tap, Telescope provider, `config/logging.php`, `config/telescope.php` và test riêng.
- [x] Root đã tích hợp middleware/exception response trong `bootstrap/app.php` và Telescope app provider theo local-only registration; các shared files không bị Section 3 sửa.
- [x] Ghi chính xác cấu hình, tích hợp và kết quả kiểm chứng vào [section3-integration.md](section3-integration.md).
- [x] Telescope migration do root áp dụng: `2026_10_11_191010_create_telescope_entries_table` ở batch 2, trạng thái `Ran`; dashboard local trả HTTP 200.
- [x] Bật local Gate watcher đã lọc arguments/message và View watcher chỉ lưu metadata/data-key names để màn hình Telescope có dữ liệu hữu ích mà không lưu giá trị view.

## Checklist yêu cầu

- [ ] Không để lỗi bị nuốt: mọi `catch` phải xử lý có chủ đích hoặc ném lại exception.
- [x] Để Laravel report exception tập trung; exception lỗi trạng thái đơn hàng được log ở warning level.
- [x] Render exception nghiệp vụ ở HTML cho web và JSON cho API/request mong đợi JSON.
- [ ] Production response không lộ stack trace, câu SQL, đường dẫn nội bộ hay chi tiết hạ tầng.
- [x] Lỗi nghiệp vụ trả status 409, mã/mô tả ổn định và request ID.
- [x] Gắn request/correlation ID vào response và log; đã xác minh qua HTTP health request.
- [x] Có daily channel; Slack là channel optional từ level Error, không nằm trong local default stack. Email chưa cấu hình vì chưa có recipient/mail transport.
- [ ] Có throttling/sample cho exception lặp lại nếu framework version hỗ trợ phù hợp.
- [x] Monolog redactor che các key/credential thường gặp và không serialize object tùy ý; test xác nhận các secret mẫu không lọt ra log.
- [x] Telescope route chỉ đăng ký ở local; route listing production không tìm thấy Telescope. Provider loại user identity/Auth tags; Gate entries bỏ arguments/message.
- [x] Có `TELESCOPE_ENABLED`; config chuẩn hóa giá trị bool/empty để local mặc định bật và testing/production tắt.

## Thiết kế đã triển khai

### Exception reporting và HTTP response

- Dùng Laravel 12 `withExceptions` đã được root tích hợp trong `bootstrap/app.php`; không tạo Handler thứ hai.
- `OrderCannotBeProcessedException` tự report warning với mã, order reference đã kiểm tra và request ID; không log exception message/trace hoặc tạo report trùng.
- Với lỗi nghiệp vụ, dùng exception có mã ổn định và HTTP status phù hợp (ví dụ không tìm thấy tài nguyên, dữ liệu không hợp lệ, trạng thái nghiệp vụ không cho phép). Response nên có `code`, `message` an toàn và `request_id`.
- Với lỗi không dự kiến: trả thông báo chung, status 500 và `request_id`; chỉ log nội bộ đầy đủ theo chính sách bảo mật.
- JSON detection dựa vào negotiation/request expectation của Laravel thay vì chỉ dựa vào tên route. Không thay response validation/auth mặc định nếu không cần.
- Không chuyển nguyên `$exception->getMessage()` thành nội dung client trong production; tránh để exception từ SQL/driver đưa lộ chi tiết.

### Request ID và log context

- `AssignRequestId` đã được root prepend vào global middleware: nhận ID hợp lệ từ header hoặc sinh UUID, ghi vào request attributes/log context và trả header `X-Request-ID`.
- Kiểm tra/giới hạn độ dài và ký tự của ID từ client để tránh log injection; không dùng ID từ client làm dữ liệu tin cậy.
- Global context chỉ thêm dữ liệu ít nhạy cảm như request ID, environment và phiên bản/commit nếu ứng dụng cung cấp. Không thêm toàn bộ headers, session hay request body.
- Chỉ ghi IP/UA khi có nhu cầu vận hành rõ ràng, tuân theo quy định dữ liệu; tránh log dữ liệu cá nhân mặc định.

### Bảo vệ log

- Tuyệt đối không ghi password, access/refresh token, cookie, `Authorization`, API key, webhook URL có secret, thông tin thẻ, hoặc payload chứa PII không cần thiết.
- Không log đầy đủ request headers/body, SQL bindings hay config dump. Nếu cần điều tra, chỉ ghi danh sách trường đã cho phép và đã loại bỏ/che dữ liệu nhạy cảm.
- Secret của Slack chỉ nằm trong biến môi trường, không commit giá trị thật. Dùng placeholder trong `.env.example`.
- Đặt retention/quyền đọc log phù hợp; không trả log hoặc stack trace về client.

### Channels và mức log

- `config/logging.php` có daily rotation 14 ngày và gắn redactor vào output channels. `stack` và `.env.example` đều đặt `LOG_STACK=daily`.
- Slack đọc `LOG_SLACK_WEBHOOK_URL`, mặc định từ level Error, không được thêm vào default stack; local log vẫn hoạt động khi webhook không có.
- Email channel chưa được cấu hình do chưa có recipient hoặc mail transport; order conflict hiện ghi vào local log ở warning level.

### Telescope

- Composer lock có dev-only `laravel/telescope` 5.25.0. `config/telescope.php` mặc định bật local, tắt ở môi trường khác. Gate watcher bật với arguments/message đã bỏ; View watcher bật và chỉ ghi tên/path/composer/data-key names, không ghi data values. Watchers có payload nhạy cảm còn lại vẫn opt-in.
- Provider che request parameters/headers phổ biến, bỏ user identity/Auth tags khỏi entries, chỉ ghi Telescope entries ở local và từ chối gate bên ngoài local.
- Đã kiểm tra dashboard local bằng GET: HTTP 200, HTML có marker Telescope. Trước GET bảng entries rỗng; truy vấn count sau GET chỉ thấy 2 entries loại `view`; không đọc nội dung entries. GET có thể đã tạo hai entries này, nên storage không hoàn toàn bất biến trong lượt kiểm tra.

## File triển khai và điểm tích hợp đang chờ

| File / vị trí | Mục đích | Ghi chú |
|---|---|---|
| `app/Exceptions/OrderCannotBeProcessedException.php` | HTTP 409, mã ổn định, safe HTML/JSON, warning report | Đã tạo |
| `app/Http/Middleware/AssignRequestId.php` | Validate/generate ID, log context, response header | Đã tạo và root tích hợp vào global middleware |
| `app/Logging/RedactSensitiveData.php` | Redact structured context, common inline credentials, Throwable | Đã tạo; best effort, caller vẫn không được log secret tự do |
| `app/Logging/AddSensitiveDataRedactor.php` | Gắn processor vào Monolog channels | Đã tạo và áp dụng cho output channels trong config |
| `app/Providers/TelescopeServiceProvider.php` | Gate, local filter, sensitive request hide list | Đã tạo và đăng ký local qua AppServiceProvider |
| `config/logging.php` | Daily channel/stack fallback, processor taps, Slack optional | Đã merge vào scaffold hiện hành |
| `config/telescope.php` | Local-only enablement, watcher policy, storage | Đã tạo; snippet đồng bộ ở [config-telescope.php.snippet](config-telescope.php.snippet) |
| `tests/Feature/ObservabilityTest.php` | Request ID, exception response/reporting, redaction, Telescope defaults | Test riêng theo ủy quyền; không sửa test của Section 5; vừa thêm assertion Gate/View watcher mặc định, chờ root chạy suite cuối |
| `bootstrap/app.php`, `AppServiceProvider.php` | Middleware/exception integration và Telescope registration | Root sở hữu và đã tích hợp; Section 3 không sửa |

## Dependencies và shared integration cần điều phối

- Không cần thêm dependency logger. `laravel/telescope` 5.25.0 dev-only đã có trong lockfile.
- PHP 8.3 và Docker runtime sẵn sàng; database dev là MySQL, test dùng SQLite memory.
- Không có Slack webhook hoặc admin email/transport trong cấu hình; mặc định không cần external logging service.
- Root giữ toàn bộ shared bootstrap/provider/env/Composer files; Section 3 chỉ sửa config thuộc phạm vi, source riêng và test riêng.

## Source hiện có

Các file độc lập và cấu hình được Section 3 sở hữu đã được tạo. Chi tiết hành vi, integration snippets và trạng thái kiểm chứng nằm trong [section3-integration.md](section3-integration.md).

## Kế hoạch kiểm chứng

- `vendor/bin/pint --test` trên 8 file Section 3: PASS.
- `ObservabilityTest` trước thay đổi View watcher chạy trong Docker với explicit `APP_ENV=testing`, `DB_CONNECTION=sqlite`, `DB_DATABASE=:memory:`, `TELESCOPE_ENABLED=false`: 5 tests / 28 assertions PASS; không chạm MySQL seed. Sau thay đổi, test thêm một assertion Gate/View watcher và root sẽ chạy suite cuối.
- `php artisan route:list --path=telescope` ở local hiển thị 44 Telescope routes; cùng lệnh ở production không tìm thấy Telescope routes.
- HTTP GET `/up` từ app container, gồm sau Compose restart: `HTTP/1.1 200 OK`, có `X-Request-ID`.
- Test development phát hiện config `TELESCOPE_ENABLED` rỗng và tên file daily rotation; cả config và fixture đã sửa, lượt cuối PASS. PHPUnit vẫn cảnh báo `phpunit.xml` line 20 có `<server>` không hợp schema; file thuộc Section 5, không sửa.
- `docker compose exec -T app php artisan migrate:status`: Telescope migration batch 2 `Ran`. Dashboard GET trả 200/marker Telescope. Storage count trước GET rỗng, sau GET có 2 `view` entries; chỉ đọc type/count, không đọc payload. GET có thể đã tạo entries nên được ghi nhận là side effect của kiểm tra.
- Root báo full suite trước thay đổi cuối: 60 tests / 200 assertions PASS và các luồng browser cart/checkout/signed order/locale/theme/Mailpit đã qua. Root sẽ chạy suite lần cuối sau thay đổi watcher/assertion.
- Không chạy migrations hoặc `telescope:install` từ Section 3. Chưa sửa file shared của root và workspace không có `.git` metadata.
