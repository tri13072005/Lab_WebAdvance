# Section 5 — Kiểm thử

## Trạng thái

Đã hoàn thiện test source cho model, service, checkout, API, observability, auth/2FA và Sanctum token isolation. Toàn suite hiện pass trong Docker khi gọi với SQLite in-memory. Chỉ sửa `tests/**`, `phpunit.xml` và note Section 5; không sửa implementation.

## Phạm vi và quyền sở hữu

- Section 5 sở hữu `tests/**` và `phpunit.xml`.
- Test model cần model, migration và factory do Section 1 cung cấp.
- Test service, checkout và notification cần contract từ Section 4.
- Test tích hợp auth/API cần route, middleware và hành vi xác thực từ Section 6. Chỉ chốt case sau khi có contract thực tế; không tự giả định tên endpoint hoặc loại credential.
- Nếu phát hiện lỗi trong mã thuộc section khác, ghi lỗi và bằng chứng ở đây; không sửa hoặc ghi đè mã đó.

## Ma trận kiểm thử

| Nhóm | Hành vi cần xác nhận | File test dự kiến | Phụ thuộc contract |
|---|---|---|---|
| Category model | Category tải được collection `products`; factory tạo đúng ba product liên quan. | `tests/Unit/Models/CategoryModelTest.php` | `Category::products()`, `CategoryFactory`, `ProductFactory` |
| Product model | Product tải được category; `formatted_price` bằng `number_format(price) + currency`; `getFormattedTotalAmount(quantity)` tính và format đúng tổng. | `tests/Unit/Models/ProductModelTest.php` | `Product::category()`, `price`, `currency`, `formatted_price`, `getFormattedTotalAmount()`, factories |
| Cart model | Cart có các `items`; quan hệ `order` trả về Order; currency dùng `Product::DEFAULT_CURRENCY`; `total_amount` bằng tổng `product.price * item.quantity`; `formatted_total_amount` format tổng và currency. | `tests/Unit/Models/CartModelTest.php` | `Cart::items()`, `Cart::order()`, các accessor, factories |
| CartItem model | CartItem tải được `cart` và `product`. | `tests/Unit/Models/CartItemModelTest.php` | `CartItem::cart()`, `CartItem::product()`, factories |
| Order model/confirmation | Order tải được cart; đường dẫn xác nhận hợp lệ trả 200 và URL không ký bị từ chối. | `tests/Unit/Models/OrderModelTest.php`, `tests/Feature/Orders/OrderConfirmationTest.php` | `Order::cart()`, signed `checkout.show` route |
| UserService | Đọc `user_id` từ session; giữ nguyên user id khi session id được regenerate; sau session flush tạo/lấy user id mới. | `tests/Unit/Services/UserServiceTest.php` | `UserService::getUserIdFromSession()`, khóa session `user_id` |
| CartService | `getCart()` trả Cart có user id hiện tại; giữ cùng cart trong các lần gọi; tạo cart mới nếu cart hiện tại đã có order; tìm CartItem theo product id; xóa item trả true rồi false khi không còn; thêm item lưu product id, quantity và notes. | `tests/Unit/Services/CartServiceTest.php` | `getCart()`, `getCartItem(productId)`, `removeCartItem(productId)`, `addCartItem(data)`, session user id, factories |
| Checkout notification | Submit checkout tạo order và gửi `OrderCreatedNotification` qua on-demand mail route tới email trong order. Fake notification; không gửi email thật. | `tests/Feature/Notifications/OrderCreatedNotificationTest.php` | `checkout.store`, order persistence, `OrderCreatedNotification`, email channel/routing |
| Checkout page | Trang checkout trả 200; hiển thị tên product và formatted total từng cart item thuộc session hiện tại. | `tests/Feature/Controllers/CheckoutControllerTest.php` | `checkout.index`, cart session/service, view data, product formatting |
| Checkout validation | POST không có dữ liệu trả validation errors cho `full_name`, `phone_number`, `email`, `shipping_address`. | `tests/Feature/Controllers/CheckoutControllerTest.php` | `checkout.store`, quy tắc validation |
| Checkout order creation | POST dữ liệu hợp lệ tạo Order với các trường liên hệ/địa chỉ, liên kết đúng cart; redirect tới signed route `orders.complete` với order id. | `tests/Feature/Controllers/CheckoutControllerTest.php` | `checkout.store`, Order schema/factory, `orders.complete` signed route |
| API integration | CRUD/search/pagination/sort/eager-loading và exact ability authorization cho categories/products. | `tests/Feature/Api/{CategoryApiTest,ProductApiTest}.php` | Section 2 API response/resource/ability contract |
| Auth and token isolation | Guest route gates; Sanctum bearer token resolves only its owner; token manager only lists own tokens, limits abilities, returns plaintext once, and denies foreign-token manage/update/delete. | `tests/Feature/Security/{ProtectedRoutesTest,ApiTokenIsolationTest}.php` | Fortify/Sanctum routes, `User` traits and token table |
| Two-factor/login workflows | Valid credentials stop at 2FA challenge; one-time recovery code completes login; Fortify registration, throttling, reset, verification and code confirmation. | `tests/Feature/Security/{TwoFactorRecoveryLoginTest,FortifyWorkflowTest}.php` | Fortify feature config, session challenge and encrypted 2FA columns |
| Observability integration | Request ID propagation, safe exception rendering/logging, redaction, Telescope watchers disabled in tests. | `tests/Feature/ObservabilityTest.php` | Section 3 middleware/exception/logging/Telescope setup |

