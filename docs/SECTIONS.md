# Nội dung commit Section1–6

Lịch sử Git này được tách theo chức năng từ bản bài lab CoffeeShop đã hoàn thiện. Ngày commit là ngày tạo lịch sử Git, không phải ngày thực hiện từng phần trước đây.

| Commit | Nội dung chính | File nên đọc |
| --- | --- | --- |
| Section1 | Nền Laravel/Docker; schema, model, quan hệ, factory, seeder 1.000 danh mục/12 món; Query Builder | `compose.yaml`, `app/Models/`, `database/`, `app/Console/Commands/QueryBuilderPlayground.php` |
| Section2 | REST CRUD danh mục/sản phẩm; validation, tìm kiếm, phân trang, sắp xếp giá, OpenAPI | `routes/sections/api.php`, `app/Http/Controllers/Api/`, `app/Http/Requests/Api/`, `app/Http/Resources/`, `config/scramble.php` |
| Section3 | Xử lý exception, request ID, logging có che thông tin nhạy cảm, Telescope local | `app/Exceptions/`, `app/Logging/`, `app/Http/Middleware/AssignRequestId.php`, `config/logging.php`, `config/telescope.php` |
| Section4 | Giao diện Blade/Livewire/Tailwind; giỏ hàng, checkout, email xác nhận, theme và Anh/Việt/Nhật | `resources/`, `lang/`, `app/Livewire/Checkout/`, `app/Services/`, `app/Http/Controllers/CheckoutController.php` |
| Section5 | Unit/feature tests cho model, service, API, checkout, notification và logging; SQLite trong bộ nhớ | `tests/`, `phpunit.xml` |
| Section6 | Fortify đăng ký/đăng nhập, reset mật khẩu, xác minh email, hồ sơ, 2FA; quản lý Sanctum token và kiểm thử bảo mật | `app/Actions/Fortify/`, `app/Providers/FortifyServiceProvider.php`, `app/Livewire/ApiTokenManager.php`, `tests/Feature/Security/` |

## File dùng chung và phụ thuộc

- Section1 chứa manifests/lockfiles của toàn bộ dependency dùng chung để các phần sau dùng cùng phiên bản. Schema users đã dự phòng cột 2FA; chức năng 2FA được tích hợp ở Section6.
- Section2 cần Sanctum cho các API có bảo vệ, nên chứa migration token và trait `HasApiTokens` của User. Giao diện tạo/quản lý token nằm trong Section6.
- Bootstrap, provider và route được đăng ký theo section có mã triển khai tương ứng. Nhóm liên kết tài khoản được thêm vào layout ở Section6.
- Section5 chỉ chứa tests cho phần đã có ở Section1–4 và API. Tests cho đăng nhập, 2FA và token manager được thêm cùng Section6.
- Tài liệu bàn giao và ghi chú tích hợp cuối nằm trong Section6. Các ghi chú điều phối có thể mô tả các mốc cũ; dùng `docs/HANDOFF.md` cho kết quả cuối.

## Cách xem trên GitHub hoặc terminal

Trên GitHub, mở danh sách **Commits**, chọn commit có tên Section muốn xem. Tab thay đổi cho biết các file và dòng mã được thêm/sửa trong phần đó; nội dung commit giải thích mục đích.

```powershell
git log --reverse --oneline
git show --stat <ma-commit>
git show <ma-commit>
```

Sau khi clone bản cuối, chạy theo README và HANDOFF. Mỗi mốc cũ thể hiện phần chức năng đã được đưa vào lúc đó; chức năng tài khoản đầy đủ chỉ có sau Section6. Khi chuyển giữa các mốc, nên dùng môi trường và database thực hành riêng.
