-- Mã khôi phục một lần; chỉ lưu giá trị đã băm.
ALTER TABLE users
  ADD COLUMN recovery_code_hash VARCHAR(255) NULL DEFAULT NULL;

CREATE TABLE IF NOT EXISTS password_recovery_attempts (
  id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  email VARCHAR(190) NOT NULL,
  ip_hash CHAR(64) NOT NULL,
  attempted_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  KEY idx_recovery_email_time (email, attempted_at),
  KEY idx_recovery_ip_time (ip_hash, attempted_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
