-- Dữ liệu mẫu - tỉnh Vĩnh Long
USE vinhlong_hotel;

SET NAMES utf8mb4;

-- Khu vực
INSERT INTO khu_vuc (ten, mo_ta, thu_tu) VALUES
('TP. Vĩnh Long',  'Trung tâm thành phố, gần chợ, bến tàu',          1),
('Long Hồ',        'Vườn cây, homestay ven sông, cù lao An Bình',     2),
('Mang Thít',      'Làng gạch gốm trăm năm, du lịch sinh thái',       3),
('Bình Minh',      'Cầu Mỹ Thuận, chợ đêm, ẩm thực miền Tây',        4),
('Vũng Liêm',      'Nông nghiệp, yên tĩnh, trải nghiệm địa phương',   5),
('Tam Bình',       'Thiên nhiên, sông nước, homestay giá bình dân',    6);

-- Loại hình
INSERT INTO loai_hinh (ten, icon) VALUES
('Khách sạn', '🏨'),
('Homestay',  '🏡'),
('Resort',    '🌴'),
('Nhà nghỉ',  '🛏️');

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
('View sông',        '🌊');

-- Tài khoản admin
INSERT INTO nguoi_dung (ho_ten, email, mat_khau, vai_tro) VALUES
('Quản trị viên', 'admin@vinhlong.local', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin'),
('Người dùng mẫu','user@vinhlong.local',  '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'user');

-- Khách sạn mẫu (12 cơ sở)
INSERT INTO khach_san (khu_vuc_id,loai_hinh_id,ten,slug,dia_chi,mo_ta,gia_tu,so_sao,lat,lon,hinh_chinh,dien_thoai) VALUES
(1,1,'Hotel Cửu Long','hotel-cuu-long',
 '21 Phạm Thái Bường, P.4, TP. Vĩnh Long',
 'Khách sạn 3 sao ngay trung tâm TP. Vĩnh Long, view sông Mekong, phòng tiêu chuẩn đến deluxe. Gần chợ Vĩnh Long, UBND tỉnh và các điểm tham quan.',
 650000,3,10.2537,105.9722,
 'https://images.unsplash.com/photo-1566073771259-6a8506099945?w=800','0270 3822 xxx'),

(1,1,'Khách sạn Vĩnh Long 2','ks-vinh-long-2',
 '28 Lê Thái Tổ, P.1, TP. Vĩnh Long',
 'Khách sạn 2 sao giá hợp lý, thuận tiện di chuyển, sạch sẽ thoáng mát. Phù hợp khách công tác và du lịch ngắn ngày.',
 420000,2,10.2561,105.9701,
 'https://images.unsplash.com/photo-1551882547-ff40c63fe5fa?w=800','0270 3820 xxx'),

(1,1,'Grand Hotel Mekong','grand-hotel-mekong',
 '5 Tháng 5, P.1, TP. Vĩnh Long',
 'Khách sạn sang trọng nhất trung tâm Vĩnh Long. Hồ bơi ngoài trời, nhà hàng buffet sáng, spa và phòng họp hiện đại.',
 1200000,4,10.2548,105.9735,
 'https://images.unsplash.com/photo-1520250497591-112f2f40a3f4?w=800','0270 3818 xxx'),

(2,2,'Mekong Riverside Homestay','mekong-riverside-homestay',
 'Ấp Bình Hòa, Long Hồ, Vĩnh Long',
 'Homestay yên bình bên sông Cổ Chiên, vườn cây ăn trái bạt ngàn. Trải nghiệm đời sống miệt vườn thực thụ, thuyền kayak, xe đạp miễn phí.',
 350000,0,10.2260,105.9580,
 'https://images.unsplash.com/photo-1510798831971-661eb04b3739?w=800','0938 xxx xxx'),

(2,2,'Cù Lao An Bình Homestay','cu-lao-an-binh-homestay',
 'Cù lao An Bình, Long Hồ, Vĩnh Long',
 'Nhà vườn truyền thống trên cù lao An Bình xanh mát. Buổi sáng ăn bữa sáng nhà quê, chiều chèo thuyền trong các kênh rạch nhỏ.',
 280000,0,10.2180,105.9430,
 'https://images.unsplash.com/photo-1596178065887-1198b6148b2b?w=800','0913 xxx xxx'),

(2,3,'Mekong Garden Resort','mekong-garden-resort',
 'Đường tỉnh 902, Long Hồ, Vĩnh Long',
 'Resort sinh thái ven sông, bungalow gỗ đặc trưng, hồ bơi tràn, nhà hàng đặc sản miền Tây. Lý tưởng nghỉ dưỡng cuối tuần cùng gia đình.',
 850000,4,10.2300,105.9650,
 'https://images.unsplash.com/photo-1571003123894-1f0594d2b5d9?w=800','0270 3810 xxx'),

(3,2,'Gạch Cổ Mang Thít Homestay','gach-co-mang-thit-homestay',
 'TT. Mang Thít, Mang Thít, Vĩnh Long',
 'Homestay độc đáo giữa làng gạch gốm trăm năm tuổi. Kiến trúc kết hợp truyền thống và hiện đại, view lò gạch cổ, tour tham quan miễn phí.',
 320000,0,10.1820,105.9180,
 'https://images.unsplash.com/photo-1586611292717-f828b167408c?w=800','0917 xxx xxx'),

(3,4,'Nhà nghỉ Sông Quê','nha-nghi-song-que',
 'QL1A, TT. Mang Thít, Vĩnh Long',
 'Nhà nghỉ giá rẻ sạch sẽ, tiện nghi cơ bản đầy đủ. Phù hợp khách đi công tác hoặc dừng chân qua đêm trên đường.',
 220000,0,10.1850,105.9200,
 'https://images.unsplash.com/photo-1631049307264-da0ec9d70304?w=800','0270 3890 xxx'),

(4,1,'Khách sạn Cầu Mỹ Thuận','ks-cau-my-thuan',
 '12 QL1A, TT. Cái Vồn, Bình Minh, Vĩnh Long',
 'Khách sạn tiêu chuẩn gần cầu Mỹ Thuận, dễ dàng di chuyển đến Cần Thơ, Vĩnh Long và các tỉnh miền Tây.',
 480000,2,10.0650,105.9160,
 'https://images.unsplash.com/photo-1564501049412-61c2a3083791?w=800','0270 3860 xxx'),

(4,2,'Bình Minh Riverside Homestay','binh-minh-riverside',
 'KP5, TT. Cái Vồn, Bình Minh, Vĩnh Long',
 'Homestay ven sông Hậu, view cầu Mỹ Thuận lộng lẫy về đêm. Bữa sáng đặc sản miền Tây, không khí yên bình.',
 300000,0,10.0620,105.9140,
 'https://images.unsplash.com/photo-1444201983204-c43cbd584d93?w=800','0916 xxx xxx'),

(5,2,'Vườn Nhà Ba Đời Homestay','vuon-nha-ba-doi',
 'Xã Trung An, Vũng Liêm, Vĩnh Long',
 'Homestay 3 thế hệ truyền lại, khuôn viên rộng 5000m2 toàn cây ăn trái. Ẩm thực thuần Việt, thư giãn giữa không gian xanh mát.',
 250000,0,10.0980,105.8760,
 'https://images.unsplash.com/photo-1499696010180-025ef6e1a8f9?w=800','0909 xxx xxx'),

(6,2,'Tam Bình Eco Homestay','tam-binh-eco-homestay',
 'Xã Mỹ Thạnh Trung, Tam Bình, Vĩnh Long',
 'Homestay sinh thái, vườn cây hữu cơ, nuôi ong mật. Tổ chức tour đồng quê, cắm trại, trải nghiệm thu hoạch nông sản địa phương.',
 270000,0,10.0750,105.8520,
 'https://images.unsplash.com/photo-1504280390367-361c6d9f38f4?w=800','0906 xxx xxx');

-- Tiện ích cho từng khách sạn
INSERT INTO khach_san_tien_ich (khach_san_id,tien_ich_id) VALUES
(1,1),(1,2),(1,3),(1,4),(1,9),
(2,1),(2,2),(2,3),(2,9),
(3,1),(3,2),(3,3),(3,4),(3,5),(3,6),(3,7),(3,8),(3,9),
(4,1),(4,2),(4,10),(4,11),(4,12),
(5,1),(5,10),(5,11),(5,12),
(6,1),(6,2),(6,3),(6,4),(6,5),(6,8),(6,10),(6,12),
(7,1),(7,10),(7,11),
(8,1),(8,2),(8,3),
(9,1),(9,2),(9,3),(9,9),
(10,1),(10,10),(10,12),
(11,1),(11,10),(11,11),
(12,1),(12,10),(12,11);

-- Hình ảnh bổ sung
INSERT INTO hinh_anh (khach_san_id, duong_dan, thu_tu) VALUES
(1,'https://images.unsplash.com/photo-1578683010236-d716f9a3f461?w=800',1),
(1,'https://images.unsplash.com/photo-1631049307264-da0ec9d70304?w=800',2),
(3,'https://images.unsplash.com/photo-1582719508461-905c673771fd?w=800',1),
(4,'https://images.unsplash.com/photo-1537640538966-79f369143f8f?w=800',1),
(6,'https://images.unsplash.com/photo-1445019980597-93fa8acb246c?w=800',1);

-- Đánh giá mẫu
INSERT INTO danh_gia (khach_san_id, nguoi_dung_id, diem, noi_dung, trang_thai) VALUES
(1,2,5,'Phòng sạch sẽ, nhân viên nhiệt tình, view sông đẹp. Sẽ quay lại lần sau!','da_duyet'),
(2,2,4,'Giá hợp lý, vị trí trung tâm thuận tiện đi lại. Phòng tuy nhỏ nhưng sạch.','da_duyet'),
(4,2,5,'Homestay tuyệt vời! Không khí trong lành, chủ nhà thân thiện cởi mở. Đồ ăn sáng rất ngon.','da_duyet'),
(6,2,5,'Resort đẹp như ảnh, hồ bơi rộng mát, nhân viên phục vụ chu đáo.','da_duyet');
