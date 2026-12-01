# Section 4 — TALL UI, catalog, cart và checkout

## Trạng thái

- [x] Đọc đầy đủ nội dung Laravel Framework Section 4 được cung cấp.
- [x] Ghi checklist, phụ thuộc dữ liệu và component contract để tích hợp Section 6.
- [x] Nhận và đọc `docs/coordination/contracts.md`; chốt field/relationship baseline với Section 1.
- [x] Hoàn thiện source UI/assets, homepage, settings, guest cart, checkout, signed order pages và notification theo contract hiện có.
- [x] Nhận `FOUNDATION_READY`; đối chiếu source với model/migrations, dependencies và route loader thật.
- [x] Coordinator đã nạp route fragment và đăng ký `SetLocale`; Section 4 không sửa các shared files.

## Checklist yêu cầu từ đề

- [x] Xây dựng storefront shell responsive theo TALL: Blade layout/components, Tailwind CSS tokens và Alpine thông qua Livewire.
- [x] Homepage hiển thị categories cùng products; navigation cuộn tới category đang chọn; product card mở thao tác thêm vào giỏ.
- [x] Settings dropdown lưu theme (`theme-light`, `theme-dark`, `auto`) và locale (`en`, `vi`, `ja`) trong session; đổi theme tức thì và tải lại sau khi đổi locale thành công.
- [x] Giỏ guest được định danh bằng session, tạo/reuse cart đang mở, thêm/cập nhật/xóa cart item, chỉnh quantity/notes và tính subtotal.
- [x] Checkout thu thập tên, số điện thoại, email, địa chỉ, coupon tùy chọn và notes; tạo Order gắn với Cart trong transaction.
- [x] Order complete và order confirmation dùng signed URL; confirmation hiển thị địa chỉ giao hàng, trạng thái, dòng sản phẩm và tổng tiền.
- [x] Implement event/listener và `OrderCreatedNotification` mail; Laravel auto-discovery đăng ký đúng một listener.
- [x] Xác nhận email checkout tới Mailpit sau khi đồng bộ effective mailer config của web server.
- [x] Thêm bản dịch giao diện tiếng Anh, Việt, Nhật cho storefront và auth/profile views hiện có.
- [x] Middleware `SetLocale` đọc locale từ session và giới hạn lựa chọn vào `en`, `vi`, `ja`; middleware đã được đăng ký trong web stack.
- [x] Không thêm ảnh/favicons bên thứ ba vào repository; remote product/cafe photos có CSS fallback nếu tải ảnh lỗi.

## Contract dữ liệu đã đối chiếu với Section 1

Section 4 không sở hữu model hoặc schema nền. Đã đọc `docs/coordination/contracts.md`; source bám theo các field/relations được thống nhất:

| Entity | Field/quan hệ tối thiểu UI cần | Lưu ý cần chốt |
|---|---|---|
| `Category` | `id`, unique `name`, nullable `description`, `products()` | Ordered by name on homepage; no dedicated sort field. |
| `Product` | `id`, `category_id` nullable, `name`, `description`, decimal `price` cast float, `currency`, `display_image_url`, `category()` | Currency defaults to `VNĐ`; `formatted_price` and `getFormattedTotalAmount()` are part of the model contract. |
| `Cart` | `id`, indexed guest/session `user_id`, `items()`, `order()` | No users FK; accessors `currency`, `total_amount`, `formatted_total_amount`; open cart selected by missing order. |
| `CartItem` | `cart_id`, `product_id`, `quantity`, nullable `notes`, `product()` | Unique `(cart_id, product_id)`, minimum quantity 1, cascade on cart/product deletion. |
| `Order` | `cart_id`, `code`, contact/address fields, nullable coupon/notes, `status` default `pending`, `cart()` | One order per cart; both tutorial spelling and corrected signed confirmation URL helpers exist; status displayed in complete/invoice pages. |

Section 1 contract xác nhận SQLite support for tests, route model binding, Product formatters, signed order path helpers, and a repeatable ProductSeeder. CartService avoids using the CartFactory's random user id and scopes carts by the current session identifier.

## Service, Livewire và route contract dự kiến

