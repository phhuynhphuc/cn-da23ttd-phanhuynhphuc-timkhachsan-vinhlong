-- Thêm tỉnh Trà Vinh và Bến Tre; gán lại khu vực đúng tỉnh
SET NAMES utf8mb4;
USE vinhlong_hotel;

-- 1. Thêm 2 tỉnh mới
INSERT INTO tinh (id, ma_tinh, ten, trang_thai, thu_tu) VALUES
(2, 'tra-vinh', 'Trà Vinh', 1, 2),
(3, 'ben-tre',  'Bến Tre',  1, 3)
ON DUPLICATE KEY UPDATE ten=VALUES(ten), trang_thai=VALUES(trang_thai);

-- 2. Gán khu vực Trà Vinh sang tinh_id=2
UPDATE khu_vuc SET tinh_id = 2 WHERE ten IN (
  'Phường Trà Vinh',
  'Phường Nguyệt Hóa',
  'Khu vực Trà Vinh cũ'
);

-- 3. Gán khu vực Bến Tre sang tinh_id=3
UPDATE khu_vuc SET tinh_id = 3 WHERE ten IN (
  'Phường Bến Tre',
  'Phường An Hội',
  'Khu vực Bến Tre cũ'
);
