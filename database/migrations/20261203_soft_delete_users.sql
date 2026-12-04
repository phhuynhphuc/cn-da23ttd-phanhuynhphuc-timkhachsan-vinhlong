-- Apply before uploading the account management PHP changes. No rows are deleted.
ALTER TABLE nguoi_dung ADD COLUMN da_xoa_luc DATETIME NULL DEFAULT NULL;
