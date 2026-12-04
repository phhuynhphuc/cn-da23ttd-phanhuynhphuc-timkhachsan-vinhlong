-- Add only facilities explicitly listed by Google Maps/Hotels, the official
-- Vinh Long tourism portal, or the property itself. Sources are stored per row.
USE vinhlong_hotel;

INSERT IGNORE INTO tien_ich (ten, icon) VALUES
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

-- Khách sạn Cửu Long, Vĩnh Long: daily housekeeping.
INSERT INTO khach_san_tien_ich (khach_san_id,tien_ich_id,trang_thai,nguon_xac_minh,xac_minh_luc)
SELECT ks.id,ti.id,'da_xac_minh','https://vinhlongtourist.vn/vi/khachsancuulong',NOW()
FROM khach_san ks JOIN tien_ich ti ON ti.ten='Dọn phòng hằng ngày'
WHERE ks.slug='hotel-cuu-long'
ON DUPLICATE KEY UPDATE trang_thai='da_xac_minh',nguon_xac_minh=VALUES(nguon_xac_minh),xac_minh_luc=VALUES(xac_minh_luc);

-- Mekong River Homestay.
INSERT INTO khach_san_tien_ich (khach_san_id,tien_ich_id,trang_thai,nguon_xac_minh,xac_minh_luc)
SELECT ks.id,ti.id,'da_xac_minh','https://vinhlongtourist.vn/vi/mrhs',NOW()
FROM khach_san ks JOIN tien_ich ti ON ti.ten IN ('Dịch vụ Spa','Cho thuê xe','Xe đạp cho thuê')
WHERE ks.slug='mekong-riverside-homestay'
ON DUPLICATE KEY UPDATE trang_thai='da_xac_minh',nguon_xac_minh=VALUES(nguon_xac_minh),xac_minh_luc=VALUES(xac_minh_luc);

-- Sài Gòn Vĩnh Long: Google hotel profile lists these amenities/services.
INSERT INTO khach_san_tien_ich (khach_san_id,tien_ich_id,trang_thai,nguon_xac_minh,xac_minh_luc)
SELECT ks.id,ti.id,'da_xac_minh','https://www.google.com/travel/hotels/entity/ChoIjoumn-_k2PXeARoNL2cvMTFnYms0d2xqORAB',NOW()
FROM khach_san ks JOIN tien_ich ti ON ti.ten IN ('WiFi miễn phí','Bãi đỗ xe','Bữa sáng','Điều hòa','Hồ bơi','Phòng gym','Nhà hàng','Lễ tân 24/7','Dịch vụ giặt ủi','Quầy bar','Quán cà phê','Dịch vụ phòng')
WHERE ks.slug='khach-san-sai-gon-vinh-long'
ON DUPLICATE KEY UPDATE trang_thai='da_xac_minh',nguon_xac_minh=VALUES(nguon_xac_minh),xac_minh_luc=VALUES(xac_minh_luc);

-- Cửu Long A: official tourism profile.
INSERT INTO khach_san_tien_ich (khach_san_id,tien_ich_id,trang_thai,nguon_xac_minh,xac_minh_luc)
SELECT ks.id,ti.id,'da_xac_minh','https://vinhlongtourist.vn/vi/kscuulonga',NOW()
FROM khach_san ks JOIN tien_ich ti ON ti.ten IN ('WiFi miễn phí','Bãi đỗ xe','Điều hòa','Đưa đón sân bay','Quán cà phê','Dịch vụ phòng','Phòng gia đình')
WHERE ks.slug='khach-san-cuu-long-a'
ON DUPLICATE KEY UPDATE trang_thai='da_xac_minh',nguon_xac_minh=VALUES(nguon_xac_minh),xac_minh_luc=VALUES(xac_minh_luc);

