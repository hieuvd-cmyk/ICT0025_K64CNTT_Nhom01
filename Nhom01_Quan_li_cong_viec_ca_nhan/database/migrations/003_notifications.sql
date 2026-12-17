-- TaskFlow V1 + V2: Hệ thống thông báo trong ứng dụng, cài đặt kênh & tùy chọn nhắc nhở
-- Chạy MỘT LẦN trên database quanly_congviec (sau 001 và 002).

CREATE TABLE IF NOT EXISTS notifications (
    id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    user_id INT NOT NULL,
    task_id INT NULL,
    reminder_id INT NULL,
    channel VARCHAR(20) NOT NULL DEFAULT 'in_app',
    title VARCHAR(255) NOT NULL,
    body VARCHAR(500) NOT NULL DEFAULT '',
    dedupe_key VARCHAR(128) NOT NULL,
    is_read TINYINT(1) NOT NULL DEFAULT 0,
    read_at DATETIME NULL DEFAULT NULL,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    UNIQUE KEY uniq_notifications_user_dedupe (user_id, dedupe_key),
    KEY idx_notifications_user_read_time (user_id, is_read, created_at),
    KEY idx_notifications_task (task_id),
    KEY idx_notifications_reminder (reminder_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS notification_settings (
    user_id INT NOT NULL,
    in_app_enabled TINYINT(1) NOT NULL DEFAULT 1,
    desktop_enabled TINYINT(1) NOT NULL DEFAULT 0,
    email_enabled TINYINT(1) NOT NULL DEFAULT 0,
    updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (user_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

ALTER TABLE reminders
    ADD COLUMN notify_in_app TINYINT(1) NOT NULL DEFAULT 1,
    ADD COLUMN notify_desktop TINYINT(1) NOT NULL DEFAULT 0,
    ADD COLUMN notify_email TINYINT(1) NOT NULL DEFAULT 0,
    ADD COLUMN lead_minutes INT UNSIGNED NULL DEFAULT NULL;
