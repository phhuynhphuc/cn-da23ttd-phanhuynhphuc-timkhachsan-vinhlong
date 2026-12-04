# Dọn repository trước khi đưa lên GitHub

Thực hiện ngày 04/12/2026. Các tệp bị loại khỏi cây công khai được chuyển vào `storage/cleanup-20261204/` trên máy, không xóa khỏi lịch sử Git. Thư mục `storage/` không được đưa lên GitHub.

## Đã loại khỏi bản công khai

- `.taste-skill/`: ảnh/báo cáo thử giao diện và font.
- `NOTES.md`, `PLAN.md`: ghi chú triển khai cũ; hướng dẫn hiện hành được ghi trong README và docs.
- Các JSON thu thập thô ở gốc và danh sách ứng viên chưa đối chiếu trong `database/`.
- `assets/` ở gốc: bộ ảnh tham khảo không được giao diện hiện tại sử dụng. Ảnh chạy thật vẫn nằm trong `public/assets/`.
- `schema.integration.sql`, `seed.integration.sql`: bản thử nghiệm với tên database cố định, không phải gói cài đặt.
- Controller, model, views và kiểm thử đặt phòng: chức năng đã được gỡ khỏi routing và giao diện theo yêu cầu.
- `_journey.php`: mẫu giao diện cũ không còn được gọi.
- Thư mục `routes/` rỗng.

## Được giữ

- Mã nguồn đang chạy, ảnh ứng dụng và thư viện Bootstrap.
- Schema/seed, migration lịch sử, các hồ sơ đã đối chiếu và manifest nguồn ảnh.
- Kiểm thử gợi ý, tài khoản, trợ lý và khôi phục mật khẩu.
- Rà soát dữ liệu trong `docs/reviews/` làm bằng chứng nghiên cứu. Các tên tệp thô nhắc trong tài liệu cũ là dấu vết của giai đoạn khảo sát, không phải thành phần cần để chạy ứng dụng.
- Đề cương và toàn bộ cấu trúc tài liệu bắt buộc.

Thông tin hosting và bản sao dữ liệu thật trong `storage/deployment/`, `database/backups/`, cấu hình `config/local.php` tiếp tục chỉ được lưu cục bộ. Chúng không thuộc bản công khai.
