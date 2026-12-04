# Kết quả kiểm tra logic tìm kiếm và gợi ý lưu trú

Kiểm tra ngày 23/11/2026 bằng PHP 8.0.30 của XAMPP và MariaDB 10.4.32. Các số liệu dưới đây thuộc bộ dữ liệu ở thời điểm kiểm tra.

## Kết quả trên cơ sở dữ liệu của đồ án

| Nội dung | Kết quả |
|---|---|
| Hồ sơ lưu trú | 74 tổng cộng, 60 bật hiển thị, 49 đủ điều kiện vào danh sách tìm kiếm và gợi ý |
| Gợi ý tương tự | Mỗi hồ sơ đủ điều kiện có 4 kết quả. Cả 196 vị trí khớp thứ tự kỳ vọng khi tính lại điểm bằng PHP và đối chiếu với truy vấn MariaDB |
| Độ bao phủ của danh sách gợi ý tương tự | 38 trong 49 cơ sở từng xuất hiện trong bốn gợi ý đầu của ít nhất một hồ sơ khác, tương ứng 77,6% |
| Tọa độ và khoảng cách | Cả sáu điểm đến trả kết quả trong bán kính 30 km theo thứ tự gần đến xa. Số cơ sở lần lượt là 7 ở cù lao An Bình, 7 ở Văn Thánh Miếu, 11 ở Mang Thít, 26 ở Lan Vương, 18 ở Ao Bà Om và 7 ở chùa Phật Ngọc Xá Lợi. Một khách sạn có thể nằm trong bán kính của nhiều điểm đến |
| Giá khởi điểm | 0 trong 60 hồ sơ bật hiển thị có giá xác minh. Kiểm thử riêng trên bảng tạm xác nhận nhánh giá cộng đúng điểm ở hai ngưỡng 200.000 và 300.000 đồng |
| Tiện ích | 40 liên kết Wi-Fi và bãi đỗ xe của 20 cơ sở trong đợt nhập Bến Tre được chuyển về chờ xác minh vì tệp nguồn thiếu dữ liệu tiện ích. Bộ lọc chỉ sử dụng tiện ích đã xác minh có nguồn |

Độ bao phủ đo số cơ sở được thuật toán đưa ra. Để đánh giá mức độ phù hợp với sở thích, cần có tập nhu cầu tìm kiếm và người đánh giá độc lập chấm các khách sạn được đề xuất. Chưa có kết quả khảo sát như vậy trong đợt kiểm tra này.

## Kiểm tra bản cài mới

Trên một cơ sở dữ liệu trống, riêng schema và seed tạo 24 hồ sơ, tất cả còn thiếu điểm Google. Sau khi nhập dữ liệu theo README, bản cài mới có 64 hồ sơ và 50 cơ sở đủ điều kiện. Cả 200 vị trí trong danh sách gợi ý tương tự của bộ dữ liệu này khớp với thứ tự tính lại. Khi trích số liệu cần ghi rõ sử dụng bản cài mới hay cơ sở dữ liệu đang chạy của đồ án.

Qua HTTP trên bản cài mới, đã thử tìm theo điểm đến, đăng ký tài khoản, đăng nhập, mở chi tiết, gửi điểm ngoài định dạng, gửi đánh giá hợp lệ và gửi lại lần hai. Hệ thống chỉ lưu một đánh giá ở trạng thái chờ. Tài khoản quản trị duyệt đánh giá và sau đó khách truy cập mới thấy nội dung trên trang chi tiết.

## Các điểm cần viết đúng trong báo cáo

- **Thuật toán.** Trang chi tiết cộng 3 điểm cho cùng khu vực, 2 điểm cho cùng loại hình và 1 điểm khi hai giá xác minh chênh dưới 200.000 đồng. Điểm Google từ 3,0/5, số lượt đánh giá, nguồn và thời điểm đối chiếu là các điều kiện chọn ứng viên. Điểm đánh giá nội bộ đã duyệt dùng để phân hạng khi bằng điểm. Bộ lọc tiện ích yêu cầu khớp tất cả tiện ích người dùng chọn.
- **Bản đồ.** Hệ thống đọc tọa độ đã lưu và tính khoảng cách đường chim bay bằng công thức Haversine. Khách sạn gần điểm đến dùng ngưỡng 30 km. Khách sạn gần một cơ sở đang xem dùng ngưỡng 20 km. Google Maps nhúng và liên kết chỉ đường phục vụ việc tra cứu. Bản đồ danh sách dùng Leaflet.
- **Phạm vi.** Đề cương mô tả nghiệp vụ quản lý hồ sơ lưu trú, tìm kiếm, gợi ý và kiểm duyệt đánh giá. Mỗi người dùng có thể đánh giá một cơ sở một lần. Đặt phòng và thanh toán là hướng phát triển.
- **Giới hạn dữ liệu.** Giá xác minh và mức độ phù hợp do người dùng chấm là hai phần còn thiếu. Khi minh họa điểm giá, ghi rõ dữ liệu kiểm thử. Khi minh họa điểm Google, ghi thời điểm đối chiếu của hồ sơ.

## Tái kiểm tra trên XAMPP

Từ thư mục dự án, chạy ba lệnh sau trong PowerShell sau khi hoàn tất bước nhập dữ liệu trong README.

```powershell
C:\xampp\php\php.exe tests/helpers_test.php
C:\xampp\php\php.exe tests/recommendation_rating_test.php
C:\xampp\php\php.exe tests/recommendation_logic_test.php
```

Trên cơ sở dữ liệu đang chạy, hai lệnh đầu lần lượt đạt 43 và 179 phép kiểm tra. Lệnh cuối tính lại danh sách gợi ý, kiểm tra hai bán kính, thứ tự lịch sử tìm, lịch sử xem và đánh giá trùng. Các tình huống cần ghi dữ liệu dùng bảng tạm trong kết nối MariaDB.
