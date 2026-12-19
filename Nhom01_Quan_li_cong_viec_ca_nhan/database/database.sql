-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Tệp mẫu cho kho mã: chỉ chứa dữ liệu giả (admin@example.com, user1@example.com, user2@example.com).
-- Mật khẩu tài khoản thử được gửi riêng cho giảng viên, không ghi trong tệp này.
-- Phiên bản máy phục vụ: 8.0.46
-- Phiên bản PHP: 8.3.36

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Cơ sở dữ liệu: quanly_congviec (tạo CSDL utf8mb4 rồi nhập tệp này)
--

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `labels`
--

CREATE TABLE `labels` (
  `id` int NOT NULL,
  `user_id` int NOT NULL,
  `name` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `color` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '#6366F1'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `labels`
--

INSERT INTO `labels` (`id`, `user_id`, `name`, `color`) VALUES
(1, 2, 'Học tập', '#3E7A3F'),
(2, 2, 'Quan trọng', '#F26464'),
(3, 2, 'Đời sống', '#2B2C7D'),
(4, 3, 'Học tập', '#6366F1');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `login_attempts`
--

CREATE TABLE `login_attempts` (
  `id` bigint UNSIGNED NOT NULL,
  `email` varchar(190) COLLATE utf8mb4_unicode_ci NOT NULL,
  `ip_hash` char(64) COLLATE utf8mb4_unicode_ci NOT NULL,
  `attempted_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `notifications`
--

CREATE TABLE `notifications` (
  `id` bigint UNSIGNED NOT NULL,
  `user_id` int NOT NULL,
  `task_id` int DEFAULT NULL,
  `reminder_id` int DEFAULT NULL,
  `channel` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'in_app',
  `title` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `body` varchar(500) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '',
  `dedupe_key` varchar(128) COLLATE utf8mb4_unicode_ci NOT NULL,
  `is_read` tinyint(1) NOT NULL DEFAULT '0',
  `read_at` datetime DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `notification_settings`
--

CREATE TABLE `notification_settings` (
  `user_id` int NOT NULL,
  `in_app_enabled` tinyint(1) NOT NULL DEFAULT '1',
  `desktop_enabled` tinyint(1) NOT NULL DEFAULT '0',
  `email_enabled` tinyint(1) NOT NULL DEFAULT '0',
  `updated_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `notification_settings`
--

INSERT INTO `notification_settings` (`user_id`, `in_app_enabled`, `desktop_enabled`, `email_enabled`, `updated_at`) VALUES
(2, 1, 0, 0, '2026-12-18 09:00:00'),
(3, 1, 0, 0, '2026-12-18 09:00:00');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `password_resets`
--

CREATE TABLE `password_resets` (
  `id` bigint UNSIGNED NOT NULL,
  `user_id` int NOT NULL,
  `email` varchar(190) COLLATE utf8mb4_unicode_ci NOT NULL,
  `token_hash` char(64) COLLATE utf8mb4_unicode_ci NOT NULL,
  `ip_hash` char(64) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `expires_at` datetime NOT NULL,
  `used_at` datetime DEFAULT NULL,
  `attempts` tinyint UNSIGNED NOT NULL DEFAULT '0'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `projects`
--

CREATE TABLE `projects` (
  `id` int NOT NULL,
  `user_id` int NOT NULL,
  `name` varchar(150) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `projects`
--

INSERT INTO `projects` (`id`, `user_id`, `name`, `description`, `created_at`) VALUES
(1, 2, 'Bài tập lớn Lập trình web', 'Dự án mẫu cho tài khoản thử', '2026-12-18 09:10:00'),
(2, 2, 'Việc cá nhân', NULL, '2026-12-18 09:12:00'),
(3, 3, 'Ôn tập cuối kỳ', NULL, '2026-12-18 09:20:00');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `reminders`
--

CREATE TABLE `reminders` (
  `id` int NOT NULL,
  `task_id` int NOT NULL,
  `user_id` int NOT NULL,
  `remind_at` datetime NOT NULL,
  `note` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status` enum('Chưa nhắc','Đã nhắc','Đã hủy') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Chưa nhắc',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `notify_in_app` tinyint(1) NOT NULL DEFAULT '1',
  `notify_desktop` tinyint(1) NOT NULL DEFAULT '0',
  `notify_email` tinyint(1) NOT NULL DEFAULT '0',
  `lead_minutes` int UNSIGNED DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `reminders`
--

INSERT INTO `reminders` (`id`, `task_id`, `user_id`, `remind_at`, `note`, `status`, `created_at`, `notify_in_app`, `notify_desktop`, `notify_email`, `lead_minutes`) VALUES
(1, 2, 2, '2026-12-22 08:00:00', 'Hạn nộp phần CSV', 'Chưa nhắc', '2026-12-18 09:30:00', 1, 0, 0, 60),
(2, 3, 2, '2026-12-25 07:30:00', '', 'Chưa nhắc', '2026-12-18 09:31:00', 1, 0, 0, NULL);

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `roles`
--

CREATE TABLE `roles` (
  `id` int NOT NULL,
  `name` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `roles`
--

INSERT INTO `roles` (`id`, `name`) VALUES
(1, 'admin'),
(2, 'user');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `tasks`
--

CREATE TABLE `tasks` (
  `id` int NOT NULL,
  `user_id` int NOT NULL,
  `project_id` int DEFAULT NULL,
  `title` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci,
  `priority` enum('Thấp','Trung bình','Cao') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Trung bình',
  `status` enum('Chưa thực hiện','Đang thực hiện','Hoàn thành') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Chưa thực hiện',
  `start_date` date DEFAULT NULL,
  `due_date` date DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `tasks`
--

INSERT INTO `tasks` (`id`, `user_id`, `project_id`, `title`, `description`, `priority`, `status`, `start_date`, `due_date`, `created_at`, `updated_at`) VALUES
(1, 2, 1, 'Thiết kế cơ sở dữ liệu', 'Vẽ ERD và viết tệp database.sql', 'Cao', 'Hoàn thành', '2026-12-10', '2026-12-14', '2026-12-18 09:15:00', '2026-12-18 09:15:00'),
(2, 2, 1, 'Viết chức năng nhập xuất CSV', 'Có tệp mẫu và kiểm tra dòng lỗi, dòng trùng', 'Cao', 'Đang thực hiện', '2026-12-15', '2026-12-22', '2026-12-18 09:16:00', '2026-12-18 09:16:00'),
(3, 2, 1, 'Viết báo cáo nhóm', 'Điền kết quả kiểm thử vào Bảng 4.1', 'Trung bình', 'Chưa thực hiện', '2026-12-18', '2026-12-25', '2026-12-18 09:17:00', '2026-12-18 09:17:00'),
(4, 2, 2, 'Mua sách tham khảo', NULL, 'Thấp', 'Chưa thực hiện', NULL, '2026-12-28', '2026-12-18 09:18:00', '2026-12-18 09:18:00'),
(5, 2, NULL, 'Dọn dẹp hộp thư', '', 'Thấp', 'Hoàn thành', NULL, NULL, '2026-12-18 09:19:00', '2026-12-18 09:19:00'),
(6, 3, 3, 'Ôn chương 3', 'Dữ liệu của tài khoản thử thứ hai, dùng kiểm tra cô lập dữ liệu', 'Trung bình', 'Đang thực hiện', '2026-12-18', '2026-12-30', '2026-12-18 09:21:00', '2026-12-18 09:21:00'),
(7, 3, NULL, 'Làm bài tập tuần 15', '', 'Cao', 'Chưa thực hiện', NULL, '2026-12-24', '2026-12-18 09:22:00', '2026-12-18 09:22:00');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `task_labels`
--

CREATE TABLE `task_labels` (
  `task_id` int NOT NULL,
  `label_id` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `task_labels`
--

INSERT INTO `task_labels` (`task_id`, `label_id`) VALUES
(1, 1),
(2, 1),
(2, 2),
(3, 1),
(4, 3),
(6, 4);

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `users`
--

CREATE TABLE `users` (
  `id` int NOT NULL,
  `role_id` int NOT NULL DEFAULT '2',
  `full_name` varchar(120) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(190) COLLATE utf8mb4_unicode_ci NOT NULL,
  `password_hash` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `avatar` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `auth_version` int UNSIGNED NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `users`
--

INSERT INTO `users` (`id`, `role_id`, `full_name`, `email`, `password_hash`, `avatar`, `is_active`, `auth_version`, `created_at`) VALUES
(1, 1, 'Quản trị viên Demo', 'admin@example.com', '$2y$12$yJUjTMT3mYIjQoH9T/xpXehZnCFVCjFZ/ELP3YNOnQUG2eqOdWnhq', NULL, 1, 0, '2026-12-18 08:00:00'),
(2, 2, 'Người dùng Demo 1', 'user1@example.com', '$2y$12$LmOXh7HAlCHghXEthEsa4OTeoTipjNzKY4rVqHunV3ONcvGLVlazS', NULL, 1, 0, '2026-12-18 08:05:00'),
(3, 2, 'Người dùng Demo 2', 'user2@example.com', '$2y$12$LmOXh7HAlCHghXEthEsa4OTeoTipjNzKY4rVqHunV3ONcvGLVlazS', NULL, 1, 0, '2026-12-18 08:10:00');

--
-- Chỉ mục cho các bảng đã đổ
--

--
-- Chỉ mục cho bảng `labels`
--
ALTER TABLE `labels`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_labels_user_name` (`user_id`,`name`);

--
-- Chỉ mục cho bảng `login_attempts`
--
ALTER TABLE `login_attempts`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_login_attempts_ip_time` (`ip_hash`,`attempted_at`),
  ADD KEY `idx_login_attempts_email_ip_time` (`email`,`ip_hash`,`attempted_at`),
  ADD KEY `idx_login_attempts_time` (`attempted_at`);

--
-- Chỉ mục cho bảng `notifications`
--
ALTER TABLE `notifications`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uniq_notifications_user_dedupe` (`user_id`,`dedupe_key`),
  ADD KEY `idx_notifications_user_read_time` (`user_id`,`is_read`,`created_at`),
  ADD KEY `idx_notifications_task` (`task_id`),
  ADD KEY `idx_notifications_reminder` (`reminder_id`);

--
-- Chỉ mục cho bảng `notification_settings`
--
ALTER TABLE `notification_settings`
  ADD PRIMARY KEY (`user_id`);

--
-- Chỉ mục cho bảng `password_resets`
--
ALTER TABLE `password_resets`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_password_resets_token` (`token_hash`),
  ADD KEY `idx_password_resets_email_time` (`email`,`created_at`),
  ADD KEY `idx_password_resets_ip_time` (`ip_hash`,`created_at`),
  ADD KEY `idx_password_resets_user` (`user_id`);

--
-- Chỉ mục cho bảng `projects`
--
ALTER TABLE `projects`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_projects_user` (`user_id`);

--
-- Chỉ mục cho bảng `reminders`
--
ALTER TABLE `reminders`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_reminders_task` (`task_id`),
  ADD KEY `idx_reminders_user_status` (`user_id`,`status`),
  ADD KEY `idx_reminders_time` (`remind_at`);

--
-- Chỉ mục cho bảng `roles`
--
ALTER TABLE `roles`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_roles_name` (`name`);

--
-- Chỉ mục cho bảng `tasks`
--
ALTER TABLE `tasks`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_tasks_user_status` (`user_id`,`status`),
  ADD KEY `idx_tasks_project` (`project_id`),
  ADD KEY `idx_tasks_due_date` (`due_date`);

--
-- Chỉ mục cho bảng `task_labels`
--
ALTER TABLE `task_labels`
  ADD PRIMARY KEY (`task_id`,`label_id`),
  ADD KEY `fk_task_labels_label` (`label_id`);

--
-- Chỉ mục cho bảng `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_users_email` (`email`),
  ADD KEY `fk_users_role` (`role_id`);

--
-- AUTO_INCREMENT cho các bảng đã đổ
--

--
-- AUTO_INCREMENT cho bảng `labels`
--
ALTER TABLE `labels`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT cho bảng `login_attempts`
--
ALTER TABLE `login_attempts`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=1;

--
-- AUTO_INCREMENT cho bảng `notifications`
--
ALTER TABLE `notifications`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=1;

--
-- AUTO_INCREMENT cho bảng `password_resets`
--
ALTER TABLE `password_resets`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=1;

--
-- AUTO_INCREMENT cho bảng `projects`
--
ALTER TABLE `projects`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT cho bảng `reminders`
--
ALTER TABLE `reminders`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT cho bảng `roles`
--
ALTER TABLE `roles`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT cho bảng `tasks`
--
ALTER TABLE `tasks`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT cho bảng `users`
--
ALTER TABLE `users`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- Các ràng buộc cho các bảng đã đổ
--

--
-- Các ràng buộc cho bảng `labels`
--
ALTER TABLE `labels`
  ADD CONSTRAINT `fk_labels_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Các ràng buộc cho bảng `notifications`
--
ALTER TABLE `notifications`
  ADD CONSTRAINT `fk_notifications_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Các ràng buộc cho bảng `notification_settings`
--
ALTER TABLE `notification_settings`
  ADD CONSTRAINT `fk_notification_settings_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Các ràng buộc cho bảng `password_resets`
--
ALTER TABLE `password_resets`
  ADD CONSTRAINT `fk_password_resets_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Các ràng buộc cho bảng `projects`
--
ALTER TABLE `projects`
  ADD CONSTRAINT `fk_projects_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Các ràng buộc cho bảng `reminders`
--
ALTER TABLE `reminders`
  ADD CONSTRAINT `fk_reminders_task` FOREIGN KEY (`task_id`) REFERENCES `tasks` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_reminders_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Các ràng buộc cho bảng `tasks`
--
ALTER TABLE `tasks`
  ADD CONSTRAINT `fk_tasks_project` FOREIGN KEY (`project_id`) REFERENCES `projects` (`id`) ON DELETE SET NULL ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_tasks_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Các ràng buộc cho bảng `task_labels`
--
ALTER TABLE `task_labels`
  ADD CONSTRAINT `fk_task_labels_label` FOREIGN KEY (`label_id`) REFERENCES `labels` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_task_labels_task` FOREIGN KEY (`task_id`) REFERENCES `tasks` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Các ràng buộc cho bảng `users`
--
ALTER TABLE `users`
  ADD CONSTRAINT `fk_users_role` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
