# Rà soát dự án gợi ý khách sạn Vĩnh Long — 20/11/2026

Kết luận: dự án có khung chức năng để tiếp tục phát triển, nhưng dữ liệu hiện tại chưa đủ tin cậy để giới thiệu như một danh bạ khách sạn thực tế. Cần ưu tiên xác định đúng cơ sở, ảnh, địa chỉ và liên hệ, đồng thời sửa các lỗi tìm kiếm/bản đồ đã tái hiện.

Phạm vi: mã nguồn tại `D:/0 DoAnChuyenNganh/doanchuyengnah`, database `vinhlong_hotel` đang chạy trên MariaDB 10.4.32, website `http://127.0.0.1:8021/`, giao diện desktop và mobile 390 × 844. Rà soát không sửa mã ứng dụng, không nhập seed/migration, không sửa/xóa hồ sơ khách sạn hoặc đánh giá. Việc mở trang chi tiết có tăng lượt xem theo hành vi sẵn có của ứng dụng.

## 1. Chất lượng dữ liệu đang chạy

| Hạng mục | Kết quả |
|---|---|
| Cơ sở đang công khai | 12/12 |
| Giá bằng 0, được dùng để biểu diễn chưa biết | 11/12 |
| Giá dương | 1/12: Grand Hotel Mekong, 380.208đ; chưa có đầy đủ điều kiện/ngày tra cứu trong DB |
| Điện thoại chứa `xxx` | 12/12 |
| Email và website | Trống ở cả 12 cơ sở |
| Mô tả | Có, nhưng chỉ 101–144 ký tự/cơ sở, không có nguồn xác minh trong DB |
| Ảnh chính | Có ở 11/12 cơ sở; Vĩnh Long 2 chưa có |
| Ảnh trong bảng `hinh_anh` | 17 bản ghi, đều mang chú thích chưa xác minh |
| Đánh giá đã duyệt | 4, đều do tài khoản “Người dùng mẫu” tạo |
| Khu vực trong DB đang chạy | 6; chưa có hai khu vực Bến Tre cũ/Trà Vinh cũ như seed hiện tại |

Snapshot chi tiết: [2026-11-20-hotel-data.json](2026-11-20-hotel-data.json). Đây là bằng chứng hiện trạng, không phải bộ dữ liệu đã xác minh để import.

## 2. Các vấn đề cần sửa trước

### P1 — Ảnh được gán sai và quy trình thu thập ảnh bị lẫn cơ sở

- `public/assets/hotels/grand-hotel-mekong_1.jpg` đang là ảnh chính của ID 3 “Grand Hotel Mekong”, nhưng ảnh có biển **“Khách sạn Cửu Long A”**. Đây là trường hợp lệch tên có thể nhìn thấy trực tiếp.
- Tệp đó có cùng SHA-256 với `ks-sai-gon-vinh-long_2.jpg`: cùng một ảnh đang được đặt tên cho hai cơ sở khác nhau.
- `ks-phuoc-thanh-iv_1.jpg` và `one-hotel_1.jpg` cũng trùng SHA-256. Hai tên tệp không chứng minh cơ sở trong ảnh.
- Hai ảnh `mekong-garden-resort_1.jpg` và `_2.jpg` giống hệt nhau.
- `vinhlong_hotels_raw.json` có 28 hồ sơ, 224 tham chiếu ảnh nhưng chỉ 56 URL khác nhau. Ảnh Út Trinh Homestay và logo Hương Sen đều xuất hiện trong danh sách ảnh của **cả 28 hồ sơ**. Điều này cho thấy danh sách đã lẫn ảnh dùng chung/ảnh cơ sở khác; không thể lấy vài ảnh đầu rồi gắn cho khách sạn đang đọc. Khả năng bộ thu thập lấy cả ảnh ngoài thư viện của cơ sở là suy luận từ dữ liệu, chưa kiểm tra được mã scraper vì không có trong repo.
- `database/hotel_photo_candidates.json:5` ghi rõ cách ghép là `exact_filename_slug_only`. Ứng dụng không dùng hồ sơ nguồn này để quyết định ảnh nào được phép hiển thị. Nhãn “chưa xác minh” không khắc phục việc ảnh sai vẫn được đặt ngay cạnh tên khách sạn.

