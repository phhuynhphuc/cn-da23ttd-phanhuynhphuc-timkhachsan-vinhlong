# VinhLongStay

Hệ thống hỗ trợ tìm kiếm và gợi ý khách sạn tỉnh Vĩnh Long.

> Đồ án chuyên ngành CNTT — DA23TTD

## Thông tin sinh viên

- **Sinh viên:** Phan Huỳnh Phúc
- **MSSV:** 110123159
- **Lớp:** DA23TTD
- **Giảng viên hướng dẫn:** Võ Thành C
- **Email liên hệ:** huynhphuc12122000@gmail.com
- **Điện thoại:** 0977670459

## Giới thiệu

Ứng dụng web hỗ trợ người dùng tìm kiếm và khám phá khách sạn, homestay, resort, nhà nghỉ tại tỉnh Vĩnh Long mới (bao gồm địa bàn Vĩnh Long, Bến Tre và Trà Vinh trước sắp xếp). Hệ thống cung cấp bộ lọc theo từ khóa, khu vực, loại hình, khoảng giá và tiện ích; hiển thị thông tin chi tiết, bản đồ và đánh giá; đồng thời gợi ý các cơ sở tương tự bằng Content-Based Filtering.

Đồ án tập trung vào **hỗ trợ tìm kiếm và gợi ý**. Người dùng liên hệ trực tiếp cơ sở lưu trú qua thông tin trên trang chi tiết.

## Chức năng

Danh sách đề xuất, kết quả tìm kiếm và gợi ý tương tự/cá nhân hóa chỉ chọn cơ sở có điểm Google từ **3,0/5**, số lượt đánh giá lớn hơn 0, liên kết nguồn Google và thời điểm đối chiếu hợp lệ. Đây là điểm đánh giá của khách, độc lập với hạng sao khách sạn. Các cơ sở dưới ngưỡng hoặc chưa có điểm đối chiếu vẫn được giữ trong quản trị; người dùng có thể tham khảo thêm qua nút Google Maps trên trang chủ, tìm kiếm và khám phá. Điểm Google là ảnh chụp dữ liệu tại thời điểm đối chiếu, không tự cập nhật từ Google.

Kiểm thử quy tắc này bằng `php tests/recommendation_rating_test.php` trên PHP có `pdo_mysql` và cấu hình DB của dự án. Kiểm thử chỉ đọc dữ liệu, dùng bảng dẫn xuất cho các trường hợp biên, không sửa hồ sơ thật.

Ảnh bổ sung và nguồn đối chiếu nằm trong `database/hotel_media_supplement.json`. Sau khi đã có các hồ sơ tương ứng trong DB, chạy `php setup/import_hotel_supplement.php --dry-run` để kiểm tra, rồi bỏ `--dry-run` để áp dụng. Công cụ lưu bản chụp hồ sơ trước khi sửa trong `database/backups/`, bổ sung ảnh cho Minh Khuê, Ngọc Hưng, Phước Thành IV, Tài Nguyên và Cửu Long (Trà Vinh); cập nhật địa chỉ Phước Thành IV/Cửu Long theo nguồn được ghi trong manifest. Điểm 3,7/5 của Cửu Long (Trà Vinh) được đọc từ hồ sơ Google Maps; không dùng điểm của Cửu Long tại Vĩnh Long cho cơ sở này.

### Người dùng

