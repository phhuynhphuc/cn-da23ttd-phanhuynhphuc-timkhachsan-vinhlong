# Báo cáo tiến độ — 04/12/2026

## Công việc thực hiện

- Đọc quy định trình bày và quản lý đồ án năm 2026 do sinh viên cung cấp.
- Kiểm tra cấu trúc dự án và remote GitHub hiện tại.
- Dọn các tệp thử giao diện, dữ liệu thu thập thô, SQL thử nghiệm và mã đặt phòng đã ngừng sử dụng; lưu bản sao cục bộ trong thư mục bị Git bỏ qua.
- Giữ dữ liệu đã xác minh, nguồn ảnh, công cụ nhập dữ liệu và kiểm thử đang dùng.
- Cập nhật README với email, điện thoại tác giả; bổ sung hướng dẫn cài đặt, cấu hình mẫu và checklist nộp đồ án.
- Giữ cấu trúc `progress-report/` và `thesis/{doc,pdf,html,abs,refs}` theo quy định.
- Xác thực được quyền quản trị repository hiện có và sửa tên thành `cn-da23ttd-phanhuynhphuc-timkhachsan-vinhlong`; giữ chế độ riêng tư.

## Các chức năng đã có trong mã nguồn hiện tại

Tìm kiếm và gợi ý nơi lưu trú, bản đồ điểm đến, tài khoản, đánh giá và quản trị; bảo vệ quản trị viên gốc, khóa và xóa tài khoản; các điều chỉnh giao diện và biểu mẫu đã thực hiện trong quá trình phát triển. Đặt phòng đã được gỡ. Chatbox hoạt động trong bản local và chưa khả dụng trên hosting hiện tại.

## Việc còn lại

- Có username GitHub của GVHD để mời cộng tác.
- Hoàn thiện báo cáo đồ án, PDF, slide và tài liệu thiết kế theo quy định.
- Tiếp tục cập nhật báo cáo và commit theo công việc thực tế.

## Kết quả kiểm tra

- Kiểm tra cú pháp 61 tệp PHP: không có lỗi.
- Cài schema/seed trên database tạm mới, nhập nguồn ảnh và ba migration danh mục theo hướng dẫn: thành công.
- Chạy tám nhóm kiểm thử: helper (43 xác nhận), tài khoản/SQL, tên đăng nhập (10 kiểm tra), tư vấn điểm đến, khôi phục mật khẩu, điều kiện điểm Google (143 xác nhận), logic gợi ý (50 nguồn, 200 vị trí gợi ý), AI giả lập: đều đạt.
- Database tạm đã được dọn; không nâng cấp hay thay đổi database local đang dùng.
- Các đường dẫn cấu hình riêng, deployment và backup bị Git bỏ qua; quét các dấu hiệu khóa/token và thông tin hosting trong tập tệp chuẩn bị đưa lên Git: không phát hiện.

Báo cáo này ghi nhận công việc ngày 04/12/2026, không thay thế các báo cáo tuần trước và không xác nhận đã nộp hoặc đã push khi chưa có kết quả thực tế.