### Điều chỉnh so với ví dụ trong tài liệu

Ví dụ `OrderCreatedNotificationTest` gọi route checkout và kiểm tra notification gửi on-demand, nên đây là kiểm thử tích hợp HTTP/database/notification. Dự kiến đặt dưới `tests/Feature/Notifications/` thay vì `tests/Unit/Notifications/` để phân loại đúng phạm vi. Sẽ giữ hành vi được yêu cầu trong tài liệu.

Ví dụ có một số kiểm tra ngẫu nhiên (quantity/call count/item ngẫu nhiên) và một assertion so sánh `cart->user_id` với chính nó. Khi viết test sẽ dùng input cố định, chọn item theo id/product id xác định và so sánh với user id mong đợi để kết quả ổn định, có ý nghĩa.

## Test environment dự kiến

- PHPUnit đặt `APP_ENV`, `APP_KEY`, SQLite in-memory, DB_URL rỗng và các driver array bằng cả `<env force="true">` và `<server force="true">`.
- `tests/TestCase.php` ép test env trước khi boot app, ghi đè config database/cache/mail/queue/session sau boot để không phụ thuộc Compose env hoặc cached config, rồi từ chối database test nếu không phải SQLite `:memory:` trước khi Laravel database traits chạy.
- `tests/Support/CoffeeFixtures.php` tạo category/product/cart item với description ngắn và input ổn định để model tests không phụ thuộc dữ liệu Faker dài/ngẫu nhiên.
- Session dùng array driver hoặc session test helper; không phụ thuộc cookie/session của lần chạy trước.
- Signed route test cần `APP_KEY` test hợp lệ và route name/parameter đúng contract.
- Notification dùng `Notification::fake()`; không cần mail server hoặc gửi thông báo bên ngoài.
- Model test dùng factories deterministic khi giá trị cần assert; không gọi mạng hay third-party service.
- Lệnh kiểm chứng an toàn đã chạy: `docker compose exec -T -e APP_ENV=testing -e DB_CONNECTION=sqlite -e DB_DATABASE=:memory: -e DB_URL= app php artisan test`.

## Source đã tạo

- `phpunit.xml`: Unit/Feature suites, biến môi trường test có force, SQLite in-memory, session/cache/mail array, key dùng riêng cho test signed URL.
- `tests/TestCase.php`: base Laravel test case, áp test config trước database traits và guard chống database thật.
- `tests/Support/CoffeeFixtures.php`: fixture deterministic cho Category/Product/Cart/CartItem.
- `tests/Unit/Support/DatabaseIsolationGuardTest.php`: verifies the guard rejects a persistent database configuration before any database test trait runs.
- `tests/Unit/Models/{CategoryModelTest,ProductModelTest,CartModelTest,CartItemModelTest,OrderModelTest}.php`.
- `tests/Unit/Services/{UserServiceTest,CartServiceTest}.php`.
- `tests/Feature/Controllers/CheckoutControllerTest.php`.
- `tests/Feature/Notifications/OrderCreatedNotificationTest.php`: dùng `DatabaseMigrations` để không giữ outer transaction khi notification có thể được dispatch sau commit.
- `tests/Feature/Orders/OrderConfirmationTest.php`: signed confirmation route là behavior HTTP, nên đặt ở Feature suite.
- Security, API, observability tests cũng đã có mặt trong shared `tests/**`; các route/component tests đều chạy trong suite cuối.