-- Ngũ Long Hai: official tourism profile.
INSERT INTO khach_san_tien_ich (khach_san_id,tien_ich_id,trang_thai,nguon_xac_minh,xac_minh_luc)
SELECT ks.id,ti.id,'da_xac_minh','https://vinhlongtourist.vn/vi/ksnlh',NOW()
FROM khach_san ks JOIN tien_ich ti ON ti.ten IN ('WiFi miễn phí','Bãi đỗ xe','Bữa sáng','Điều hòa','Lễ tân 24/7','Phòng gym','Dịch vụ Spa','Bồn tắm nước nóng','Minibar')
WHERE ks.slug='khach-san-ngu-long-hai'
ON DUPLICATE KEY UPDATE trang_thai='da_xac_minh',nguon_xac_minh=VALUES(nguon_xac_minh),xac_minh_luc=VALUES(xac_minh_luc);

-- Minh Khuê: Google hotel profile.
INSERT INTO khach_san_tien_ich (khach_san_id,tien_ich_id,trang_thai,nguon_xac_minh,xac_minh_luc)
SELECT ks.id,ti.id,'da_xac_minh','https://www.google.com/travel/hotels/entity/ChoI_PHB4JmSgrKAARoNL2cvMTFjc3B2OHM0axAB',NOW()
FROM khach_san ks JOIN tien_ich ti ON ti.ten IN ('WiFi miễn phí','Bãi đỗ xe','Điều hòa','Đưa đón sân bay','Lễ tân 24/7','Dịch vụ giặt ủi')
WHERE ks.slug='khach-san-minh-khue'
ON DUPLICATE KEY UPDATE trang_thai='da_xac_minh',nguon_xac_minh=VALUES(nguon_xac_minh),xac_minh_luc=VALUES(xac_minh_luc);

-- Ngọc Hưng: Google hotel profile.
INSERT INTO khach_san_tien_ich (khach_san_id,tien_ich_id,trang_thai,nguon_xac_minh,xac_minh_luc)
SELECT ks.id,ti.id,'da_xac_minh','https://www.google.com/travel/hotels/entity/CgsIis2imL64zOCvARAB',NOW()
FROM khach_san ks JOIN tien_ich ti ON ti.ten IN ('WiFi miễn phí','Bãi đỗ xe','Điều hòa','Cho phép thú cưng','Lễ tân 24/7','Dịch vụ giặt ủi','Dịch vụ hỗ trợ khách')
WHERE ks.slug='khach-san-ngoc-hung-long-chau'
ON DUPLICATE KEY UPDATE trang_thai='da_xac_minh',nguon_xac_minh=VALUES(nguon_xac_minh),xac_minh_luc=VALUES(xac_minh_luc);

-- Phước Thành IV: official tourism listing and property booking details.
INSERT INTO khach_san_tien_ich (khach_san_id,tien_ich_id,trang_thai,nguon_xac_minh,xac_minh_luc)
SELECT ks.id,ti.id,'da_xac_minh','https://vinhlongtourist.vn/vi/ksphuocthanhiv',NOW()
FROM khach_san ks JOIN tien_ich ti ON ti.ten IN ('WiFi miễn phí','Bãi đỗ xe','Lễ tân 24/7','Dịch vụ giặt ủi','Bồn tắm nước nóng','Minibar')
WHERE ks.slug='khach-san-phuoc-thanh-iv'
ON DUPLICATE KEY UPDATE trang_thai='da_xac_minh',nguon_xac_minh=VALUES(nguon_xac_minh),xac_minh_luc=VALUES(xac_minh_luc);

INSERT INTO khach_san_tien_ich (khach_san_id,tien_ich_id,trang_thai,nguon_xac_minh,xac_minh_luc)
SELECT ks.id,ti.id,'da_xac_minh','https://www.booking.com/hotel/vn/phuoc-thanh-iv.vi.html',NOW()
FROM khach_san ks JOIN tien_ich ti ON ti.ten IN ('Điều hòa','Nhà hàng')
WHERE ks.slug='khach-san-phuoc-thanh-iv'
ON DUPLICATE KEY UPDATE trang_thai='da_xac_minh',nguon_xac_minh=VALUES(nguon_xac_minh),xac_minh_luc=VALUES(xac_minh_luc);

