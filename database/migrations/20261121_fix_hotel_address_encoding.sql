SET NAMES utf8mb4;
USE vinhlong_hotel;

-- Repair addresses that were stored with mojibake despite their UTF-8 source data.
UPDATE khach_san
SET dia_chi = '116B–118–120 Nguyễn Huệ, Phường Long Châu, tỉnh Vĩnh Long'
WHERE slug = 'khach-san-phuoc-thanh-iv';

UPDATE khach_san
SET dia_chi = '210 Nguyễn Thị Minh Khai, Phường Nguyệt Hóa, tỉnh Vĩnh Long'
WHERE slug = 'khach-san-cuu-long-tra-vinh';
