ALTER TABLE nguoi_dung
  ADD COLUMN so_dien_thoai VARCHAR(16) NULL UNIQUE,
  ADD COLUMN phien_ban_xac_thuc INT UNSIGNED NOT NULL DEFAULT 0;

CREATE TABLE IF NOT EXISTS gioi_han_gui_ma (
  khoa CHAR(64) CHARACTER SET ascii COLLATE ascii_bin PRIMARY KEY,
  gui_lai_sau BIGINT UNSIGNED NOT NULL,
  INDEX (gui_lai_sau)
) ENGINE=InnoDB;
