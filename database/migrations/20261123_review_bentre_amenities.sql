-- Reclassify only original, automatically assigned amenities from the Bến Tre import.
-- Keep the source and timestamp for manual review.
SET NAMES utf8mb4;
USE vinhlong_hotel;
UPDATE khach_san_tien_ich kti
JOIN khach_san ks ON ks.id = kti.khach_san_id
JOIN tien_ich ti ON ti.id = kti.tien_ich_id
SET kti.trang_thai = 'chua_xac_minh'
WHERE kti.trang_thai = 'da_xac_minh'
  AND ti.ten IN ('WiFi miễn phí', 'Bãi đỗ xe')
  AND kti.nguon_xac_minh = ks.thong_tin_nguon
  AND kti.xac_minh_luc = ks.thong_tin_xac_minh_luc
  AND ks.slug IN (
    'maps-viet-uc-hotel-ben-tre',
    'maps-nha-hang-khach-san-hung-vuong',
    'maps-khach-san-hoai-phu',
    'maps-nha-nghi-truc-may',
    'maps-ve-nha-homestay',
    'maps-ben-tre-farm-stay-xom-dua-nuoc',
    'maps-khu-nghi-duong-my-an',
    'maps-khach-san-ham-luong',
    'maps-mekong-hotel',
    'maps-khach-san-sao-mai-ben-tre',
    'maps-nha-hang-khach-san-dong-nam-a',
    'maps-ba-danh-homestay-kitchen-ben-tre-mekong-delta',
    'maps-khach-san-hotel-dong-nam-a-2',
    'maps-khach-san-truong-thinh',
    'maps-la-villa-de-coco-ben-tre',
    'maps-nam-binh-homestay',
    'maps-khach-san-hoa-dua',
    'maps-ben-tre-nha-nghi-ngoc-duy',
    'maps-hide-away-homestay-ben-tre',
    'maps-homestay-bao-binh'
  );
