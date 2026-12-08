CREATE DATABASE IF NOT EXISTS quanly_congviec CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE quanly_congviec;

CREATE TABLE IF NOT EXISTS roles (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(30) NOT NULL UNIQUE
);
INSERT IGNORE INTO roles (id,name) VALUES (1,'admin'),(2,'user');

CREATE TABLE IF NOT EXISTS users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  role_id INT NOT NULL DEFAULT 2,
  full_name VARCHAR(120) NOT NULL,
  email VARCHAR(190) NOT NULL UNIQUE,
  password_hash VARCHAR(255) NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_users_role FOREIGN KEY (role_id) REFERENCES roles(id)
);

CREATE TABLE IF NOT EXISTS tasks (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT NOT NULL,
  title VARCHAR(255) NOT NULL,
  description TEXT NULL,
  priority ENUM('Thấp','Trung bình','Cao') NOT NULL DEFAULT 'Trung bình',
  status ENUM('Chưa thực hiện','Đang thực hiện','Hoàn thành') NOT NULL DEFAULT 'Chưa thực hiện',
  start_date DATE NULL,
  due_date DATE NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  CONSTRAINT fk_tasks_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
  INDEX idx_tasks_user_status (user_id,status),
  INDEX idx_tasks_due_date (due_date)
);

-- Tài khoản admin demo: admin@example.com / Admin123!
-- Hash được tạo bằng password_hash() trong PHP khi chạy setup_admin.php
