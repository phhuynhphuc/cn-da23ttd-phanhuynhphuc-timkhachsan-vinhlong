-- Migration thêm tỉnh và liên kết khu vực, giữ nguyên toàn bộ dữ liệu hiện có.
-- Trước khi chạy, sao lưu database: mysqldump -u <user> -p vinhlong_hotel > vinhlong_hotel_before_provinces.sql
USE vinhlong_hotel;

CREATE TABLE IF NOT EXISTS tinh (
  id         INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  ma_tinh    VARCHAR(32) NOT NULL UNIQUE,
  ten        VARCHAR(100) NOT NULL,
  trang_thai TINYINT(1) NOT NULL DEFAULT 1,
  thu_tu     TINYINT UNSIGNED NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO tinh (ma_tinh, ten, trang_thai, thu_tu)
VALUES ('vinh-long', 'Vĩnh Long', 1, 1)
ON DUPLICATE KEY UPDATE ten = VALUES(ten), trang_thai = VALUES(trang_thai), thu_tu = VALUES(thu_tu);
INSERT INTO tinh (ma_tinh, ten, trang_thai, thu_tu)
VALUES ('ben-tre', 'Bến Tre', 1, 2)
ON DUPLICATE KEY UPDATE ten = VALUES(ten), trang_thai = VALUES(trang_thai), thu_tu = VALUES(thu_tu);
INSERT INTO tinh (ma_tinh, ten, trang_thai, thu_tu)
VALUES ('tra-vinh', 'Trà Vinh', 1, 3)
ON DUPLICATE KEY UPDATE ten = VALUES(ten), trang_thai = VALUES(trang_thai), thu_tu = VALUES(thu_tu);

-- Thêm cột nullable trước; kiểm tra metadata để tương thích MySQL và MariaDB.
SET @has_column = (
  SELECT COUNT(*) FROM information_schema.columns
  WHERE table_schema = DATABASE() AND table_name = 'khu_vuc' AND column_name = 'tinh_id'
);
SET @ddl = IF(@has_column = 0,
  'ALTER TABLE khu_vuc ADD COLUMN tinh_id INT UNSIGNED NULL',
  'SELECT 1'
);
PREPARE stmt FROM @ddl;
EXECUTE stmt;
DEALLOCATE PREPARE stmt;

-- Chỉ gán dữ liệu legacy chưa có tỉnh; không ghi đè liên kết đã tồn tại.
UPDATE khu_vuc
SET tinh_id = (SELECT id FROM tinh WHERE ma_tinh = 'vinh-long')
WHERE tinh_id IS NULL;

ALTER TABLE khu_vuc MODIFY tinh_id INT UNSIGNED NOT NULL;

-- Tạo index và khóa ngoại nếu chưa có.
SET @has_index = (
  SELECT COUNT(*) FROM information_schema.statistics
  WHERE table_schema = DATABASE() AND table_name = 'khu_vuc' AND index_name = 'idx_khu_vuc_tinh'
);
SET @ddl = IF(@has_index = 0,
  'CREATE INDEX idx_khu_vuc_tinh ON khu_vuc (tinh_id)',
  'SELECT 1'
);
PREPARE stmt FROM @ddl;
EXECUTE stmt;
DEALLOCATE PREPARE stmt;

SET @has_fk = (
  SELECT COUNT(*) FROM information_schema.table_constraints
  WHERE constraint_schema = DATABASE() AND table_name = 'khu_vuc'
    AND constraint_name = 'fk_khu_vuc_tinh' AND constraint_type = 'FOREIGN KEY'
);
SET @ddl = IF(@has_fk = 0,
  'ALTER TABLE khu_vuc ADD CONSTRAINT fk_khu_vuc_tinh FOREIGN KEY (tinh_id) REFERENCES tinh(id) ON DELETE RESTRICT',
  'SELECT 1'
);
PREPARE stmt FROM @ddl;
EXECUTE stmt;
DEALLOCATE PREPARE stmt;