-- Ngôi Sao: official tourism profile.
INSERT INTO khach_san_tien_ich (khach_san_id,tien_ich_id,trang_thai,nguon_xac_minh,xac_minh_luc)
SELECT ks.id,ti.id,'da_xac_minh','https://vinhlongtourist.vn/iv/khachsanngoisao',NOW()
FROM khach_san ks JOIN tien_ich ti ON ti.ten IN ('WiFi miễn phí','Bãi đỗ xe','Vườn cây','Dịch vụ phòng','Quán cà phê','Cho thuê xe','Xe đạp cho thuê','Lễ tân 24/7','Đưa đón sân bay','Massage')
WHERE ks.slug='khach-san-ngoi-sao-long-chau'
ON DUPLICATE KEY UPDATE trang_thai='da_xac_minh',nguon_xac_minh=VALUES(nguon_xac_minh),xac_minh_luc=VALUES(xac_minh_luc);

-- Tài Nguyên: official tourism profile.
INSERT INTO khach_san_tien_ich (khach_san_id,tien_ich_id,trang_thai,nguon_xac_minh,xac_minh_luc)
SELECT ks.id,ti.id,'da_xac_minh','https://vinhlongtourist.vn/iv/khachsantainguyen',NOW()
FROM khach_san ks JOIN tien_ich ti ON ti.ten IN ('WiFi miễn phí','Bãi đỗ xe','Bồn tắm nước nóng','Quán cà phê')
WHERE ks.slug='khach-san-tai-nguyen'
ON DUPLICATE KEY UPDATE trang_thai='da_xac_minh',nguon_xac_minh=VALUES(nguon_xac_minh),xac_minh_luc=VALUES(xac_minh_luc);

-- Ba Đức: official tourism profile.
INSERT INTO khach_san_tien_ich (khach_san_id,tien_ich_id,trang_thai,nguon_xac_minh,xac_minh_luc)
SELECT ks.id,ti.id,'da_xac_minh','https://vinhlongtourist.vn/vi/ksbaduc',NOW()
FROM khach_san ks JOIN tien_ich ti ON ti.ten IN ('WiFi miễn phí','Bãi đỗ xe','Bồn tắm nước nóng','Quán cà phê','Cho thuê xe','Sân chơi')
WHERE ks.slug='khach-san-ba-duc'
ON DUPLICATE KEY UPDATE trang_thai='da_xac_minh',nguon_xac_minh=VALUES(nguon_xac_minh),xac_minh_luc=VALUES(xac_minh_luc);

-- Trường An: official tourism profile.
INSERT INTO khach_san_tien_ich (khach_san_id,tien_ich_id,trang_thai,nguon_xac_minh,xac_minh_luc)
SELECT ks.id,ti.id,'da_xac_minh','https://vinhlongtourist.vn/vi/khachsantruongan',NOW()
FROM khach_san ks JOIN tien_ich ti ON ti.ten IN ('WiFi miễn phí','Điều hòa')
WHERE ks.slug='khach-san-truong-an'
ON DUPLICATE KEY UPDATE trang_thai='da_xac_minh',nguon_xac_minh=VALUES(nguon_xac_minh),xac_minh_luc=VALUES(xac_minh_luc);

-- Bến Tre Riverside: Google hotel profile.
INSERT INTO khach_san_tien_ich (khach_san_id,tien_ich_id,trang_thai,nguon_xac_minh,xac_minh_luc)
SELECT ks.id,ti.id,'da_xac_minh','https://www.google.com/travel/hotels/entity/CgoI4avjhJGyobAKGg0vZy8xMWJ3eW1zenN2EAE',NOW()
FROM khach_san ks JOIN tien_ich ti ON ti.ten IN ('WiFi miễn phí','Bãi đỗ xe','Bữa sáng','Điều hòa','Hồ bơi','Phòng gym','Nhà hàng','Quầy bar','Phòng xông hơi','Lễ tân 24/7')
WHERE ks.slug='ben-tre-riverside-resort'
ON DUPLICATE KEY UPDATE trang_thai='da_xac_minh',nguon_xac_minh=VALUES(nguon_xac_minh),xac_minh_luc=VALUES(xac_minh_luc);