- Trang chủ giới thiệu Vĩnh Long, sáu điểm đến: cù lao An Bình, Văn Thánh Miếu, làng gạch gốm Mang Thít, Lan Vương, Ao Bà Om và chùa Phật Ngọc Xá Lợi.
- Khám phá điểm đến tại `index.php?page=explore`, chuyển điểm bằng `diem_den=an-binh`, `van-thanh-mieu` hoặc `mang-thit`.
- Xem Google Maps nhúng, mở chỉ đường và tìm khách sạn lân cận trên Google Maps.
- Tìm nơi nghỉ theo khu vực điểm đến bằng `index.php?page=search&diem_den=an-binh`; giữ ngữ cảnh khi lọc, sắp xếp và phân trang. Khi điểm đến có tọa độ, hệ thống lấy các cơ sở có tọa độ đã xác minh trong bán kính đường chim bay 30 km và mặc định xếp từ gần đến xa. Khi thiếu tọa độ điểm đến, hệ thống dùng các khu vực trong danh mục.
- Tìm kiếm theo tên, địa chỉ và khu vực.
- Lọc theo khu vực, loại hình lưu trú, giá và tiện ích.
- Sắp xếp kết quả, xem phân trang.
- Xem hồ sơ cơ sở lưu trú, ảnh, tiện ích, liên hệ và đánh giá.
- Xem vị trí trên bản đồ Leaflet/OpenStreetMap và lớp vệ tinh.
- Nhận gợi ý tương tự dựa trên khu vực, loại hình và mức giá.
- Đăng ký, đăng nhập và gửi đánh giá.
- Đặt lại mật khẩu bằng mã gửi đến email đăng ký (bao gồm Gmail) hoặc số di động Việt Nam đã xác minh.
- Hỏi chatbot **Tư vấn lưu trú** để tìm chỗ ở theo khu vực, điểm tham quan, ngân sách hoặc tiện ích và tra cứu thông tin liên hệ. Chatbot dùng danh mục đã xác minh của VinhLongStay và giữ tiêu chí giữa các câu hỏi trong một phiên. Chọn **Tìm mới** để xóa bộ lọc hội thoại.

### Quản trị viên

- Quản lý cơ sở lưu trú và trạng thái hiển thị.
- Quản lý người dùng.
- Kiểm duyệt đánh giá.
- Lưu điểm Google, số lượt đánh giá, URL hồ sơ Google và thời điểm đối chiếu; có thể gỡ dữ liệu khi phát hiện gán nhầm cơ sở.
- Xem số liệu tổng quan.

## Công nghệ

- PHP 8.1+ và PDO; cần bật extension `pdo_mysql` và `mbstring`
- MySQL/MariaDB (XAMPP)
- Bootstrap 5, Bootstrap Icons
- Leaflet.js và các lớp bản đồ
- HTML, CSS, JavaScript

## Cài đặt và chạy cục bộ

### Yêu cầu

- PHP 8.1 trở lên, bật extensions `pdo_mysql` và `mbstring`.
- MySQL 8+ hoặc MariaDB 10.4+.
- Apache (XAMPP) hoặc PHP built-in server.

### Cài bằng XAMPP

1. Chép dự án vào thư mục Apache document root, thường là `C:\xampp\htdocs\doanchuyennganh`. Có thể dùng thư mục khác; URL bên dưới phải khớp tên/thư mục dự án.
2. Bật Apache và MySQL trong XAMPP; xác nhận PHP XAMPP từ 8.1 trở lên và bật `pdo_mysql`, `mbstring` (trong XAMPP Shell chạy `php -v` và `php -m`).
3. Mở `http://localhost/phpmyadmin`.
4. Trên **database mới**, import lần lượt `database/schema.sql` và `database/seed.sql`. Seed chứa 13 khu vực và 24 hồ sơ. Sau riêng bước này danh sách gợi ý còn trống vì seed chưa nạp điểm Google.
5. Kiểm tra kết nối trong `config/config.php`. Từ thư mục dự án, chạy `C:\xampp\php\php.exe setup/import_hotel_media.php`, sau đó chạy `C:\xampp\php\php.exe setup/import_hotel_supplement.php` để nạp nguồn và điểm đối chiếu.
6. Trong phpMyAdmin, import lần lượt ba tệp trong `database/migrations/`: `20261121_import_maps_profiles.sql`, `20261121_import_bentre_hotels.sql` và `20261121_anbinh_nearby_stays.sql`. Ba tệp này bổ sung hồ sơ có tọa độ cho phần bản đồ và tìm theo khoảng cách.
7. Mở `http://localhost/doanchuyennganh/public/`. Chạy `tests/helpers_test.php`, `tests/recommendation_rating_test.php` và `tests/recommendation_logic_test.php` bằng PHP XAMPP để kiểm tra. Bộ kiểm thử logic cần quyền tạo bảng tạm trong phiên kiểm thử.

Dự án dùng `public/` làm document root ứng dụng. URL trên phù hợp khi đặt nguyên dự án trong `htdocs`; không mở `app/` hoặc `config/` trực tiếp qua web. `php -S` chạy từ terminal có thể dùng PHP khác XAMPP, nên kiểm tra version và extensions của đúng PHP đang chạy server.

### Bật trợ lý AI tư vấn lưu trú

