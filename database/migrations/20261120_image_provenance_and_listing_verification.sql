-- Apply after creating and checking a full database backup.
-- Adds image-source and license tracking. Existing photos deliberately remain unverified.
USE vinhlong_hotel;

ALTER TABLE khach_san
  ADD COLUMN gia_trang_thai ENUM('chua_xac_minh','da_xac_minh') NOT NULL DEFAULT 'chua_xac_minh' AFTER gia_tu,
  ADD COLUMN gia_nguon VARCHAR(1000) NULL AFTER gia_trang_thai,
  ADD COLUMN gia_cap_nhat_luc DATETIME NULL AFTER gia_nguon,
  ADD COLUMN hinh_chinh_nguon VARCHAR(1000) NULL AFTER hinh_chinh,
  ADD COLUMN hinh_chinh_quyen VARCHAR(255) NULL AFTER hinh_chinh_nguon,
  ADD COLUMN hinh_chinh_trang_thai ENUM('chua_xac_minh','da_xac_minh','tu_choi') NOT NULL DEFAULT 'chua_xac_minh' AFTER hinh_chinh_quyen,
  ADD COLUMN thong_tin_trang_thai ENUM('chua_xac_minh','da_xac_minh') NOT NULL DEFAULT 'chua_xac_minh' AFTER hinh_chinh_trang_thai,
  ADD COLUMN thong_tin_nguon VARCHAR(1000) NULL AFTER thong_tin_trang_thai,
  ADD COLUMN thong_tin_xac_minh_luc DATETIME NULL AFTER thong_tin_nguon;

ALTER TABLE hinh_anh
  ADD COLUMN nguon_anh VARCHAR(1000) NULL AFTER alt_text,
  ADD COLUMN quyen_su_dung VARCHAR(255) NULL AFTER nguon_anh,
  ADD COLUMN trang_thai ENUM('chua_xac_minh','da_xac_minh','tu_choi') NOT NULL DEFAULT 'chua_xac_minh' AFTER quyen_su_dung,
  ADD COLUMN xac_minh_luc DATETIME NULL AFTER trang_thai;

ALTER TABLE khach_san
  ADD COLUMN toa_do_trang_thai ENUM('chua_xac_minh','da_xac_minh') NOT NULL DEFAULT 'chua_xac_minh' AFTER lon,
  ADD COLUMN toa_do_nguon VARCHAR(1000) NULL AFTER toa_do_trang_thai;

ALTER TABLE nguoi_dung
  ADD COLUMN tai_khoan_mau TINYINT(1) NOT NULL DEFAULT 0 AFTER hoat_dong;

ALTER TABLE khach_san_tien_ich
  ADD COLUMN trang_thai ENUM('chua_xac_minh','da_xac_minh') NOT NULL DEFAULT 'chua_xac_minh' AFTER tien_ich_id,
  ADD COLUMN nguon_xac_minh VARCHAR(1000) NULL AFTER trang_thai,
  ADD COLUMN xac_minh_luc DATETIME NULL AFTER nguon_xac_minh;

-- The imported sample account and its demo reviews are not visitor ratings.
UPDATE nguoi_dung SET tai_khoan_mau = 1 WHERE email = 'user@vinhlong.local';

-- Replace one hotel record with the name and address listed by the provincial tourism portal.
-- Contact details and amenities stay empty/unverified; the two official sources disagree on the telephone.
UPDATE khach_san
SET ten = 'Khách sạn Cửu Long',
    dia_chi = 'Số 2, đường Phan Bội Châu, Phường Long Châu, tỉnh Vĩnh Long',
    mo_ta = 'Hồ sơ tên và địa chỉ được đối chiếu với danh sách cơ sở lưu trú do tỉnh Vĩnh Long công bố. Giá, ảnh, tiện ích và thông tin liên hệ chưa được xác minh.',
    so_sao = 3,
    dien_thoai = NULL,
    email = NULL,
    website = NULL,
    gia_trang_thai = 'chua_xac_minh',
    hinh_chinh_trang_thai = 'chua_xac_minh',
    thong_tin_trang_thai = 'da_xac_minh',
    thong_tin_nguon = 'https://vinhlong.gov.vn/du-khach-old/khach-san-nha-nghi | https://vinhlongtourist.vn/vi/khachsancuulong',
    thong_tin_xac_minh_luc = NOW()
WHERE slug = 'hotel-cuu-long';

-- The imported records use approximate or synthetic coordinates; don't show them as real map pins.
UPDATE khach_san SET lat = NULL, lon = NULL;

-- Verify affected rows and information schema before the next release.
SELECT COUNT(*) AS existing_photos_left_unverified
FROM hinh_anh
WHERE trang_thai = 'chua_xac_minh';
