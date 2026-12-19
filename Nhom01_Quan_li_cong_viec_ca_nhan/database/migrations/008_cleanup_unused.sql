-- TaskFlow: dọn CSDL (bảng/cột không còn dùng) và bổ sung khóa ngoại còn thiếu.
-- Dùng cho database ĐANG CHẠY (ví dụ db_ad2587_quanlycongviec). Chạy trong phpMyAdmin, tab SQL.
-- BẮT BUỘC: Xuất (Export) sao lưu database trước khi chạy.
-- Script an toàn khi chạy lại: mỗi bước tự kiểm tra rồi mới thay đổi.

-- 1) Bảng không còn được code nào sử dụng (tính năng khôi phục bằng mã đã bỏ, thay bằng OTP qua email).
DROP TABLE IF EXISTS `password_recovery_attempts`;

-- 2) Cột users.recovery_code_hash: chỉ phục vụ tính năng mã khôi phục đã bỏ.
SET @sql = (SELECT IF(COUNT(*) > 0,
    'ALTER TABLE `users` DROP COLUMN `recovery_code_hash`',
    'SELECT ''users.recovery_code_hash đã được xóa trước đó'' AS ghi_chu')
  FROM information_schema.COLUMNS
  WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'users' AND COLUMN_NAME = 'recovery_code_hash');
PREPARE st FROM @sql; EXECUTE st; DEALLOCATE PREPARE st;

-- 3) Xóa dữ liệu mồ côi (thuộc về tài khoản đã bị xóa) trước khi thêm khóa ngoại.
DELETE FROM `notifications` WHERE `user_id` NOT IN (SELECT `id` FROM `users`);
DELETE FROM `notification_settings` WHERE `user_id` NOT IN (SELECT `id` FROM `users`);

-- 4) Khóa ngoại còn thiếu: khi admin xóa tài khoản, thông báo và cài đặt thông báo xóa theo.
SET @sql = (SELECT IF(COUNT(*) = 0,
    'ALTER TABLE `notifications` ADD CONSTRAINT `fk_notifications_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE',
    'SELECT ''fk_notifications_user đã tồn tại'' AS ghi_chu')
  FROM information_schema.TABLE_CONSTRAINTS
  WHERE CONSTRAINT_SCHEMA = DATABASE() AND TABLE_NAME = 'notifications'
    AND CONSTRAINT_NAME = 'fk_notifications_user' AND CONSTRAINT_TYPE = 'FOREIGN KEY');
PREPARE st FROM @sql; EXECUTE st; DEALLOCATE PREPARE st;

SET @sql = (SELECT IF(COUNT(*) = 0,
    'ALTER TABLE `notification_settings` ADD CONSTRAINT `fk_notification_settings_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE',
    'SELECT ''fk_notification_settings_user đã tồn tại'' AS ghi_chu')
  FROM information_schema.TABLE_CONSTRAINTS
  WHERE CONSTRAINT_SCHEMA = DATABASE() AND TABLE_NAME = 'notification_settings'
    AND CONSTRAINT_NAME = 'fk_notification_settings_user' AND CONSTRAINT_TYPE = 'FOREIGN KEY');
PREPARE st FROM @sql; EXECUTE st; DEALLOCATE PREPARE st;

-- 5) Dọn dữ liệu tạm đã hết hạn (không ảnh hưởng dữ liệu công việc).
DELETE FROM `password_resets` WHERE `used_at` IS NOT NULL OR `expires_at` < (NOW() - INTERVAL 1 DAY);
DELETE FROM `login_attempts` WHERE `attempted_at` < (NOW() - INTERVAL 1 DAY);
