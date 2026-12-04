-- Dữ liệu mẫu - tỉnh Vĩnh Long
USE vinhlong_hotel;

SET NAMES utf8mb4;

-- Tỉnh
INSERT INTO tinh (id, ma_tinh, ten, trang_thai, thu_tu) VALUES
(1, 'vinh-long', 'Vĩnh Long', 1, 1),
(2, 'tra-vinh',  'Trà Vinh',  1, 2),
(3, 'ben-tre',   'Bến Tre',   1, 3);

-- Khu vực hiện có; chỉ ghi khu vực tổng quát cho listing đã tìm thấy
INSERT INTO khu_vuc (id, tinh_id, ten, mo_ta, thu_tu) VALUES
(1, 1, 'TP. Vĩnh Long', NULL, 1),
(2, 1, 'Long Hồ', NULL, 2),
(3, 1, 'Mang Thít', NULL, 3),
(4, 1, 'Bình Minh', NULL, 4),
(5, 1, 'Vũng Liêm', NULL, 5),
(6, 1, 'Tam Bình', NULL, 6),
(9, 1, 'Phường Long Châu', NULL, 9),
(10, 1, 'Phường Phước Hậu', NULL, 10),
(11, 1, 'Phường Tân Ngãi', NULL, 11),
(12, 2, 'Phường Trà Vinh', NULL, 12),
(13, 3, 'Phường Bến Tre', NULL, 13),
(14, 3, 'Phường An Hội', NULL, 14),
(15, 2, 'Phường Nguyệt Hóa', NULL, 15);

-- Loại hình
INSERT INTO loai_hinh (ten, icon) VALUES
('Khách sạn', '🏨'),
('Homestay',  '🏡'),
('Resort',    '🌴'),
('Nhà nghỉ',  '🛏️'),
('Cơ sở lưu trú', '📍');

-- Tiện ích
INSERT INTO tien_ich (ten, icon) VALUES
('WiFi miễn phí',    '📶'),
('Điều hòa',         '❄️'),
('Bãi đỗ xe',        '🅿️'),
('Bữa sáng',         '🍳'),
('Hồ bơi',           '🏊'),
('Đưa đón sân bay',  '🚌'),
('Phòng gym',        '💪'),
('Nhà hàng',         '🍽️'),
('Lễ tân 24/7',      '🕐'),
('Vườn cây',         '🌿'),
('Xe đạp cho thuê',  '🚲'),
('View sông',        '🌊'),
('Dịch vụ giặt ủi',  '🧺'),
('Cho phép thú cưng', '🐾'),
('Bếp trong một số phòng', '🍳'),
('Dịch vụ Spa', '🧖'),
('Bồn tắm nước nóng', '🛁'),
('Quán cà phê', '☕'),
('Quầy bar', '🍸'),
('Dịch vụ phòng', '🛎️'),
('Cho thuê xe', '🚗'),
('Massage', '💆'),
('Dọn phòng hằng ngày', '🧹'),
('Sân chơi', '🛝'),
('Minibar', '🥤'),
('Dịch vụ hỗ trợ khách', '🧳'),
('Phòng gia đình', '👨‍👩‍👧‍👦'),
('Phòng xông hơi', '♨️');