- `UserService::getUserIdFromSession(): string`: bảo đảm guest có một session ID ổn định; không phụ thuộc user authentication.
- `CartService`: `getCart()`, `getCartItem(productId)`, `addCartItem(data)`, `removeCartItem(productId)`; mọi thao tác giới hạn vào cart của guest hiện tại.
- Livewire event `USER_SELECT_PRODUCT_EVENT` nhận `product_id`; `CART_UPDATED_EVENT` làm mới cart bar. Browser events: `display-offcanvas`, `close-offcanvas`, `theme-changed`.
- Page route fragment đã tạo: `GET /` (`homepage`), `GET /checkout` (`checkout.index`), `POST /checkout` (`checkout.store`), `GET /checkout/{order}` (`checkout.show`), `GET /order-complete/{order}` (`orders.complete`). Các order route dùng signed middleware và controller signature check.
- Checkout phải từ chối giỏ rỗng, validate input ở server, tạo order trong transaction và chỉ phát notification sau khi DB commit thành công.

## Component contract dùng chung cho Section 6

Section 4 sẽ cung cấp một layout storefront tái sử dụng; Section 6 có thể render auth/profile/2FA/token screens trong phần nội dung mà không sửa header hoặc layout gốc.

- Layout dùng: `<x-user-layout title="Page title"> ... </x-user-layout>`; `title` là tùy chọn, có default thương hiệu.
- Named slot `navigation` là tùy chọn cho category nav hoặc navigation riêng của trang. Named slot `components` là tùy chọn để mount Livewire overlays/persistent page widgets.
- Default slot chứa nội dung page trong container responsive; dùng design tokens `surface`, `on-surface`, `primary`, `background` để phù hợp cả sáng/tối.
- Shared form components dự kiến: `<x-text-input>`, `<x-checkbox>`, `<x-select>`, `<x-button>`, `<x-panel>`, `<x-icon>`; support `name`, label, `old()` values, validation errors và forwarded attributes. Section 6 được tự tạo form-specific components nếu cần mà không ghi đè component chung.
- Components được cung cấp cho Section 6: `<x-secondary-button>`, `<x-danger-button>` và `<x-modal id="..." max-width="...">`. Modal nhận slot `title`, `content` (hoặc default slot), `footer`; nghe `open-modal`/`close-modal` với detail string, `{id: ...}` hoặc `{name: ...}`, đóng bằng Escape/backdrop và áp dụng body scroll lock.
- `<x-panel>` nhận `header` / `sub-header` props hoặc named slots `heading` / `subheading`, tùy chọn `icon` / `action`, đồng thời vẫn hỗ trợ slot nội dung trơn. `<x-icon icon="info" />` có kích thước mặc định, forwarded attributes và icon fallback.
- `<x-checkbox>` hỗ trợ `name`, `label`, `value`, `checked`, forwarded HTML attributes và `wire:model`/`wire:model.live`; tự sinh ID nếu chỉ bind Livewire mà không truyền `name`.
- Shared header cung cấp logo/settings/cart cùng account menu: guest có login/register; user đã đăng nhập có profile, API tokens và logout. Các trang auth/profile dùng `x-user-layout` và slot mặc định; profile form/sidebar không thuộc Section 4.
- Layout contract đã được hiện thực trong `resources/views/components/user-layout.blade.php`: props `title`/`wide`, default slot cho nội dung, optional `navigation` và `components` slots.

## File Section 4 sở hữu

| Khu vực | File dự kiến |
|---|---|
| Storefront views | `resources/views/components/{base-layout,user-layout,logo,navigation,product-card,product-grids,button,secondary-button,danger-button,panel,text-input,checkbox,select,icon,modal,offcanvas}.blade.php`; `resources/views/homepage.blade.php`; `resources/views/checkout/{index,show}.blade.php`; `resources/views/orders/complete.blade.php`; `resources/views/livewire/setting-dropdown.blade.php`; `resources/views/livewire/checkout/{add-cart-item-popup,cart-bar}.blade.php` |
| Assets/translations | `resources/css/app.css`, `resources/css/themes/{light,dark}.scss`, `resources/js/theme.js`, `resources/js/app.js`, `public/site.webmanifest`, `lang/{en,vi,ja}.json` |
| Storefront behavior | `app/Services/{UserService,CartService}.php`, `app/Http/Controllers/{HomepageController,CheckoutController,OrderCompleteController}.php`, `app/Http/Middleware/SetLocale.php`, `app/Livewire/SettingDropdown.php`, `app/Livewire/Checkout/{AddCartItemPopup,CartBar}.php`, `app/Events/{BrowserEvent,LivewireEvent,OrderCreated}.php`, `app/Listeners/OrderCreatedListener.php`, `app/Notifications/OrderCreatedNotification.php` |
| Route integration | `routes/sections/storefront.php`; shared integration vào `routes/web.php` do điều phối viên quyết định |

