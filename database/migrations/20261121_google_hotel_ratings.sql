-- Run once, after a full backup. Numeric Google ratings are separate from official hotel star class.
USE vinhlong_hotel;
ALTER TABLE khach_san
  ADD COLUMN google_rating DECIMAL(2,1) NULL,
  ADD COLUMN google_review_count INT UNSIGNED NULL,
  ADD COLUMN google_source_url VARCHAR(1000) NULL,
  ADD COLUMN google_checked_at DATETIME NULL;
