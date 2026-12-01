# CoffeeShop — Laravel Lab

Các commit được tách theo chức năng từ bản lab hoàn thiện. Xem [nội dung từng section](docs/SECTIONS.md).

## Chạy bằng Docker

```powershell
docker compose up -d --build
docker compose exec app php artisan db:seed
```

Mở http://localhost:8000. MySQL giữ dữ liệu trong volume; Mailpit ở http://localhost:8025.
Seeder tạo 1.000 danh mục và 12 sản phẩm. Dependencies dùng chung đã được khóa phiên bản từ Section1.
Giao diện cửa hàng có từ Section4, bộ test có từ Section5, chức năng tài khoản đầy đủ có từ Section6.