Dependencies được xác nhận trong lock/manifests: Livewire 3.8.10, Tailwind CSS v4 + `@tailwindcss/vite`, Laravel Vite plugin 2, `flag-icons` và Sass. Livewire 3 cung cấp Alpine runtime; không import thêm Alpine lần hai.

## File đã được tạo trước khi nhận điều phối

Lúc đầu workspace chưa có source app, nên trước khi nhận hướng dẫn phối hợp tôi đã tạo một Laravel scaffold thủ công. Điều phối viên yêu cầu ghi lại; sau đó Section 1 đã tạo scaffold Laravel 12.12.2 chính thức và thay thế/reconcile file nền này. Danh sách dưới đây là lịch sử tạo, không yêu cầu Section 1 xử lý lại.

- Shared manifests/config cần Section 1 nhận diện hoặc thay thế: `composer.json`, `package.json`, `.env.example`, `.gitignore`, `vite.config.js`, `bootstrap/app.php`, `bootstrap/providers.php`, `artisan`, `public/index.php`, `routes/console.php`.
- Foundation/config files tạo thêm: `app/Providers/AppServiceProvider.php`, `config/app.php`, `config/cache.php`, `config/database.php`, `config/filesystems.php`, `config/logging.php`, `config/mail.php`, `config/queue.php`, `config/session.php`, `config/view.php`.
- Tại thời điểm ghi note ban đầu chưa có model, migration, factory, seeder, `routes/web.php`, controller, Livewire, storefront view, CSS/JS hoặc translation files.
- Runtime host không có `php` hay `composer`; không cài dependencies, chạy artisan, migrate hoặc verify app.

Section 4 không chỉnh shared scaffold/manifests trong giai đoạn này.

## Tiến độ source sau khi được cho phép chuẩn bị

- Source UI, assets, translations, guest cart, checkout, signed order pages, mail notification và route fragment đã sẵn sàng theo contract hiện có.
- Source dùng contract Laravel 12.12.2 và đã được đối chiếu với models, migrations, CartFactory/ProductSeeder và route fragments. `CartService` khóa hàng cart đang mở khi tìm cart trong transaction checkout để tuần tự hóa các lần submit đồng thời.
- Account menu trong `x-user-layout` dẫn tới Fortify login/register/logout routes và Section 6 `profile.edit`/`apiTokens.index`; icon user được thêm vào `x-icon`.
- Tailwind scan được giới hạn bằng `@import 'tailwindcss' source(none)` cùng source rõ ràng cho pagination views, Blade và JS; đã bỏ quét compiled views trong storage.

## Kiểm chứng runtime và kết quả cuối

- `docker compose ps -a`: app, MySQL 8.4 và Mailpit đang chạy; MySQL/Mailpit healthy. Node là one-shot `npm ci` + build service và đã `Exited (0)`; Vite dev server nằm trong profile `dev`.
- `docker compose exec -T app php artisan migrate:status`: toàn bộ scaffold, Sanctum và storefront migrations đều `Ran`.
- `docker compose exec -T app php artisan route:list --path=checkout` và `--path=order-complete`: route index/store, signed confirmation và signed completion được đăng ký. Plain `route:list` xác nhận Fortify login/register/logout cùng profile/API-token routes; `--except-vendor` sẽ ẩn route do Fortify cung cấp.
- `docker compose exec -T app php artisan event:list`: `OrderCreated` chỉ có một listener, `OrderCreatedListener@handle`, được Laravel auto-discover.
- `docker compose exec -T app php artisan view:cache`: Blade templates compile thành công sau cập nhật account menu. PHP lint của 14 file Section 4 services/controllers/middleware/Livewire/events/listener/notification đều không có lỗi cú pháp.
- `docker compose run --rm node npm run build`: Vite build thành công theo Compose mới; bản build mới nhất hoàn tất khoảng 6 giây.
- `lang/en.json`, `lang/vi.json`, `lang/ja.json` đều parse thành công.
- Coordinator xác nhận bộ test cuối cùng pass: 60 tests, 200 assertions; SQLite memory isolation bảo vệ MySQL dev data.
- Browser review xác nhận homepage, guest account menu, cart, locale/theme, checkout và signed order completion hoạt động. Flow đã đặt 2 Cappuccino với subtotal `70,000 VNĐ`; order được tạo và cart cũ đóng lại.
- Mailpit nhận được order notification sau khi coordinator đồng bộ effective mailer config của web server. `OrderCreatedListener` vẫn chỉ được auto-discover một lần.
- CSS/JS production assets được serve từ `/build`; browser review xác nhận dark-mode logo, muted text và category links có đủ tương phản.
