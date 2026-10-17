# Hệ thống hỗ trợ tìm kiếm và gợi ý khách sạn tỉnh Vĩnh Long

> Đồ án chuyên ngành CNTT — DA23TTD

## Thông tin sinh viên

- **Sinh viên:** Phan Huỳnh Phúc
- **MSSV:** 110123159
- **Lớp:** DA23TTD
- **Giảng viên hướng dẫn:** Võ Thành C
- **Email liên hệ:** Cập nhật email sinh viên trước khi công khai repository
- **Điện thoại:** Cập nhật số điện thoại sinh viên trước khi công khai repository

## Giới thiệu

Ứng dụng web hỗ trợ người dùng tìm kiếm và khám phá khách sạn, homestay, resort, nhà nghỉ trên địa bàn tỉnh Vĩnh Long. Hệ thống cung cấp bộ lọc theo từ khóa, khu vực, loại hình, khoảng giá và tiện ích; hiển thị thông tin chi tiết, bản đồ và đánh giá; đồng thời gợi ý các cơ sở tương tự bằng Content-Based Filtering.

Đồ án tập trung vào **hỗ trợ tìm kiếm và gợi ý**. Hệ thống không xử lý đặt phòng hoặc thanh toán.

## Chức năng

### Người dùng

- Tìm kiếm theo tên, địa chỉ và khu vực.
- Lọc theo khu vực, loại hình lưu trú, giá và tiện ích.
- Sắp xếp kết quả, xem phân trang.
- Xem hồ sơ cơ sở lưu trú, ảnh, tiện ích, liên hệ và đánh giá.
- Xem vị trí trên bản đồ Leaflet/OpenStreetMap.
- Nhận gợi ý tương tự dựa trên khu vực, loại hình và mức giá.
- Đăng ký, đăng nhập và gửi đánh giá.

### Quản trị viên

- Quản lý cơ sở lưu trú và trạng thái hiển thị.
- Quản lý người dùng.
- Kiểm duyệt đánh giá.
- Xem số liệu tổng quan.

## Công nghệ

- PHP 8.1+ và PDO
- MySQL/MariaDB (XAMPP)
- Bootstrap 5, Bootstrap Icons
- Leaflet.js và OpenStreetMap
- HTML, CSS, JavaScript

## Cài đặt và chạy cục bộ

### Yêu cầu

- PHP 8.1 trở lên, bật extension `pdo_mysql`.
- MySQL 8+ hoặc MariaDB 10.4+.
- Apache (XAMPP) hoặc PHP built-in server.

### Cài bằng XAMPP

1. Clone/chép dự án vào `C:\xampp\htdocs\doanchuyengnah`.
2. Bật Apache và MySQL trong XAMPP.
3. Mở `http://localhost/phpmyadmin`.
4. Import lần lượt `database/schema.sql` và `database/seed.sql`.
5. Kiểm tra thông tin DB trong `config/config.php` (mặc định XAMPP: user `root`, mật khẩu rỗng).
6. Mở `http://localhost/doanchuyengnah/public/`.

### Chạy PHP built-in server

Tạo database và import schema/seed trước, sau đó:

```powershell
cd "D:\0 DoAnChuyenNganh\doanchuyengnah"
php -S localhost:8000 -t public
```

Mở `http://localhost:8000`.

## Tài khoản dữ liệu mẫu

| Vai trò | Tài khoản | Mật khẩu |
|---|---|---|
| Quản trị | `admin@vinhlong.local` | `password` |
| Người dùng | `user@vinhlong.local` | `password` |

Chỉ sử dụng tài khoản mẫu trên môi trường local. Đổi hoặc xóa tài khoản mặc định trước khi triển khai công khai.

## Cấu trúc repository

```text
.
├── app/                    # Controllers, models, views và core
├── config/                 # Cấu hình ứng dụng
├── database/               # Schema và dữ liệu mẫu
├── public/                 # Entry point, CSS, JavaScript, uploads
├── progress-report/        # Báo cáo tiến độ hàng tuần
├── setup/                  # Hướng dẫn/cấu hình cài đặt
├── thesis/                 # Tài liệu đồ án
│   ├── doc/
│   ├── pdf/
│   ├── html/
│   ├── abs/
│   └── refs/
├── .gitignore
└── README.md
```

## Gợi ý Content-Based Filtering

Điểm tương đồng ban đầu được tính từ các thuộc tính mô tả khách sạn:

- Cùng khu vực: trọng số cao.
- Cùng loại hình lưu trú: trọng số trung bình.
- Khoảng giá gần nhau: trọng số bổ sung.
- Điểm đánh giá được dùng làm tiêu chí xếp hạng khi các điểm tương đồng bằng nhau.

Đây là gợi ý dựa trên nội dung (content-based), không phải hệ thống đặt phòng hay đề xuất dựa trên hành vi quy mô lớn.

## Bản đồ và dữ liệu

- Leaflet được nạp từ CDN; lớp bản đồ sử dụng OpenStreetMap.
- Marker lấy tọa độ từ dữ liệu khách sạn trong CSDL.
- Bộ dữ liệu mẫu phục vụ minh họa chức năng; cần xác minh thông tin thực tế trước khi sử dụng ngoài phạm vi đồ án.

## Tiến độ đồ án

Báo cáo tiến độ hàng tuần sẽ được lưu trong `progress-report/`. Nhật ký Git được cập nhật theo từng phần việc để thể hiện quá trình phát triển.

## Bảo mật và dữ liệu cá nhân

Không đưa mật khẩu thật, token, thông tin cá nhân nhạy cảm hoặc cấu hình máy cá nhân lên repository. Thông tin email/điện thoại liên hệ trong README cần được sinh viên tự cập nhật trước khi repository được công khai.

## Giấy phép

Đồ án phục vụ mục đích học tập. Hình ảnh mẫu bên ngoài thuộc quyền của nguồn cung cấp tương ứng.