-- Huỳnh Thảo: official property and provincial tourism pages.
INSERT INTO khach_san_tien_ich (khach_san_id,tien_ich_id,trang_thai,nguon_xac_minh,xac_minh_luc)
SELECT ks.id,ti.id,'da_xac_minh','https://bentretourism.vn/vi/khachsanhuynhthao',NOW()
FROM khach_san ks JOIN tien_ich ti ON ti.ten IN ('WiFi miễn phí','Điều hòa','Nhà hàng','Quán cà phê','Minibar')
WHERE ks.slug='khach-san-huynh-thao'
ON DUPLICATE KEY UPDATE trang_thai='da_xac_minh',nguon_xac_minh=VALUES(nguon_xac_minh),xac_minh_luc=VALUES(xac_minh_luc);

-- Diamond Stars: Google hotel profile.
UPDATE khach_san
SET google_rating=3.0,
    google_review_count=2,
    google_source_url='https://www.google.com.vn/travel/hotels/entity/CgsI3LPpzJ6H77uMARAB',
    google_checked_at=NOW()
WHERE slug='khach-san-kim-chi-hoang-gia';

INSERT INTO khach_san_tien_ich (khach_san_id,tien_ich_id,trang_thai,nguon_xac_minh,xac_minh_luc)
SELECT ks.id,ti.id,'da_xac_minh','https://www.google.com.vn/travel/hotels/entity/CgsI3LPpzJ6H77uMARAB',NOW()
FROM khach_san ks JOIN tien_ich ti ON ti.ten IN ('WiFi miễn phí','Bãi đỗ xe')
WHERE ks.slug='khach-san-kim-chi-hoang-gia'
ON DUPLICATE KEY UPDATE trang_thai='da_xac_minh',nguon_xac_minh=VALUES(nguon_xac_minh),xac_minh_luc=VALUES(xac_minh_luc);

-- Diamond Stars: Google hotel profile.
INSERT INTO khach_san_tien_ich (khach_san_id,tien_ich_id,trang_thai,nguon_xac_minh,xac_minh_luc)
SELECT ks.id,ti.id,'da_xac_minh','https://www.google.com/travel/hotels/entity/ChoI-qn6gpCs3NOYARoNL2cvMTFqODVmamxxORAB',NOW()
FROM khach_san ks JOIN tien_ich ti ON ti.ten IN ('Điều hòa','Bữa sáng','Hồ bơi','Phòng gym','Nhà hàng','Lễ tân 24/7')
WHERE ks.slug='khach-san-diamond-stars'
ON DUPLICATE KEY UPDATE trang_thai='da_xac_minh',nguon_xac_minh=VALUES(nguon_xac_minh),xac_minh_luc=VALUES(xac_minh_luc);

-- Cửu Long in Trà Vinh: Google hotel profile, matched by address and phone.
INSERT INTO khach_san_tien_ich (khach_san_id,tien_ich_id,trang_thai,nguon_xac_minh,xac_minh_luc)
SELECT ks.id,ti.id,'da_xac_minh','https://www.google.com.vn/travel/hotels/entity/ChgI-cnGm5aR8tqYARoLL2cvMXRjd18wM2IQAQ',NOW()
FROM khach_san ks JOIN tien_ich ti ON ti.ten IN ('WiFi miễn phí','Bữa sáng','Điều hòa','Nhà hàng','Lễ tân 24/7','Dịch vụ giặt ủi')
WHERE ks.slug='khach-san-cuu-long-tra-vinh'
ON DUPLICATE KEY UPDATE trang_thai='da_xac_minh',nguon_xac_minh=VALUES(nguon_xac_minh),xac_minh_luc=VALUES(xac_minh_luc);
