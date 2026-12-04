-- Verified from the Google Maps hotel-details screenshot supplied by the user.
USE vinhlong_hotel;

INSERT IGNORE INTO tien_ich (ten, icon) VALUES
  ('Dịch vụ giặt ủi', '🧺'),
  ('Cho phép thú cưng', '🐾'),
  ('Bếp trong một số phòng', '🍳');

UPDATE khach_san
SET google_rating = 4.3,
    google_review_count = 28,
    google_source_url = 'https://www.google.com/maps/place/Nam+Th%C3%A0nh+Homestay/@10.2489978,105.9609067,17z',
    google_checked_at = NOW()
WHERE slug = 'nam-thanh-homestay';

INSERT INTO khach_san_tien_ich
  (khach_san_id, tien_ich_id, trang_thai, nguon_xac_minh, xac_minh_luc)
SELECT ks.id, ti.id, 'da_xac_minh',
       'https://www.google.com/maps/place/Nam+Th%C3%A0nh+Homestay/@10.2489978,105.9609067,17z',
       NOW()
FROM khach_san ks
JOIN tien_ich ti ON ti.ten IN (
  'WiFi miễn phí', 'Bữa sáng', 'Bãi đỗ xe', 'Hồ bơi', 'Điều hòa',
  'Dịch vụ giặt ủi', 'Cho phép thú cưng', 'Nhà hàng',
  'Bếp trong một số phòng', 'Đưa đón sân bay', 'Phòng gym'
)
WHERE ks.slug = 'nam-thanh-homestay'
ON DUPLICATE KEY UPDATE
  trang_thai = 'da_xac_minh',
  nguon_xac_minh = VALUES(nguon_xac_minh),
  xac_minh_luc = VALUES(xac_minh_luc);