Hướng sửa: đối chiếu tên + địa chỉ + hồ sơ nguồn của từng cơ sở; thu thập riêng thư viện của đúng cơ sở; lưu URL trang nguồn, URL ảnh gốc, SHA-256, ngày đối chiếu, quyền sử dụng và trạng thái xác minh cho từng ảnh. Ảnh đã xác định sai phải ngừng dùng cho hồ sơ đó; ảnh chưa rõ dùng placeholder. Không đổi tên ảnh để xem như đã xác minh và không dùng ảnh AI làm ảnh thực tế.

### P1 — Hồ sơ chưa xác thực nhưng vẫn có thể gây hiểu là thông tin thật

- “Hotel Cửu Long” đang ghi `21 Phạm Thái Bường, P.4`. Danh sách của tỉnh và hồ sơ trên cổng du lịch đều ghi **số 2 Phan Bội Châu, phường Long Châu** cho khách sạn Cửu Long. Cần giải quyết danh tính/địa chỉ trước khi sửa tọa độ hoặc ảnh. [Danh sách của tỉnh](https://vinhlong.gov.vn/du-khach-old/khach-san-nha-nghi), [hồ sơ du lịch](https://vinhlongtourist.vn/vi/khachsancuulong).
- Hai nguồn trên có số điện thoại khác nhau, vì vậy cần đối chiếu thêm với cơ sở; không tự chọn một số rồi gắn nhãn đã xác minh.
- Điện thoại chứa `xxx` không dùng để liên hệ được. Các tuyên bố như “sang trọng nhất”, “tour miễn phí”, “5000m2”, hồ bơi và số sao chưa có hồ sơ bằng chứng kèm theo.
- Migration đang gắn giá được ghi cho “The Grand Hotel Vĩnh Long” vào “Grand Hotel Mekong” bằng tên/slug thay thế mà chưa chứng minh đó là cùng một cơ sở (`database/migrations/20261114_vinh_long_only_and_price_cleanup.sql:21`).
- Chưa đủ bằng chứng để xác nhận tất cả 12 tên trong database là các cơ sở cụ thể, đang hoạt động tại đúng địa chỉ. Không tìm thấy nguồn trong lần rà soát này **không đồng nghĩa** cơ sở không tồn tại.

Hướng sửa: lập bảng đối chiếu từng khách sạn; giữ nguyên ID để bảo toàn liên kết, nhưng chỉ cập nhật khi danh tính đã rõ. Tách trạng thái hiển thị khỏi trạng thái xác minh. Điện thoại mẫu cần được thay bằng liên hệ có nguồn hoặc để trống. Đánh giá mẫu cần tách khỏi nội dung thực và khỏi dữ liệu đánh giá thuật toán.

### P1 — Đổi sắp xếp làm mất bộ lọc khu vực

Đã tái hiện: mở `index.php?page=search&khu_vuc=2` được 3 kết quả Long Hồ. URL của nút “Giá thấp nhất” lại có `khu_vuc=` rỗng, nên lần chuyển đó quay về kết quả của toàn bộ khu vực.

Nguyên nhân: `app/views/hotel/search.php:4` định nghĩa `qstr()` rồi đọc `global $filter`, trong khi `$filter` nằm trong phương thức controller, không phải biến toàn cục. Cùng hàm này được dùng cho phân trang.

Hướng sửa: truyền bộ lọc đã chuẩn hóa vào hàm tạo URL hoặc dùng closure bắt `$filter`; không đọc lại GET thô. Kiểm thử giữ đồng thời khu vực, loại hình, tiện ích, giá khi sắp xếp/phân trang.

### P2 — Giá chưa biết vẫn được coi là phù hợp ngân sách thấp

Đã tái hiện: `index.php?page=search&gia_max=300000` trả về **11 cơ sở**, tất cả đều có `gia_tu=0`, tức chưa biết giá. Sắp xếp giá tăng dần cũng đưa các cơ sở này lên trước giá có dữ liệu.

Vị trí: `app/models/KhachSanModel.php:15`, `:77`, `:81`.

Hướng sửa: khi người dùng lọc ngân sách, chỉ so sánh giá đã có; nếu muốn kèm nơi chưa có giá thì cần lựa chọn rõ ràng. Đẩy giá chưa biết xuống cuối khi sắp xếp. Lưu giá tham khảo cùng loại phòng, số khách, thời điểm/nguồn và điều kiện áp dụng; không coi 380.208đ là giá cố định.

### P2 — Bật bản đồ lần thứ hai phát sinh lỗi

Đã bấm lần lượt “Bản đồ” → “Danh sách” → “Bản đồ” trên trình duyệt. Lần thứ ba báo `Uncaught Error: Map container is already initialized.` Nút không cập nhật trạng thái đầy đủ do exception.

Vị trí: `app/views/hotel/search.php:197` gọi lại `initMap()`; `public/assets/js/app.js:18` tạo một đối tượng Leaflet mới trên container đã khởi tạo.

Hướng sửa: giữ instance bản đồ, chỉ tạo một lần; khi hiện lại gọi `invalidateSize()` để cập nhật kích thước.

### P2 — CSRF bỏ lọt trường hợp cả token phiên và token gửi lên đều thiếu

Đã thử POST đăng nhập tài khoản mẫu từ phiên HTTP mới, không gửi `_csrf`, và đăng nhập vẫn thành công. Tại `app/core/bootstrap.php:58`, `hash_equals('', '')` trả về true.

Ca token sai khác rỗng được chặn 419, nhưng chưa đủ bao phủ trường hợp thiếu token. Cần yêu cầu token phiên và token request đều là chuỗi không rỗng trước khi so sánh. Giới hạn đăng nhập hiện chỉ nằm trong session (`app/controllers/AuthController.php:11`), vì vậy đổi phiên có thể bỏ qua bộ đếm; đây là giới hạn cần xử lý trước khi triển khai công khai, chưa thực hiện kiểm thử tải/brute force.

### P2 — Quy tắc công khai và dữ liệu cài mới chưa thống nhất

- `PublicationValidator` bắt buộc giá > 0, nên 11/12 hồ sơ đang công khai sẽ không lưu được ở trạng thái công khai khi chỉnh thông tin mà vẫn giữ giá chưa biết. Không nên buộc người quản trị điền giá không có cơ sở chỉ để lưu địa chỉ/ảnh đã sửa.
- `database/seed.sql:51` tạo 12 hồ sơ ẩn, giá 0, không ảnh, không tọa độ, mô tả rỗng; cài mới không tái tạo được bản demo hiện đang thấy. Đây là khác biệt trạng thái, không phải lỗi kết nối.
- Migration `20261114_vinh_long_only_and_price_cleanup.sql:23` ghi đè giá của **tất cả** khách sạn. Chỉ có cảnh báo trong file, chưa có phương án nâng cấp dữ liệu an toàn. Không chạy file này để chữa lỗi ảnh.
- README còn ghi seed có giá 380.208đ trong khi seed hiện tại là 0.

Hướng sửa: cho phép công khai hồ sơ đã xác định đúng cơ sở nhưng chưa có giá, với trạng thái giá rõ ràng; kiểm tra danh tính/nguồn độc lập với giá. Tách dữ liệu kiểm thử khỏi dữ liệu danh bạ; tạo bản nâng cấp có điều kiện và backup thay vì import lại seed lên DB hiện tại.

### P2 — Dữ liệu đầu vào sai kiểu làm lộ lỗi PHP

Đã tái hiện `index.php?page[]=search` và `index.php?page=hotel&slug[]=x`: trang hiển thị TypeError, đường dẫn tuyệt đối và stack trace; môi trường kiểm tra trả HTTP 200.

Vị trí: `public/index.php:11`, `app/controllers/HotelController.php:7`. Cần kiểm tra kiểu dữ liệu trước `trim()`, trả 400 cho đầu vào không hợp lệ và cấu hình xử lý lỗi chung. `config.app.debug=false` hiện không tự ngăn PHP hiển thị lỗi ở môi trường này.

## 3. Vì sao trang vẫn có cảm giác thiếu thông tin

- Mỗi mô tả hiện chỉ khoảng 1–2 câu, chưa đủ phân biệt trải nghiệm/đối tượng phù hợp. Nên bổ sung nội dung có nguồn: loại phòng, số khách, loại giường, tiện ích thực tế, nhận/trả phòng, chính sách trẻ em/vật nuôi, cách đi và khoảng cách tham khảo. Không cần thêm đặt phòng/thanh toán cho phạm vi đồ án hiện tại.
- Schema chưa có trường nguồn thông tin, lần xác minh gần nhất, điều kiện giá, thông tin phòng và chính sách lưu trú. Trang admin mới nhập URL ảnh chính, chưa có quy trình quản lý thư viện ảnh/nguồn/xác minh.
- Trang chi tiết đặt bản đồ và gợi ý khách sạn khác trước phần giới thiệu của cơ sở đang xem. Trên mobile 390px, ảnh chính của Grand Hotel Mekong bắt đầu khoảng **2301px** tính từ đầu viewport lúc trang ở đầu, còn phần giới thiệu ở khoảng **1808px**. Người dùng phải cuộn nhiều mới thấy nội dung chính.
- Trang tìm kiếm mobile không tràn ngang trong ca kiểm tra, nhưng bộ lọc chiếm nhiều chiều cao: kết quả đầu tiên bắt đầu khoảng **1491px**. Nên gom bộ lọc vào phần mở/thu gọn và hiển thị số bộ lọc đang áp dụng.
- `app/views/hotel/detail.php:220` chỉ lấy hai ảnh đầu từ `hinh_anh`, trong khi ảnh đầu chính là ảnh chính: ảnh chính bị lặp lại và ảnh thứ ba có thể bị bỏ. Cần loại trùng và cho xem toàn bộ thư viện phù hợp.
- Mô tả là chuỗi rỗng không kích hoạt fallback `??` tại `detail.php:123`, nên dữ liệu seed sẽ tạo khung giới thiệu trống khi được xem trước.
- Trang chủ ghi số lượng từ 8 bản ghi lấy về nhưng chỉ render 4 card (`app/views/home/index.php:36`, `:39`).
- Nhãn xác minh bị hard-code: không có cách cho một ảnh hoặc thông tin đã đối chiếu thoát khỏi nhãn “chưa xác minh”. Ảnh trong phần gợi ý lại thiếu nhãn tương đương.

Thứ tự nội dung đề xuất: tên + địa chỉ + trạng thái thông tin → ảnh đúng cơ sở → giới thiệu/tiện ích/phòng → giá tham khảo và liên hệ → vị trí/chính sách → đánh giá → gợi ý tương tự.

## 4. Chất lượng gợi ý

Hiện là cách chấm điểm theo thuộc tính: cùng khu vực +3, cùng loại hình +2, giá gần +1; đánh giá dùng để phân xử khi bằng điểm. Đây là nền tảng hợp lý để làm bản cơ sở so sánh cho đồ án, nhưng chưa đủ chứng minh gợi ý tốt.

- Vì chỉ một khách sạn có giá dương, phần giá trong gợi ý giữa hai khách sạn khác nhau hiện không đóng góp điểm cho bất kỳ cặp nào.
- Điểm đánh giá hiện đến từ bốn đánh giá mẫu, nên thứ hạng chưa phản ánh người dùng thực.
- Hàm `goiY()` vẫn trả ứng viên score=0 để đủ 4 kết quả. Đã quan sát ID 8 nhận ba kết quả 0 điểm; ID 6 nhận hai kết quả 0 điểm. Các mục này vẫn mang tên “Gợi ý tương tự”.
- Tiện ích đã có trong DB nhưng chưa tham gia điểm tương đồng; lịch sử lấy 10 lượt xem gần nhất, chưa tách những lần xem lặp lại thành phiên quan tâm riêng.
- Chưa có bộ đánh giá mức phù hợp/so sánh với cách sắp xếp đơn giản; các helper test không đo chất lượng gợi ý.

Hướng cải thiện sau khi dữ liệu đúng: thêm độ trùng tiện ích; chuẩn hóa đóng góp của những thuộc tính có dữ liệu; loại ứng viên không có tương đồng hoặc ghi rõ đó là gợi ý khám phá; giải thích lý do ở từng kết quả. Chuẩn bị các tình huống nhu cầu và đánh giá top-k trên dữ liệu đã đối chiếu, báo rõ hạn chế của tập dữ liệu nhỏ.

## 5. Những phần đã kiểm tra và hoạt động

| Kiểm tra | Kết quả |
|---|---|
| PHP lint | 32 tệp, không lỗi cú pháp |
| `tests/helpers_test.php` với PHP XAMPP 8.4 | 31 assertions qua |
| `node --check public/assets/js/app.js` | Qua |
| Trang chủ, tìm kiếm, đăng nhập, đăng ký | HTTP 200 trong ca thông thường |
| Tìm từ khóa tiếng Việt “Cửu” | 1 kết quả, marker tương ứng |
| Khu vực Long Hồ | 3 kết quả và 3 marker trước khi đổi sắp xếp |
| Kết hợp hai tiện ích ID 1 và 2 | 7 kết quả, URL sắp xếp giữ tiện ích, 7 marker |
| Trang vượt giới hạn `trang=999` | Được giới hạn về trang cuối, có 3 kết quả |
| Khách sạn ID không tồn tại | 404 |
| Khách chưa đăng nhập truy cập quản trị | 403 |
| Tài khoản user mẫu | Đăng nhập, profile, đăng xuất được; bị chặn admin/admin_hotel |
| Tài khoản admin mẫu | Đăng nhập và mở các trang quản lý khách sạn/người dùng/đánh giá được |
| POST đánh giá với CSRF sai | 419 ở cả phiên user và admin; không tạo đánh giá |
| Mobile 390px | Không tràn ngang ở trang tìm kiếm và chi tiết đã kiểm tra |

Giới hạn: chưa kiểm thử ghi CRUD đầy đủ, đăng ký tài khoản mới, đăng đánh giá hợp lệ, kiểm thử tải hoặc toàn bộ trình duyệt. Không tạo dữ liệu nghiệp vụ để thử trên DB đang dùng. Những kiểm tra qua không đồng nghĩa ứng dụng đã an toàn toàn diện.

## 6. Lưu ý môi trường để tránh sửa nhầm bản

Có hai bản chạy khác nhau:

- `http://127.0.0.1:8021/` phục vụ đúng mã tại ổ D đang rà soát; SHA-256 `app.js` qua HTTP khớp file trong workspace.
- `http://localhost/doanchuyengnah/public/` phục vụ bản ở `C:/xampp/htdocs/doanchuyengnah`; `app.js` khác SHA-256 với workspace. Chỉnh file ở ổ D không tự đồng bộ sang bản Apache này.

PHP mặc định trong PATH không nạp `php.ini` và thiếu `pdo_mysql`, `mbstring`. `C:/xampp/php84/php.exe` có đủ extension, đang được server 8021 sử dụng và là binary dùng để kiểm thử. Nên ghi rõ binary/URL thống nhất trong hướng dẫn demo.

## 7. Thứ tự xử lý đề xuất

1. Chọn đúng bản chạy và lưu backup DB hiện tại. Đối chiếu danh tính 12 cơ sở; ưu tiên trường hợp Cửu Long và Grand Hotel Mekong đã có bằng chứng mâu thuẫn. Dừng hiển thị ảnh đã xác định sai.
2. Sửa lỗi mất khu vực, xử lý giá chưa biết, khởi tạo bản đồ lặp, thiếu CSRF và sai kiểu đầu vào; kiểm thử hồi quy từng luồng.
3. Bổ sung trường nguồn/xác minh và quản lý thư viện ảnh trong admin. Lập bộ hồ sơ thật với thông tin tối thiểu đầy đủ; dùng placeholder ở phần chưa có dữ liệu.
4. Tổ chức lại trang chi tiết và bộ lọc mobile; sửa ảnh trùng, mô tả rỗng, số lượng trên trang chủ.
5. Nâng điểm gợi ý và đánh giá chất lượng sau khi bộ dữ liệu đã nhất quán. Đồng bộ hướng dẫn cài mới và nâng cấp mà không ghi đè dữ liệu hiện có.

Không cần thay toàn bộ công nghệ hoặc thêm đặt phòng/thanh toán để giải quyết các vấn đề trên.