Bật extension PHP `curl` và đặt `OPENAI_API_KEY` trong môi trường của PHP/Apache. Mô hình mặc định là `gpt-5.4-mini` và có thể đổi bằng `STAY_CHAT_AI_MODEL`. Máy chạy Apache cần kết nối HTTPS đến OpenAI. Có thể đặt cấu hình cục bộ trong tệp `config/local.php` đã được Git bỏ qua.

```php
<?php
return [
    'stay_chat_ai' => [
        'api_key' => 'ĐIỀN_KHÓA_API_CỦA_BẠN',
        'model' => 'gpt-5.4-mini',
        'daily_requests' => 120,
    ],
];
```

Nếu đã có `config/local.php`, thêm riêng mục `stay_chat_ai` vào mảng hiện có. Giá trị môi trường được ưu tiên. Mỗi câu hỏi dùng tối đa hai yêu cầu API. Giới hạn mặc định là 120 yêu cầu API mỗi ngày cho một máy chủ. PHP lưu bộ đếm trong `storage/stay-chat-quota.json`. Nếu thiếu khóa, hết giới hạn hoặc AI tạm thời lỗi, chatbot dùng tra cứu của website.

AI xử lý tối đa bốn lượt trao đổi gần nhất và chỉ tra cứu dữ liệu công khai của VinhLongStay. Khách liên hệ trực tiếp cơ sở lưu trú khi cần đặt chỗ. Chọn **Tìm mới** để xóa ngữ cảnh của phiên tư vấn.

### Dữ liệu đặt phòng cũ

Chức năng đặt phòng đã được gỡ khỏi giao diện và các đường dẫn `booking`, `admin_bookings` trả về 404. Cấu trúc và dữ liệu đặt phòng cũ vẫn được giữ trong database để bảo toàn lịch sử.

### Bật khôi phục mật khẩu qua email và SMS

1. Với cơ sở dữ liệu đã cài, import một lần tệp `database/migrations/20261126_password_recovery.sql` vào đúng database. Với cài đặt mới, các bảng và cột cần thiết đã có trong `database/schema.sql`.
2. Bật extension `curl` trong PHP chạy web và thiết lập các biến môi trường cho tiến trình PHP/Apache. Khởi động lại tiến trình sau khi cấu hình. Giữ thông tin xác thực ngoài repository.

| Kênh | Biến môi trường |
| --- | --- |
| Gmail SMTP | `RECOVERY_GMAIL_USER` là địa chỉ Gmail gửi thư. `RECOVERY_GMAIL_APP_PASSWORD` là mật khẩu ứng dụng của tài khoản đã bật xác minh hai bước. |
| SMS Twilio | `RECOVERY_TWILIO_ACCOUNT_SID`, `RECOVERY_TWILIO_AUTH_TOKEN` và `RECOVERY_TWILIO_MESSAGING_SERVICE_SID`. Messaging Service cần có cấu hình gửi đến số Việt Nam (`+84`). |

Khi chạy cục bộ, bạn cũng có thể đặt cấu hình trong `config/local.php` bằng cách trả về mảng PHP có khóa `recovery`. Các khóa con là `gmail_user`, `gmail_app_password`, `twilio_account_sid`, `twilio_auth_token` và `twilio_messaging_service_sid`. Git bỏ qua tệp này và ứng dụng ưu tiên các biến môi trường có giá trị.

