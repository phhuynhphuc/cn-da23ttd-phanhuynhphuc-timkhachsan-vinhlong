-- Safe province consolidation for the expanded Vĩnh Long province.
-- Preserves province rows, hotel records, reviews, prices, and historical references.
-- Run only after a full database backup and after 20261019_add_provinces.sql.
USE vinhlong_hotel;

INSERT INTO tinh (ma_tinh, ten, trang_thai, thu_tu)
VALUES ('vinh-long', 'Vĩnh Long', 1, 1)
ON DUPLICATE KEY UPDATE ten=VALUES(ten), trang_thai=1, thu_tu=VALUES(thu_tu);

-- Keep the old province records for referential history, but stop offering them as destinations.
UPDATE tinh SET trang_thai=0 WHERE ma_tinh IN ('ben-tre', 'tra-vinh');

-- Reassign only areas that were explicitly linked to the former province records.
UPDATE khu_vuc
SET tinh_id=(SELECT id FROM tinh WHERE ma_tinh='vinh-long')
WHERE tinh_id IN (SELECT id FROM tinh WHERE ma_tinh IN ('ben-tre', 'tra-vinh'));

-- Prices are intentionally untouched. A price is only meaningful with its source and search dates.
