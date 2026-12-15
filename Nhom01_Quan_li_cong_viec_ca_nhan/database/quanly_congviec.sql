-- Cơ sở dữ liệu chuẩn hóa hoàn toàn cho kiến trúc MVC (TaskFlow)
CREATE DATABASE IF NOT EXISTS `quanly_congviec`
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE `quanly_congviec`;

SET FOREIGN_KEY_CHECKS = 0;
DROP TABLE IF EXISTS `reminders`;
DROP TABLE IF EXISTS `task_labels`;
DROP TABLE IF EXISTS `tasks`;
DROP TABLE IF EXISTS `labels`;
DROP TABLE IF EXISTS `projects`;
DROP TABLE IF EXISTS `users`;
DROP TABLE IF EXISTS `roles`;
SET FOREIGN_KEY_CHECKS = 1;

-- 1. Bảng vai trò
CREATE TABLE `roles` (
  `id` INT(11) NOT NULL AUTO_INCREMENT,
  `name` VARCHAR(30) NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_roles_name` (`name`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `roles` (`id`, `name`) VALUES
(1, 'admin'),
(2, 'user');

-- 2. Bảng người dùng
CREATE TABLE `users` (
  `id` INT(11) NOT NULL AUTO_INCREMENT,
  `role_id` INT(11) NOT NULL DEFAULT 2,
  `full_name` VARCHAR(120) NOT NULL,
  `email` VARCHAR(190) NOT NULL,
  `password_hash` VARCHAR(255) NOT NULL,
  `avatar` VARCHAR(255) DEFAULT NULL,
  `created_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_users_email` (`email`),
  KEY `fk_users_role` (`role_id`),
  CONSTRAINT `fk_users_role` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 3. Bảng dự án
CREATE TABLE `projects` (
  `id` INT(11) NOT NULL AUTO_INCREMENT,
  `user_id` INT(11) NOT NULL,
  `name` VARCHAR(150) NOT NULL,
  `description` TEXT DEFAULT NULL,
  `created_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_projects_user` (`user_id`),
  CONSTRAINT `fk_projects_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 4. Bảng nhãn
CREATE TABLE `labels` (
  `id` INT(11) NOT NULL AUTO_INCREMENT,
  `user_id` INT(11) NOT NULL,
  `name` VARCHAR(100) NOT NULL,
  `color` VARCHAR(20) NOT NULL DEFAULT '#6366F1',
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_labels_user_name` (`user_id`, `name`),
  CONSTRAINT `fk_labels_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 5. Bảng công việc
CREATE TABLE `tasks` (
  `id` INT(11) NOT NULL AUTO_INCREMENT,
  `user_id` INT(11) NOT NULL,
  `project_id` INT(11) DEFAULT NULL,
  `title` VARCHAR(255) NOT NULL,
  `description` TEXT DEFAULT NULL,
  `priority` ENUM('Thấp','Trung bình','Cao') NOT NULL DEFAULT 'Trung bình',
  `status` ENUM('Chưa thực hiện','Đang thực hiện','Hoàn thành') NOT NULL DEFAULT 'Chưa thực hiện',
  `start_date` DATE DEFAULT NULL,
  `due_date` DATE DEFAULT NULL,
  `created_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_tasks_user_status` (`user_id`, `status`),
  KEY `idx_tasks_project` (`project_id`),
  KEY `idx_tasks_due_date` (`due_date`),
  CONSTRAINT `fk_tasks_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_tasks_project` FOREIGN KEY (`project_id`) REFERENCES `projects` (`id`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 6. Bảng trung gian công việc - nhãn (N-N)
CREATE TABLE `task_labels` (
  `task_id` INT(11) NOT NULL,
  `label_id` INT(11) NOT NULL,
  PRIMARY KEY (`task_id`, `label_id`),
  KEY `fk_task_labels_label` (`label_id`),
  CONSTRAINT `fk_task_labels_task` FOREIGN KEY (`task_id`) REFERENCES `tasks` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_task_labels_label` FOREIGN KEY (`label_id`) REFERENCES `labels` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 7. Bảng nhắc nhở
CREATE TABLE `reminders` (
  `id` INT(11) NOT NULL AUTO_INCREMENT,
  `task_id` INT(11) NOT NULL,
  `user_id` INT(11) NOT NULL,
  `remind_at` DATETIME NOT NULL,
  `note` VARCHAR(255) DEFAULT NULL,
  `status` ENUM('Chưa nhắc','Đã nhắc','Đã hủy') NOT NULL DEFAULT 'Chưa nhắc',
  `created_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `fk_reminders_task` (`task_id`),
  KEY `idx_reminders_user_status` (`user_id`, `status`),
  KEY `idx_reminders_time` (`remind_at`),
  CONSTRAINT `fk_reminders_task` FOREIGN KEY (`task_id`) REFERENCES `tasks` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_reminders_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dữ liệu mẫu (Mật khẩu admin@example.com: Admin123! | user mẫu: password)
INSERT INTO `users` (`id`, `role_id`, `full_name`, `email`, `password_hash`) VALUES
(1, 1, 'Quản trị viên', 'admin@example.com', '$2y$12$eHtE1TivlThG3vpmBaHbzewyRZXxQZSp7kvVPUfO0QyqZ7Fy0VPfy'),
(2, 2, 'Vũ Đình Hiệu', 'sfjd@gmail.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi');

INSERT INTO `projects` (`id`, `user_id`, `name`, `description`) VALUES
(1, 2, 'Dự án học tập', 'Quản lý việc học tập và bài tập lớn'),
(2, 2, 'Dự án cá nhân', 'Rèn luyện kỹ năng và thói quen hằng ngày');

INSERT INTO `labels` (`id`, `user_id`, `name`, `color`) VALUES
(1, 2, 'Học tập', '#3498DB'),
(2, 2, 'Quan trọng', '#E74C3C'),
(3, 2, 'Cá nhân', '#10B981');

INSERT INTO `tasks` (`id`, `user_id`, `project_id`, `title`, `description`, `priority`, `status`, `start_date`, `due_date`) VALUES
(1, 2, 1, 'Ôn tập truy vấn SQL', 'Thực hành JOIN, GROUP BY và tối ưu chỉ mục', 'Cao', 'Đang thực hiện', CURDATE(), DATE_ADD(CURDATE(), INTERVAL 2 DAY)),
(2, 2, 1, 'Hoàn thiện báo cáo MVC', 'Kiểm thử đầy đủ các chức năng CRUD và REST API', 'Trung bình', 'Chưa thực hiện', CURDATE(), DATE_ADD(CURDATE(), INTERVAL 5 DAY)),
(3, 2, 2, 'Đọc sách chuyên ngành', 'Đọc 30 trang mỗi tối', 'Thấp', 'Chưa thực hiện', CURDATE(), DATE_ADD(CURDATE(), INTERVAL 7 DAY));

INSERT INTO `task_labels` (`task_id`, `label_id`) VALUES
(1, 1),
(1, 2),
(2, 1),
(3, 3);

INSERT INTO `reminders` (`id`, `task_id`, `user_id`, `remind_at`, `note`, `status`) VALUES
(1, 1, 2, DATE_ADD(NOW(), INTERVAL 2 HOUR), 'Ôn lại phần Subquery và Index', 'Chưa nhắc'),
(2, 2, 2, DATE_ADD(NOW(), INTERVAL 1 DAY), 'Rà soát lại giao diện trước khi nộp', 'Chưa nhắc');