Xem [hướng dẫn tạo mật khẩu ứng dụng của Google](https://support.google.com/accounts/answer/185833) và [hướng dẫn gửi SMS qua Messaging Service của Twilio](https://www.twilio.com/docs/messaging/api/message-resource).

Người dùng có thể nhập số điện thoại khi đăng ký và xác minh sau khi đăng nhập trên cùng trình duyệt. Họ cũng có thể thêm số tại **Tài khoản của tôi → Xác minh số điện thoại khôi phục**. Khi quên mật khẩu, họ chọn **Quên mật khẩu?**, yêu cầu mã và xác minh mã. Ô mật khẩu mới chỉ hiện sau khi mã được xác minh trên cùng trình duyệt. Mã dùng một lần, hết hạn sau 10 phút hoặc sau 5 lần nhập sai. Phiên đăng nhập cũ hết hiệu lực khi đổi mật khẩu thành công.

### Nâng cấp cơ sở dữ liệu đã có

Trước khi nâng cấp, tạo bản sao lưu đầy đủ:

Windows/XAMPP Shell hoặc CMD (đảm bảo `mysqldump` có trong `PATH`; nếu không, gọi `C:\xampp\mysql\bin\mysqldump.exe`):

```cmd
mysqldump -u root -p vinhlong_hotel > vinhlong_hotel_before_cleanup.sql
```

Trên Bash tương thích, dùng `mysqldump -u root -p vinhlong_hotel > vinhlong_hotel_before_cleanup.sql`.

Chỉ nâng cấp database có cấu trúc nền tương ứng; không import lại `schema.sql` lên database đang dùng. Sau khi backup, chạy theo thứ tự:

1. `20261019_add_provinces.sql` nếu database chưa có bảng `tinh` và `khu_vuc.tinh_id`.
2. `20261114_vinh_long_only_and_price_cleanup.sql` để chuyển khu vực thuộc Bến Tre/Trà Vinh cũ về tỉnh Vĩnh Long. Migration giữ bản ghi tỉnh cũ ở trạng thái ngừng hoạt động và không sửa/xóa khách sạn, đánh giá hay giá.
3. `20261120_image_provenance_and_listing_verification.sql` để thêm trạng thái xác minh và provenance. Ảnh/tọa độ cũ mặc định chờ xác minh.
4. `20261121_seed_verified_vinh_long_stays.sql` để cập nhật danh sách cơ sở có nguồn chính thức và ẩn hồ sơ minh họa chưa xác minh khỏi trang công khai. Migration giữ các hồ sơ cũ trong quản trị.

Migration `20261120` không idempotent; không chạy lặp lại sau khi đã áp dụng. Migration danh sách `20261121` có thể chạy lại, nhưng không cần nếu đã cập nhật. Cơ sở dữ liệu của phiên bản hiện tại đã nhận hai migration này. Dữ liệu khách sạn lấy từ [danh sách cơ sở lưu trú Cổng thông tin tỉnh Vĩnh Long](https://vinhlong.gov.vn/du-khach-old/khach-san-nha-nghi); một số hồ sơ có thêm [bài công bố xếp hạng của Cổng thông tin du lịch tỉnh](https://vinhlongtourist.vn/en/detailnews/?id=news_69119&t=khach-san-nhat-phuong-diem-luu-tru-dat-tieu-chuan-1-sao-tai-vinh-long).

Khi nhập ảnh, lưu riêng URL nguồn, đường dẫn file cục bộ, giấy phép và trạng thái đối chiếu; không suy ra ảnh thuộc khách sạn chỉ từ slug hoặc tên tệp. Có thể dùng `database/PHOTO_DATA_PROVENANCE_TEMPLATE.json` làm mẫu ghi nhận, nhưng dữ liệu trong mẫu không phải bằng chứng xác minh.

### Chạy PHP built-in server

Tạo database và import schema/seed trước, sau đó:

```powershell
cd "D:\0 DoAnChuyenNganh\doanchuyennganh"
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
├── database/               # Schema, dữ liệu mẫu và migration
├── public/                 # Entry point, CSS, JavaScript, uploads
├── progress-report/        # Báo cáo tiến độ hàng tuần
├── setup/                  # Hướng dẫn/cấu hình cài đặt
├── thesis/                 # Tài liệu đồ án
└── README.md
```

## Gợi ý Content-Based Filtering

Trên trang chi tiết, ứng viên phải đủ điều kiện xuất hiện trong danh sách, khác khách sạn đang xem và cùng khu vực hoặc cùng loại hình. Điểm tương đồng bằng tổng ba thành phần.

| Thành phần | Số điểm |
|---|---:|
| Cùng khu vực | 3 |
| Cùng loại hình | 2 |
| Cả hai giá khởi điểm đã xác minh, lớn hơn 0 và chênh dưới 200.000 đồng | 1 |

Lấy tối đa bốn cơ sở theo điểm giảm dần. Nếu bằng điểm, ưu tiên điểm trung bình đánh giá đã duyệt trên website (loại tài khoản mẫu), sau đó ưu tiên ID nhỏ hơn. Mục “Gần đây” dùng khoảng cách Haversine trong 20 km, độc lập với điểm tương đồng.

Trang chủ ưu tiên tối đa 10 bộ lọc tìm kiếm gần đây trong phiên. Mỗi bộ lọc đóng góp một lượt cho mỗi khách sạn trong 50 kết quả đầu. Khi bằng lượt, ưu tiên lần tìm gần nhất và giữ thứ tự kết quả của lần đó. Nếu chưa có gợi ý từ tìm kiếm, hệ thống dùng 10 lượt xem gần đây của tài khoản đã đăng nhập. Nhánh này cộng 3 điểm khi trùng một khu vực đã xem, 2 điểm khi trùng một loại hình và 1 điểm khi giá xác minh chênh dưới 300.000 đồng so với trung bình giá xác minh trong lịch sử. Hệ thống loại các khách sạn trong 10 lượt xem này. Khi cả hai nhánh đều trống, trang chủ hiện cơ sở nổi bật.

## Bản đồ và dữ liệu

- Điểm Google được hiển thị riêng với hạng khách sạn do cơ quan du lịch công nhận và đánh giá nội bộ. Đây là bản ghi có thời điểm đối chiếu, không phải đồng bộ thời gian thực. Gói nhập từ `hotel_verified_media.json` cung cấp điểm cho 8 hồ sơ; các cơ sở chưa xác minh được tiếp tục để trống.
- Bộ ảnh nguồn cơ sở và dữ liệu Google nằm tại `database/hotel_verified_media.json`. 13 ảnh được lấy từ website của 5 cơ sở/đơn vị vận hành (Sài Gòn Vĩnh Long, Cửu Long Tourist, Bến Tre Riverside, Huỳnh Thảo, Diamond Stars). Bản quyền ảnh thuộc đơn vị công bố; nguồn công khai không đồng nghĩa giấy phép mở. Giao diện liên kết về nguồn.
- Khi nâng cấp DB đã có, backup rồi áp dụng một lần `database/migrations/20261121_google_hotel_ratings.sql`. Sau đó chạy `php setup/import_hotel_media.php --dry-run`, rồi `php setup/import_hotel_media.php`. Với cài mới, thực hiện các bước trong mục “Cài bằng XAMPP”; script kiểm tra đúng tên/slug và file ảnh, chạy trong transaction, có thể chạy lại mà không nhân đôi ảnh. Các file ảnh tương ứng phải có trong `public/assets/hotels/verified/`.
- Danh mục điểm đến do `DestinationCatalog` quản lý và chỉ chứa địa điểm trong Vĩnh Long. Truy vấn giới hạn theo các địa bàn đang hoạt động trong bảng `tinh`; seed phân nhóm theo Vĩnh Long, Trà Vinh và Bến Tre.
- Bản đồ Google Maps nhúng dùng truy vấn từ danh mục, không cần API key. Google vẫn cho người xem di chuyển ra ngoài tỉnh; website không thể khóa địa giới hoặc kiểm soát mọi kết quả lân cận của Google. Giới hạn trong tỉnh được áp dụng cho danh mục và danh sách khách sạn của hệ thống.
- Ảnh điểm đến lưu tại `public/assets/destinations/`; tác giả, trang nguồn và giấy phép ghi trong `DestinationCatalog` và mục “Nguồn thông tin & ảnh điểm đến” trên website. Các ảnh CC BY-SA 3.0/CC0 được thu nhỏ từ Wikimedia Commons và cắt khung khi hiển thị; không dùng làm ảnh khách sạn.
- Leaflet được nạp từ CDN; lớp nền bản đồ do nhà cung cấp tương ứng phục vụ.
- Marker chỉ hiện khi tọa độ có trạng thái xác minh và nguồn.
- Giá, tiện ích và ảnh chỉ hiện sau khi lưu nguồn; ảnh yêu cầu thêm thông tin quyền sử dụng.
- Hồ sơ khách sạn đã đối chiếu tên/địa chỉ/điện thoại/hạng sao từ nguồn tỉnh; không phải xác nhận giá/phòng trống theo ngày.

## Tiến độ đồ án

Báo cáo tiến độ hàng tuần sẽ được lưu trong `progress-report/`. Nhật ký Git được cập nhật theo từng phần việc để thể hiện quá trình phát triển.

## Bảo mật và dữ liệu cá nhân

Không đưa mật khẩu thật, token, thông tin cá nhân nhạy cảm hoặc cấu hình máy cá nhân lên repository. Thông tin email/điện thoại liên hệ trong README cần được sinh viên tự cập nhật trước khi repository được công khai.

## Giấy phép

Đồ án phục vụ mục đích học tập. Hình ảnh mẫu bên ngoài thuộc quyền của nguồn cung cấp tương ứng.
