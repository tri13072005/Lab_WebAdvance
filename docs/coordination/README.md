# Điều phối CoffeeShop — Section1–6

Người dùng đã giao chat **Agent Điều Phối** điều phối sáu chat thực hiện bài thực hành trên cùng workspace. Không tự khởi tạo thêm dự án trong từng section.

## Phạm vi và quyền sửa file

| Chat | Phạm vi | File sở hữu |
| --- | --- | --- |
| Section1 | Laravel nền, Docker, database, Query Builder | Scaffold, môi trường, `app/Models/**`, database nền, manifests trong giai đoạn khởi tạo |
| Section2 | REST API, phân trang/sort, Scramble | API controllers/requests/resources, `routes/sections/api.php` |
| Section3 | Exception, logging, Telescope | Exception/reporting helpers, Telescope provider; config sau khi bàn giao |
| Section4 | TALL UI, catalog/cart/checkout, locale/theme | Storefront views/assets/Livewire, cart/checkout services, notification, `routes/sections/storefront.php` |
| Section5 | Unit/feature/integration tests | `tests/**`, `phpunit.xml` sau khi nền sẵn sàng |
| Section6 | Fortify/Sanctum, profile, 2FA, tokens | Auth actions/Livewire/views, security migrations riêng, `routes/sections/security.php` |
| Agent Điều Phối | Contract, xử lý phụ thuộc, tích hợp | Note điều phối; shared config/routes/manifests sau khi Section1 bàn giao |

## Thứ tự triển khai

1. Section1 tạo scaffold thật, runtime và contract model. Các section khác chuẩn bị checklist/interfaces trong note của mình.
2. Section1 ghi `FOUNDATION_READY` trong `section1.md` và công bố `contracts.md`, gồm phiên bản và lệnh chạy.
3. Điều phối bàn giao quyền file dùng chung. Section2/3/4/6 triển khai trên nền thống nhất, không ghi đè file nhau.
4. Section5 chạy bộ test sau khi nghiệp vụ sẵn sàng; bug chuyển về chủ sở hữu bằng điều phối.
5. Điều phối kiểm tra kết quả tích hợp và ghi rõ giới hạn chưa kiểm chứng.

## Quy ước

- Mỗi chat cập nhật `sectionN.md`: trạng thái, yêu cầu/checklist, file sửa, interface cần, lệnh đã chạy và kết quả thật.
- Không xóa/reset code chat khác. Thay đổi model/schema chuyển qua Section1.
- Shared files (`composer.json`, lockfiles, `package.json`, `bootstrap/app.php`, `bootstrap/providers.php`, routes chính, `.env`) có một người ghi tại một thời điểm.
- Nhu cầu dependency và snippet tích hợp ghi trong note trước khi điều phối phân quyền.
- Không chạy `migrate:fresh` lên database đang có dữ liệu người dùng; database kiểm thử phải tách riêng.
- Không gửi tin sang chat khác nếu chưa có ủy quyền trực tiếp của người dùng; điều phối đọc note và chuyển yêu cầu.
- Không nhận xét “test pass” nếu chưa thực thi. Ghi blocker cụ thể khi cần quyền môi trường hoặc tải dependency.

## Trạng thái khởi động

Đã gửi phân công tới cả sáu chat. Section1 phụ trách khởi tạo duy nhất; Section4 đã được yêu cầu dừng tạo scaffold riêng.

Đã nhận note chuẩn bị của Section2–6 và chuyển sang triển khai source riêng song song. Không cần đợi Composer để viết file độc lập; kiểm chứng runtime và tích hợp vẫn phụ thuộc nền Section1. Stack định hướng Laravel 12 / Livewire 3 / Tailwind 4, phiên bản cuối cùng do Section1 ghi trong `contracts.md`.

Section1 đã được yêu cầu nhận toàn bộ dependency chung, User traits/schema bảo mật và seeder 1.000 categories. Section4 đã nhận yêu cầu cung cấp modal, secondary/danger buttons và các primitive cho Section6. API resource routes sẽ phối hợp với Sanctum khi tích hợp bảo mật. Section5 viết test theo hành vi thực tế, chỉ báo pass sau khi chạy.

Mốc cuối: các section đã được tích hợp. Điều phối chạy suite đạt 63 tests / 208 assertions, Pint đạt 111 file PHP, production frontend build thành công. Docker app/MySQL/Mailpit đang chạy. Kết quả và hướng dẫn bàn giao chính thức nằm ở `docs/HANDOFF.md`; các note section ghi cả lịch sử của từng mốc.
