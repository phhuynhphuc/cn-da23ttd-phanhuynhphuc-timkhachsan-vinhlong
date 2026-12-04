ALTER TABLE khach_san ADD COLUMN so_phong_dat SMALLINT UNSIGNED NOT NULL DEFAULT 0;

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
