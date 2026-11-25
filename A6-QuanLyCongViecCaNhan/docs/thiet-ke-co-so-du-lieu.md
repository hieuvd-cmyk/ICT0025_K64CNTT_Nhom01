# Tài liệu thiết kế cơ sở dữ liệu — Hệ thống Quản lý Công việc Cá nhân (`A6-QuanLyCongViecCaNhan`)

## 1. Tổng quan CSDL
* **Tên cơ sở dữ liệu:** `quanly_congviec`
* **Hệ quản trị CSDL:** MySQL / MariaDB (thông qua XAMPP)
* **Bộ ký tự và đối chiếu:** `utf8mb4` / `utf8mb4_unicode_ci`
* **Engine:** `InnoDB` (hỗ trợ khóa ngoại và giao dịch ACID)

## 2. Các thực thể và bảng dữ liệu chính
Hệ thống gồm các bảng chính phục vụ quản lý tài khoản, công việc, dự án, nhãn và nhắc việc:
1. `users`: Lưu thông tin tài khoản người dùng.
2. `projects`: Lưu danh sách dự án phân nhóm công việc theo từng người dùng.
3. `tags`: Lưu danh sách nhãn phân loại công việc theo từng người dùng.
4. `tasks`: Lưu thông tin chi tiết từng công việc cá nhân.
5. `task_tags`: Bảng liên kết nhiều-nhiều (`N:N`) giữa `tasks` và `tags`.
6. `reminders`: Lưu lịch nhắc nhở gắn với công việc.

## 3. Đặc tả chi tiết các bảng liên quan đến phân hệ Công việc

### 3.1. Bảng `tasks`
| Tên cột | Kiểu dữ liệu | Ràng buộc / Mặc định | Ý nghĩa |
| :--- | :--- | :--- | :--- |
| `id` | `INT UNSIGNED` | `PRIMARY KEY AUTO_INCREMENT` | Khóa chính, mã định danh công việc |
| `user_id` | `INT UNSIGNED` | `NOT NULL`, `FK -> users(id)` | Mã người dùng sở hữu công việc |
| `project_id` | `INT UNSIGNED` | `NULL`, `FK -> projects(id) ON DELETE SET NULL` | Mã dự án (có thể để trống nếu không thuộc dự án) |
| `title` | `VARCHAR(255)` | `NOT NULL` | Tiêu đề công việc |
| `description` | `TEXT` | `NULL` | Mô tả chi tiết nội dung công việc |
| `status` | `ENUM('pending','in_progress','completed','cancelled')` | `NOT NULL DEFAULT 'pending'` | Trạng thái xử lý công việc |
| `priority` | `ENUM('low','medium','high','urgent')` | `NOT NULL DEFAULT 'medium'` | Mức độ ưu tiên |
| `due_date` | `DATE` (hoặc `DATETIME`) | `NULL` | Ngày / thời điểm hạn chót |
| `created_at` | `TIMESTAMP` | `DEFAULT CURRENT_TIMESTAMP` | Thời điểm tạo bản ghi |
| `updated_at` | `TIMESTAMP` | `DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP` | Thời điểm cập nhật gần nhất |

### 3.2. Bảng trung gian `task_tags`
| Tên cột | Kiểu dữ liệu | Ràng buộc / Mặc định | Ý nghĩa |
| :--- | :--- | :--- | :--- |
| `task_id` | `INT UNSIGNED` | `NOT NULL`, `PK`, `FK -> tasks(id) ON DELETE CASCADE` | Mã công việc |
| `tag_id` | `INT UNSIGNED` | `NOT NULL`, `PK`, `FK -> tags(id) ON DELETE CASCADE` | Mã nhãn |

### 3.3. Bảng tham chiếu `projects` và `tags`
* `projects`: `id` (`PK`), `user_id` (`FK -> users(id)`), `name` (`VARCHAR(150)`), `color` (`VARCHAR(20)`), `description` (`TEXT`), `created_at`, `updated_at`.
* `tags`: `id` (`PK`), `user_id` (`FK -> users(id)`), `name` (`VARCHAR(100)`), `color` (`VARCHAR(20)`), `created_at`.

## 4. Chỉ mục và mối quan hệ
* **Chỉ mục khuyến nghị trên `tasks`:**
  * `INDEX idx_tasks_user_status (user_id, status)` để tăng tốc lọc và thống kê theo trạng thái.
  * `INDEX idx_tasks_user_due (user_id, due_date)` để hỗ trợ sắp xếp theo hạn chót.
  * `INDEX idx_tasks_project (project_id)` để lọc theo dự án.
* **Quan hệ dữ liệu:**
  * Một `users` có nhiều `tasks` (`1:N`).
  * Một `projects` có thể chứa nhiều `tasks` (`1:N`), khi xóa dự án thì `tasks.project_id` chuyển thành `NULL`.
  * Nhiều `tasks` có thể gắn nhiều `tags` thông qua `task_tags` (`N:N`), xóa công việc hoặc nhãn sẽ tự động dọn dòng liên kết tương ứng.

## 5. Kịch bản SQL mẫu khởi tạo bảng `tasks` và `task_tags`

```sql
CREATE DATABASE IF NOT EXISTS `quanly_congviec`
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE `quanly_congviec`;

CREATE TABLE IF NOT EXISTS `tasks` (
    `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `user_id` INT UNSIGNED NOT NULL,
    `project_id` INT UNSIGNED NULL DEFAULT NULL,
    `title` VARCHAR(255) NOT NULL,
    `description` TEXT NULL,
    `status` ENUM('pending', 'in_progress', 'completed', 'cancelled') NOT NULL DEFAULT 'pending',
    `priority` ENUM('low', 'medium', 'high', 'urgent') NOT NULL DEFAULT 'medium',
    `due_date` DATE NULL DEFAULT NULL,
    `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    INDEX `idx_tasks_user_status` (`user_id`, `status`),
    INDEX `idx_tasks_user_due` (`user_id`, `due_date`),
    INDEX `idx_tasks_project` (`project_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `task_tags` (
    `task_id` INT UNSIGNED NOT NULL,
    `tag_id` INT UNSIGNED NOT NULL,
    PRIMARY KEY (`task_id`, `tag_id`),
    CONSTRAINT `fk_task_tags_task`
        FOREIGN KEY (`task_id`) REFERENCES `tasks` (`id`)
        ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;