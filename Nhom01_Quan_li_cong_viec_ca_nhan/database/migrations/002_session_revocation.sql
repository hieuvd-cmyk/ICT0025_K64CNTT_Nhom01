-- TaskFlow v3: chạy một lần sau khi backup database. Không xóa dữ liệu hiện có.
ALTER TABLE users ADD COLUMN auth_version INT UNSIGNED NOT NULL DEFAULT 0;

-- Dọn các lần đăng nhập sai cũ định kỳ bằng cron (xem hướng dẫn triển khai).
-- Không lưu IP/email thô; ip_hash được tạo bằng HMAC từ APP_KEY.
