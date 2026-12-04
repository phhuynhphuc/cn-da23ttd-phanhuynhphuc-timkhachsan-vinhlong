# Cài đặt VinhLongStay

Chạy các lệnh từ thư mục gốc repository. Dùng PHP 8.1+ có `pdo_mysql`, `mbstring`; cấu hình kết nối trong `config/local.php` theo `config/local.example.php`.

## Database mới

1. Khởi động MySQL/MariaDB và mở phpMyAdmin.
2. Nhập lần lượt `database/schema.sql`, `database/seed.sql`. Hai tệp dùng database `vinhlong_hotel`; nếu dùng tên khác, điều chỉnh `CREATE DATABASE`/`USE` và cấu hình trước khi nhập.
3. Kiểm tra và nhập nguồn ảnh, điểm Google cho các hồ sơ seed:

   ```powershell
   php setup/import_hotel_media.php --dry-run
   php setup/import_hotel_media.php
   php setup/import_hotel_supplement.php --dry-run
   php setup/import_hotel_supplement.php
   ```

4. Nhập lần lượt các tệp SQL bổ sung trong `database/migrations/`:
   - `20261121_import_maps_profiles.sql`
   - `20261121_import_bentre_hotels.sql`
   - `20261121_anbinh_nearby_stays.sql`
5. Chạy `php -S localhost:8000 -t public` và mở <http://localhost:8000>.

Các ảnh tương ứng phải có trong `public/assets/`. Danh sách tìm kiếm chỉ hiển thị cơ sở đáp ứng tiêu chí dữ liệu; import schema/seed đơn thuần chưa có đủ điểm Google cho danh sách này.

## Database đã có dữ liệu

Sao lưu trước khi nâng cấp. Đối chiếu các cột đã tồn tại rồi áp dụng migration phù hợp; không chạy toàn bộ migration theo thứ tự lên database hiện có. Một số migration lịch sử không chạy lặp được. Đặc biệt `20261203_soft_delete_users.sql` bổ sung cột `da_xoa_luc` trước khi dùng tính năng xóa tài khoản; schema cài mới đã có cột này.

## Các công cụ còn lại

- `check_recovery.php`: kiểm tra cấu hình gửi mã khôi phục.
- `import_maps_profiles.py`, `import_anbinh_profiles.py`, `build_bentre_migration.py`: tái tạo SQL từ các hồ sơ đối chiếu được giữ trong `database/`; không cần chạy lại để khởi động ứng dụng.
- Xem [hướng dẫn kỹ thuật](../docs/technical-guide.md) về dữ liệu, nguồn ảnh, thuật toán và cấu hình AI/email/SMS.

## Triển khai

Dùng `public/` làm document root; giữ `app/`, `config/`, `database/` ngoài vùng được truy cập trực tiếp. Thiết lập database, HTTPS và thông tin đăng nhập riêng trên hosting. Chatbox không tương thích với giới hạn hiện tại của InfinityFree; bản local vẫn có mã và kiểm thử tư vấn.