Test checkout dùng quantity thực của item (không hard-code 5); fixtures cố định và không chọn item ngẫu nhiên.

`php artisan event:list` xác nhận `App\Events\OrderCreated` có đúng một listener đăng ký là `OrderCreatedListener@handle`; không cần thêm listener registration trùng.

## Contract đã đối chiếu

- Model names, relations, schema, casts, guest cart session key, order fields, and SQLite support match `docs/coordination/contracts.md` and the implementations on disk.
- The documented spelling `getCheckoutConfirmtionPath()` is available as an alias; confirmation uses signed `checkout.show`, completion uses signed `orders.complete`.
- Checkout validation and empty-cart rejection are covered; mail notification is asserted after the committed order is created.
- Section 2 API resources enforce exact token abilities; Section 6 Fortify/Sanctum route, 2FA and token manager behaviors are covered by Feature tests.

## Kiểm chứng và lỗi đã xử lý

- Lần chạy cuối: `docker compose exec -T -e APP_ENV=testing -e DB_CONNECTION=sqlite -e DB_DATABASE=:memory: -e DB_URL= app php artisan test --compact` — **63 passed, 207 assertions**, exit code 0 (11.29 giây). Chạy không compact ngay trước đó cũng pass 63/207.
- Một lần compact ngay sau khi thêm test guard trả exit code 1 sau 46 dấu chấm nhưng không in failure detail; lần chạy suite đầy đủ và compact lặp lại đều pass 63/207, không tái hiện.
- PHPUnit XML không còn cảnh báo schema sau khi đặt các biến `<server>` bên trong `<php>`.
- Trước khi isolation được khóa, một lần chạy `php artisan test` đã dùng Compose MySQL; ProductModelTest output ghi rõ `Connection: mysql`, và `RefreshDatabase` có thể reset DB phát triển. Điều phối viên đã được cảnh báo để khôi phục catalog. Không có lệnh test cuối cùng nào ghi vào MySQL; các lần sau dùng SQLite in-memory và guard.
- Lỗi factory đã quan sát: `CategoryFactory` dùng `fake()->paragraph()` cho description vượt giới hạn cột, gây `SQLSTATE[22001] ... Data too long ... categories.description`. Unit/checkout fixtures được làm deterministic bằng `CoffeeFixtures`; factory implementation vẫn thuộc Section 1 và chưa bị sửa.
- Lỗi test Section 6 được sửa ở test source: password broker session status là chuỗi đã dịch (`trans(Password::RESET_LINK_SENT)`), không phải key `passwords.sent`.
- Ban đầu route checkout chưa tích hợp và notification assertion đọc sai dạng mail route; sau khi route đã tích hợp và assertion dùng email key trong notifiable routes, cả hai test pass.
- Observability log test từng thiếu file ở lần chạy đầu dưới cấu hình sai; pass trong lần suite cuối với testing environment chuẩn.

## Bàn giao

- Section 5 source is complete; no test or configuration edits are pending from this section.
- Latest Section 5 full run passed 63 tests / 207 assertions with explicit SQLite in-memory variables. PHPUnit XML emitted no schema warning; the guard regression test confirms a persistent database configuration is rejected.
- Điều phối viên báo tích hợp cuối đã pass 60 tests / 200 assertions, browser cart/checkout/signed order đã xác minh, và mail tới Mailpit. Điều phối viên sở hữu formatting/bootstrap cache cleanup cùng suite cuối sau khi dừng thay đổi source.
- Một lần chạy ban đầu trước isolation dùng Compose MySQL và `RefreshDatabase` có thể đã reset catalog phát triển; điều phối viên được báo để seed lại. Browser verification sau đó cho thấy ứng dụng tích hợp đang chạy.
- Vấn đề `CategoryFactory` description có thể vượt giới hạn cột đã được ghi cho Section 1; tests dùng fixtures xác định nên suite không flake.
