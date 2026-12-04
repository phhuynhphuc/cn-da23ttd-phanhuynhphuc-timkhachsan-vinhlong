# VinhLongStay

**Hệ thống hỗ trợ tìm kiếm và gợi ý khách sạn tỉnh Vĩnh Long** — Đồ án chuyên ngành CNTT, lớp DA23TTD.

Website: <https://khamphamientay.free.je/>.

## Tác giả

| Thông tin | Nội dung |
| --- | --- |
| Sinh viên | Phan Huỳnh Phúc |
| MSSV | 110123159 |
| Lớp | DA23TTD |
| Giảng viên hướng dẫn | Võ Thành C |
| Email | [huynhphuc12122000@gmail.com](mailto:huynhphuc12122000@gmail.com) |
| Điện thoại | 0977670459 |

## Chức năng hiện tại

- Tìm kiếm, lọc, sắp xếp và phân trang cơ sở lưu trú theo khu vực, loại hình, giá và tiện ích.
- Khám phá điểm đến tại Vĩnh Long, Trà Vinh và Bến Tre; tìm nơi lưu trú theo khoảng cách.
- Xem thông tin, ảnh, nguồn đối chiếu, bản đồ và đánh giá của cơ sở lưu trú.
- Gợi ý cơ sở tương tự bằng Content-Based Filtering; lọc theo dữ liệu đã xác minh.
- Đăng ký, đăng nhập bằng email hoặc tên không trùng, viết đánh giá và quản lý tài khoản.
- Quản trị cơ sở lưu trú, duyệt đánh giá, tạo quản trị viên, khóa và xóa tài khoản. Tài khoản quản trị gốc được bảo vệ.
- Tư vấn lưu trú tự động trong bản local; chế độ AI cần cấu hình riêng.

**Phạm vi:** website hỗ trợ tìm kiếm và gợi ý. Người dùng liên hệ trực tiếp cơ sở lưu trú để đặt chỗ; chức năng đặt phòng trên website đã được gỡ. Chatbox chưa hoạt động trên hosting InfinityFree do giới hạn của nhà cung cấp. Khôi phục mật khẩu qua email/SMS cần cấu hình dịch vụ gửi mã.

## Cấu trúc repository

```text
app/                Controllers, models, views và các thành phần xử lý
config/             Cấu hình mặc định và mẫu cấu hình riêng
database/           Schema, dữ liệu mẫu, migration và nguồn dữ liệu đã đối chiếu
public/             Document root: index.php, CSS, JavaScript và ảnh
setup/              Công cụ và hướng dẫn cài đặt, nhập dữ liệu
tests/              Kiểm thử logic, tài khoản, gợi ý và tư vấn
docs/               Hướng dẫn kỹ thuật, rà soát dữ liệu và đối chiếu quy định
progress-report/    Báo cáo tiến độ
thesis/             Tài liệu đồ án: doc, pdf, html, abs, refs
README.md           Giới thiệu và hướng dẫn bắt đầu
```

Mã nguồn được giữ trong `app/` và `public/` theo kiến trúc hiện tại. `progress-report/` và `thesis/` tuân theo các thư mục bắt buộc trong quy định của học phần.

## Cài đặt nhanh

Yêu cầu PHP **8.1+**, MySQL 8 hoặc MariaDB 10.4+, extensions `pdo_mysql`, `mbstring`. Cần thêm `curl` khi dùng AI hoặc gửi mã khôi phục mật khẩu. Bootstrap được lưu trong dự án; biểu tượng và bản đồ dùng tài nguyên mạng.

1. Clone repository và mở terminal tại thư mục dự án.
2. Tạo cấu hình riêng bằng cách sao chép `config/local.example.php` thành `config/local.php`, điền kết nối database local.
3. Khởi động MySQL. Trên database mới, nhập `database/schema.sql`, rồi `database/seed.sql`. Database mặc định là `vinhlong_hotel`.
4. Nhập ảnh và dữ liệu đối chiếu, rồi bổ sung các hồ sơ bản đồ theo [hướng dẫn cài đặt](setup/README.md). Chỉ schema và seed ban đầu chưa có đủ điểm Google để hiển thị danh sách gợi ý.
5. Chạy ứng dụng:

   ```powershell
   php -S localhost:8000 -t public
   ```

6. Mở <http://localhost:8000>.

Tài khoản **dữ liệu mẫu local**: `admin` hoặc `admin@vinhlong.local` / `password`; người dùng mẫu: `user@vinhlong.local` / `password`. Đây không phải thông tin đăng nhập hosting. Khi triển khai, dùng thông tin đăng nhập riêng.

## Kiểm thử

Các kiểm thử sau dùng dữ liệu giả lập, không sửa database đang chạy. Kiểm thử tài khoản cần extension `pdo_sqlite`:

```powershell
php tests/account_sql_test.php
php tests/login_identifier_test.php
php tests/helpers_test.php
php tests/recovery_code_test.php
```

Các kiểm thử `stay_advisor_test.php`, `recommendation_rating_test.php`, `recommendation_logic_test.php` có kết nối database và yêu cầu dữ liệu danh mục đã nhập; xem [hướng dẫn kỹ thuật](docs/technical-guide.md).

## Tài liệu và tiến độ

- [Cài đặt và nhập dữ liệu](setup/README.md)
- [Hướng dẫn kỹ thuật chi tiết](docs/technical-guide.md)
- [Đối chiếu yêu cầu nộp đồ án](docs/submission-checklist.md)
- [Báo cáo tiến độ](progress-report/)
- [Tài liệu đồ án](thesis/README.md)
- [Ghi nhận dọn repository](docs/repository-cleanup.md)

Lịch sử commit và báo cáo tiến độ được cập nhật theo công việc thực tế. Repository không chứa cấu hình riêng, mật khẩu hosting, bản sao dữ liệu tài khoản thật hoặc gói triển khai cục bộ.

## Nguồn dữ liệu và tài nguyên

Nguồn, thời điểm đối chiếu và quyền sử dụng ảnh được ghi trong `app/core/DestinationCatalog.php`, các manifest trong `database/` và mục nguồn trên giao diện. Điểm Google là dữ liệu đối chiếu tại một thời điểm, không đồng bộ thời gian thực. Ảnh của cơ sở lưu trú thuộc quyền của đơn vị công bố; nguồn công khai không mặc nhiên là giấy phép mở. Thông tin thư viện bên thứ ba: [docs/third-party-notices.md](docs/third-party-notices.md).