-- Tài khoản admin
INSERT INTO nguoi_dung (ho_ten, email, mat_khau, vai_tro, tai_khoan_mau) VALUES
('Quản trị viên', 'admin@vinhlong.local', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin', 0),
('Người dùng mẫu','user@vinhlong.local',  '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'user', 1);

-- Các hồ sơ dưới đây lấy tên, địa chỉ, điện thoại và hạng sao từ danh sách chính thức.
-- Giá, ảnh, tiện ích và tọa độ được để trống vì chưa có nguồn phù hợp/giấy phép ảnh.
INSERT INTO khach_san (khu_vuc_id, loai_hinh_id, ten, slug, dia_chi, mo_ta, dien_thoai, gia_tu, so_sao, hinh_chinh, hien_thi, thong_tin_trang_thai, thong_tin_nguon, thong_tin_xac_minh_luc) VALUES
(9, 1, 'Khách sạn Sài Gòn Vĩnh Long', 'khach-san-sai-gon-vinh-long', 'Số 02 Trưng Nữ Vương, Phường Long Châu, tỉnh Vĩnh Long', 'Tên, địa chỉ, điện thoại và hạng sao được đối chiếu với danh sách cơ sở lưu trú do tỉnh Vĩnh Long công bố. Giá, ảnh và tiện ích chưa được xác minh.', '02703879988', 0, 4, NULL, 1, 'da_xac_minh', 'https://vinhlong.gov.vn/du-khach-old/khach-san-nha-nghi', NOW()),
(9, 1, 'Khách sạn Cửu Long', 'hotel-cuu-long', 'Số 2, đường Phan Bội Châu, Phường Long Châu, tỉnh Vĩnh Long', 'Tên, địa chỉ và hạng sao được đối chiếu với danh sách cơ sở lưu trú do tỉnh Vĩnh Long công bố. Giá, ảnh và tiện ích chưa được xác minh.', NULL, 0, 3, NULL, 1, 'da_xac_minh', 'https://vinhlong.gov.vn/du-khach-old/khach-san-nha-nghi | https://vinhlongtourist.vn/vi/khachsancuulong', NOW()),
(9, 1, 'Khách sạn Ngũ Long', 'khach-san-ngu-long', 'Số 34 Trưng Nữ Vương, Phường Long Châu, tỉnh Vĩnh Long', 'Tên, địa chỉ, điện thoại và hạng sao được đối chiếu với danh sách cơ sở lưu trú do tỉnh Vĩnh Long công bố. Giá, ảnh và tiện ích chưa được xác minh.', '02703827147', 0, 2, NULL, 1, 'da_xac_minh', 'https://vinhlong.gov.vn/du-khach-old/khach-san-nha-nghi', NOW()),
(9, 1, 'Khách sạn Cửu Long A', 'khach-san-cuu-long-a', 'Số 01 đường 1 tháng 5, Phường Long Châu, tỉnh Vĩnh Long', 'Tên, địa chỉ, điện thoại và hạng sao được đối chiếu với danh sách cơ sở lưu trú do tỉnh Vĩnh Long công bố. Giá, ảnh và tiện ích chưa được xác minh.', '02703838956', 0, 2, NULL, 1, 'da_xac_minh', 'https://vinhlong.gov.vn/du-khach-old/khach-san-nha-nghi', NOW()),
(9, 1, 'Khách sạn Ngũ Long Hai', 'khach-san-ngu-long-hai', 'Số 36 Trưng Nữ Vương, Phường Long Châu, tỉnh Vĩnh Long', 'Tên, địa chỉ, điện thoại và hạng sao được đối chiếu với danh sách cơ sở lưu trú do tỉnh Vĩnh Long công bố. Giá, ảnh và tiện ích chưa được xác minh.', '02703862345', 0, 2, NULL, 1, 'da_xac_minh', 'https://vinhlong.gov.vn/du-khach-old/khach-san-nha-nghi', NOW()),
(9, 1, 'Khách sạn Minh Khuê', 'khach-san-minh-khue', 'Số 38 Trưng Nữ Vương, Phường Long Châu, tỉnh Vĩnh Long', 'Tên, địa chỉ, điện thoại và hạng sao được đối chiếu với danh sách cơ sở lưu trú do tỉnh Vĩnh Long công bố. Giá, ảnh và tiện ích chưa được xác minh.', '02703826688', 0, 2, NULL, 1, 'da_xac_minh', 'https://vinhlong.gov.vn/du-khach-old/khach-san-nha-nghi', NOW()),
(9, 1, 'Khách sạn Ngọc Hưng', 'khach-san-ngoc-hung-long-chau', 'Số 62/9 Võ Văn Kiệt, Phường Long Châu, tỉnh Vĩnh Long', 'Tên, địa chỉ, điện thoại và hạng sao được đối chiếu với danh sách cơ sở lưu trú do tỉnh Vĩnh Long công bố. Giá, ảnh và tiện ích chưa được xác minh.', '02703837989', 0, 2, NULL, 1, 'da_xac_minh', 'https://vinhlong.gov.vn/du-khach-old/khach-san-nha-nghi', NOW()),
(9, 1, 'Khách sạn Xuân Hương', 'khach-san-xuan-huong', 'Số 245A Phạm Hùng, Phường Long Châu, tỉnh Vĩnh Long', 'Tên, địa chỉ, điện thoại và hạng sao được đối chiếu với danh sách cơ sở lưu trú do tỉnh Vĩnh Long công bố. Giá, ảnh và tiện ích chưa được xác minh.', '02703823350', 0, 2, NULL, 1, 'da_xac_minh', 'https://vinhlong.gov.vn/du-khach-old/khach-san-nha-nghi', NOW()),
(9, 1, 'Khách sạn Phước Thành IV', 'khach-san-phuoc-thanh-iv', 'Số 16-20 Nguyễn Huệ, Phường Long Châu, tỉnh Vĩnh Long', 'Tên, địa chỉ, điện thoại và hạng sao được đối chiếu với danh sách cơ sở lưu trú do tỉnh Vĩnh Long công bố. Giá, ảnh và tiện ích chưa được xác minh.', '02703868779', 0, 2, NULL, 1, 'da_xac_minh', 'https://vinhlong.gov.vn/du-khach-old/khach-san-nha-nghi', NOW()),
(9, 1, 'Khách sạn Ngôi Sao', 'khach-san-ngoi-sao-long-chau', 'Số 81A Trưng Nữ Vương, Phường Long Châu, tỉnh Vĩnh Long', 'Tên, địa chỉ, điện thoại và hạng sao được đối chiếu với danh sách cơ sở lưu trú do tỉnh Vĩnh Long công bố. Giá, ảnh và tiện ích chưa được xác minh.', '02703836151', 0, 1, NULL, 1, 'da_xac_minh', 'https://vinhlong.gov.vn/du-khach-old/khach-san-nha-nghi', NOW()),
(9, 1, 'Khách sạn Ngũ Long Tam', 'khach-san-ngu-long-tam', 'Số 83 Trưng Nữ Vương, Phường Long Châu, tỉnh Vĩnh Long', 'Tên, địa chỉ, điện thoại và hạng sao được đối chiếu với danh sách cơ sở lưu trú do tỉnh Vĩnh Long công bố. Giá, ảnh và tiện ích chưa được xác minh.', '02706266668', 0, 1, NULL, 1, 'da_xac_minh', 'https://vinhlong.gov.vn/du-khach-old/khach-san-nha-nghi', NOW()),
(10, 1, 'Khách sạn Kim Chi Hoàng Gia', 'khach-san-kim-chi-hoang-gia', 'Số 53F12, 53F13, 53F14 Phạm Thái Bường, khóm 1, Phường Phước Hậu, tỉnh Vĩnh Long', 'Tên, địa chỉ, điện thoại và hạng sao được đối chiếu với danh sách cơ sở lưu trú do tỉnh Vĩnh Long công bố. Giá, ảnh và tiện ích chưa được xác minh.', '0388799049', 0, 3, NULL, 1, 'da_xac_minh', 'https://vinhlong.gov.vn/du-khach-old/khach-san-nha-nghi', NOW()),
(10, 1, 'Khách sạn Tài Nguyên', 'khach-san-tai-nguyen', 'Số 60/12 đường Mậu Thân, Phường Phước Hậu, tỉnh Vĩnh Long', 'Tên, địa chỉ, điện thoại và hạng sao được đối chiếu với danh sách cơ sở lưu trú do tỉnh Vĩnh Long công bố. Giá, ảnh và tiện ích chưa được xác minh.', '02703827235', 0, 2, NULL, 1, 'da_xac_minh', 'https://vinhlong.gov.vn/du-khach-old/khach-san-nha-nghi', NOW()),
(10, 1, 'Khách sạn Ba Đức', 'khach-san-ba-duc', 'Số 67/26B đường Phó Cơ Điều, Phường Phước Hậu, tỉnh Vĩnh Long', 'Tên, địa chỉ, điện thoại và hạng sao được đối chiếu với danh sách cơ sở lưu trú do tỉnh Vĩnh Long công bố. Giá, ảnh và tiện ích chưa được xác minh.', '02703828555', 0, 1, NULL, 1, 'da_xac_minh', 'https://vinhlong.gov.vn/du-khach-old/khach-san-nha-nghi', NOW()),
(10, 1, 'Khách sạn Hoàng Khiêm', 'khach-san-hoang-khiem', 'Số 88/1 Phạm Thái Bường, khóm 1, Phường Phước Hậu, tỉnh Vĩnh Long', 'Tên, địa chỉ, điện thoại và hạng sao được đối chiếu với danh sách cơ sở lưu trú do tỉnh Vĩnh Long công bố. Giá, ảnh và tiện ích chưa được xác minh.', '02706250169', 0, 1, NULL, 1, 'da_xac_minh', 'https://vinhlong.gov.vn/du-khach-old/khach-san-nha-nghi', NOW()),
(11, 1, 'Khách sạn Trường An', 'khach-san-truong-an', 'Số 29 Quốc lộ 1A, Thuận An, Phường Tân Ngãi, tỉnh Vĩnh Long', 'Tên, địa chỉ, điện thoại và hạng sao được đối chiếu với danh sách cơ sở lưu trú do tỉnh Vĩnh Long công bố. Giá, ảnh và tiện ích chưa được xác minh.', '02703815241', 0, 2, NULL, 1, 'da_xac_minh', 'https://vinhlong.gov.vn/du-khach-old/khach-san-nha-nghi', NOW()),
(2, 1, 'Khách sạn Nhật Phương', 'khach-san-nhat-phuong', 'Số 197/15, ấp Long Thuận, Xã Long Hồ, tỉnh Vĩnh Long', 'Tên, địa chỉ, điện thoại và hạng sao được đối chiếu với danh sách cơ sở lưu trú do tỉnh Vĩnh Long công bố. Giá, ảnh và tiện ích chưa được xác minh.', '02703963290', 0, 1, NULL, 1, 'da_xac_minh', 'https://vinhlong.gov.vn/du-khach-old/khach-san-nha-nghi | https://vinhlongtourist.vn/en/detailnews/?id=news_69119&t=khach-san-nhat-phuong-diem-luu-tru-dat-tieu-chuan-1-sao-tai-vinh-long', NOW()),
(2, 2, 'Mekong Riverside Homestay', 'mekong-riverside-homestay', 'Số 145A/11, ấp Bình Lương, Xã Long Hồ, tỉnh Vĩnh Long', 'Tên, địa chỉ, điện thoại và hạng sao được đối chiếu với danh sách cơ sở lưu trú do tỉnh Vĩnh Long công bố. Giá, ảnh và tiện ích chưa được xác minh.', '02703858694', 0, 1, NULL, 1, 'da_xac_minh', 'https://vinhlong.gov.vn/du-khach-old/khach-san-nha-nghi', NOW()),
(2, 2, 'Nam Thành Homestay', 'nam-thanh-homestay', 'Số 172/9, ấp Bình Lương, Xã Long Hồ, tỉnh Vĩnh Long', 'Tên, địa chỉ, điện thoại và hạng sao được đối chiếu với danh sách cơ sở lưu trú do tỉnh Vĩnh Long công bố. Giá, ảnh và tiện ích chưa được xác minh.', '02703858883', 0, 1, NULL, 1, 'da_xac_minh', 'https://vinhlong.gov.vn/du-khach-old/khach-san-nha-nghi', NOW()),
(13, 3, 'Bến Tre Riverside Resort', 'ben-tre-riverside-resort', 'Số 708 đường Nguyễn Văn Tư, Phường Bến Tre, tỉnh Vĩnh Long', 'Tên, địa chỉ và điện thoại được đối chiếu với danh sách cơ sở lưu trú do tỉnh Vĩnh Long công bố. Giá, hạng sao, ảnh và tiện ích chưa được xác minh.', '02753545454', 0, 0, NULL, 1, 'da_xac_minh', 'https://vinhlong.gov.vn/du-khach-old/khach-san-nha-nghi', NOW()),
(13, 1, 'Khách sạn Huỳnh Thảo', 'khach-san-huynh-thao', 'Số 69C Đồng Văn Cống, Phường Bến Tre, tỉnh Vĩnh Long', 'Tên, địa chỉ và điện thoại được đối chiếu với danh sách cơ sở lưu trú do tỉnh Vĩnh Long công bố. Giá, hạng sao, ảnh và tiện ích chưa được xác minh.', '02753617617', 0, 0, NULL, 1, 'da_xac_minh', 'https://vinhlong.gov.vn/du-khach-old/khach-san-nha-nghi', NOW()),
(14, 1, 'Khách sạn Diamond Stars', 'khach-san-diamond-stars', 'Số 140 đường Hùng Vương, Phường An Hội, tỉnh Vĩnh Long', 'Tên, địa chỉ và điện thoại được đối chiếu với danh sách cơ sở lưu trú do tỉnh Vĩnh Long công bố. Giá, hạng sao, ảnh và tiện ích chưa được xác minh.', '02753748888', 0, 0, NULL, 1, 'da_xac_minh', 'https://vinhlong.gov.vn/du-khach-old/khach-san-nha-nghi', NOW()),
(12, 1, 'Khách sạn Sanh Phúc', 'khach-san-sanh-phuc', 'Số 419 Đồng Khởi, Phường Trà Vinh, tỉnh Vĩnh Long', 'Tên, địa chỉ và điện thoại được đối chiếu với danh sách cơ sở lưu trú do tỉnh Vĩnh Long công bố. Giá, hạng sao, ảnh và tiện ích chưa được xác minh.', '02943737999', 0, 0, NULL, 1, 'da_xac_minh', 'https://vinhlong.gov.vn/du-khach-old/khach-san-nha-nghi', NOW()),
(15, 1, 'Khách sạn Cửu Long (Trà Vinh)', 'khach-san-cuu-long-tra-vinh', 'Số 999 Nguyễn Thị Minh Khai, Phường Nguyệt Hóa, tỉnh Vĩnh Long', 'Tên, địa chỉ và điện thoại được đối chiếu với danh sách cơ sở lưu trú do tỉnh Vĩnh Long công bố. Giá, hạng sao, ảnh và tiện ích chưa được xác minh.', '02943862615', 0, 0, NULL, 1, 'da_xac_minh', 'https://vinhlong.gov.vn/du-khach-old/khach-san-nha-nghi', NOW());
