-- ============================================================
-- Hệ thống hỗ trợ tìm kiếm và gợi ý khách sạn tỉnh Vĩnh Long
-- Schema MySQL - charset utf8mb4
-- ============================================================

SET NAMES utf8mb4;
SET CHARACTER SET utf8mb4;

CREATE DATABASE IF NOT EXISTS vinhlong_hotel
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE vinhlong_hotel;

-- Tỉnh/thành dùng để phân loại khu vực lưu trú
CREATE TABLE IF NOT EXISTS tinh (
  id         INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  ma_tinh    VARCHAR(32) NOT NULL UNIQUE,
  ten        VARCHAR(100) NOT NULL,
  trang_thai TINYINT(1) NOT NULL DEFAULT 1,
  thu_tu     TINYINT UNSIGNED NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Khu vực hành chính trực thuộc tỉnh
CREATE TABLE IF NOT EXISTS khu_vuc (
  id         INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  tinh_id    INT UNSIGNED NOT NULL,
  ten        VARCHAR(100) NOT NULL,
  mo_ta      TEXT,
  hinh_anh   VARCHAR(255),
  thu_tu     TINYINT UNSIGNED DEFAULT 0,
  trang_thai TINYINT(1) NOT NULL DEFAULT 1,
  INDEX idx_khu_vuc_tinh (tinh_id),
  FOREIGN KEY (tinh_id) REFERENCES tinh(id) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Loại hình lưu trú
CREATE TABLE IF NOT EXISTS loai_hinh (
  id         INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  ten        VARCHAR(100) NOT NULL UNIQUE,
  icon       VARCHAR(50) DEFAULT '🏨',
  trang_thai TINYINT(1) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Tiện ích
CREATE TABLE IF NOT EXISTS tien_ich (
  id   INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  ten  VARCHAR(100) NOT NULL UNIQUE,
  icon VARCHAR(50) DEFAULT '✓'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Khách sạn / cơ sở lưu trú
CREATE TABLE IF NOT EXISTS khach_san (
  id          INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  khu_vuc_id  INT UNSIGNED NOT NULL,
  loai_hinh_id INT UNSIGNED NOT NULL,
  ten         VARCHAR(255) NOT NULL,
  slug        VARCHAR(255) NOT NULL UNIQUE,
  dia_chi     TEXT NOT NULL,
  mo_ta       TEXT,
  gia_tu      INT UNSIGNED NOT NULL DEFAULT 0,
  gia_trang_thai ENUM('chua_xac_minh','da_xac_minh') NOT NULL DEFAULT 'chua_xac_minh',
  gia_nguon VARCHAR(1000),
  gia_cap_nhat_luc DATETIME,
  so_sao      TINYINT UNSIGNED DEFAULT 0,
  google_rating DECIMAL(2,1) NULL,
  google_review_count INT UNSIGNED NULL,
  google_source_url VARCHAR(1000) NULL,
  google_checked_at DATETIME NULL,
  lat         DECIMAL(10,7),
  lon         DECIMAL(10,7),
  toa_do_trang_thai ENUM('chua_xac_minh','da_xac_minh') NOT NULL DEFAULT 'chua_xac_minh',
  toa_do_nguon VARCHAR(1000),
  hinh_chinh  VARCHAR(255),
  hinh_chinh_nguon VARCHAR(1000),
  hinh_chinh_quyen VARCHAR(255),
  hinh_chinh_trang_thai ENUM('chua_xac_minh','da_xac_minh','tu_choi') NOT NULL DEFAULT 'chua_xac_minh',
  thong_tin_nguon VARCHAR(1000),
  thong_tin_trang_thai ENUM('chua_xac_minh','da_xac_minh') NOT NULL DEFAULT 'chua_xac_minh',
  thong_tin_xac_minh_luc DATETIME,
  email       VARCHAR(255),
  dien_thoai  VARCHAR(20),
  website     VARCHAR(255),
  luot_xem    INT UNSIGNED DEFAULT 0,
  so_phong_dat SMALLINT UNSIGNED NOT NULL DEFAULT 0,
  hien_thi    TINYINT(1) NOT NULL DEFAULT 1,
  created_at  TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (khu_vuc_id)   REFERENCES khu_vuc(id)   ON DELETE RESTRICT,
  FOREIGN KEY (loai_hinh_id) REFERENCES loai_hinh(id) ON DELETE RESTRICT,
  INDEX idx_khu_vuc  (khu_vuc_id),
  INDEX idx_loai_hinh (loai_hinh_id),
  INDEX idx_gia      (gia_tu),
  INDEX idx_hien_thi (hien_thi)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Hình ảnh khách sạn
CREATE TABLE IF NOT EXISTS hinh_anh (
  id          INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  khach_san_id INT UNSIGNED NOT NULL,
  duong_dan   VARCHAR(255) NOT NULL,
  alt_text    VARCHAR(255),
  nguon_anh   VARCHAR(1000),
  quyen_su_dung VARCHAR(255),
  trang_thai ENUM('chua_xac_minh','da_xac_minh','tu_choi') NOT NULL DEFAULT 'chua_xac_minh',
  xac_minh_luc DATETIME,
  thu_tu      TINYINT UNSIGNED DEFAULT 0,
  FOREIGN KEY (khach_san_id) REFERENCES khach_san(id) ON DELETE CASCADE,
  INDEX idx_ks (khach_san_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Tiện ích của khách sạn
CREATE TABLE IF NOT EXISTS khach_san_tien_ich (
  khach_san_id INT UNSIGNED NOT NULL,
  tien_ich_id  INT UNSIGNED NOT NULL,
  trang_thai ENUM('chua_xac_minh','da_xac_minh') NOT NULL DEFAULT 'chua_xac_minh',
  nguon_xac_minh VARCHAR(1000),
  xac_minh_luc DATETIME,
  PRIMARY KEY (khach_san_id, tien_ich_id),
  FOREIGN KEY (khach_san_id) REFERENCES khach_san(id) ON DELETE CASCADE,
  FOREIGN KEY (tien_ich_id)  REFERENCES tien_ich(id)  ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Người dùng
CREATE TABLE IF NOT EXISTS nguoi_dung (
  id          INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  ho_ten      VARCHAR(150) NOT NULL,
  email       VARCHAR(255) NOT NULL UNIQUE,
  so_dien_thoai VARCHAR(16) NULL UNIQUE,
  phien_ban_xac_thuc INT UNSIGNED NOT NULL DEFAULT 0,
  mat_khau    VARCHAR(255) NOT NULL,
  vai_tro     ENUM('user','admin') NOT NULL DEFAULT 'user',
  hoat_dong   TINYINT(1) NOT NULL DEFAULT 1,
  da_xoa_luc DATETIME NULL DEFAULT NULL,
  tai_khoan_mau TINYINT(1) NOT NULL DEFAULT 0,
  created_at  TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  INDEX idx_email (email)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS gioi_han_gui_ma (
  khoa CHAR(64) CHARACTER SET ascii COLLATE ascii_bin PRIMARY KEY,
  gui_lai_sau BIGINT UNSIGNED NOT NULL,
  INDEX (gui_lai_sau)
) ENGINE=InnoDB;

-- Đánh giá / bình luận
CREATE TABLE IF NOT EXISTS danh_gia (
  id           INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  khach_san_id INT UNSIGNED NOT NULL,
  nguoi_dung_id INT UNSIGNED NOT NULL,
  diem         TINYINT UNSIGNED NOT NULL CHECK (diem BETWEEN 1 AND 5),
  noi_dung     TEXT NOT NULL,
  trang_thai   ENUM('cho_duyet','da_duyet','an') NOT NULL DEFAULT 'cho_duyet',
  created_at   TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  UNIQUE KEY uq_user_ks (khach_san_id, nguoi_dung_id),
  FOREIGN KEY (khach_san_id)   REFERENCES khach_san(id)  ON DELETE CASCADE,
  FOREIGN KEY (nguoi_dung_id)  REFERENCES nguoi_dung(id) ON DELETE CASCADE,
  INDEX idx_ks_trang_thai (khach_san_id, trang_thai)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Lịch sử xem của người dùng (cho gợi ý CBF)
CREATE TABLE IF NOT EXISTS lich_su_xem (
  id            INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  nguoi_dung_id INT UNSIGNED NOT NULL,
  khach_san_id  INT UNSIGNED NOT NULL,
  xem_luc       TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (nguoi_dung_id) REFERENCES nguoi_dung(id)  ON DELETE CASCADE,
  FOREIGN KEY (khach_san_id)  REFERENCES khach_san(id)   ON DELETE CASCADE,
  INDEX idx_user (nguoi_dung_id),
  INDEX idx_ks   (khach_san_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS dat_phong (
  id            INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  khach_san_id  INT UNSIGNED NOT NULL,
  nguoi_dung_id INT UNSIGNED NOT NULL,
  ngay_nhan     DATE NOT NULL,
  ngay_tra      DATE NOT NULL,
  trang_thai    ENUM('cho_xac_nhan','da_xac_nhan','da_huy','tu_choi') NOT NULL DEFAULT 'cho_xac_nhan',
  created_at    TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  CHECK (ngay_nhan < ngay_tra),
  INDEX idx_dat_phong_lich (khach_san_id, trang_thai, ngay_tra, ngay_nhan),
  INDEX idx_dat_phong_user (nguoi_dung_id, id),
  FOREIGN KEY (khach_san_id) REFERENCES khach_san(id) ON DELETE RESTRICT,
  FOREIGN KEY (nguoi_dung_id) REFERENCES nguoi_dung(id) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
