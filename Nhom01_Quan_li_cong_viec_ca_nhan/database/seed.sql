-- CHỈ DÙNG LOCAL/DEMO. KHÔNG CHẠY TRÊN PRODUCTION: tài khoản mẫu dùng mật khẩu mặc định "password".

USE quanly_congviec;

-- 1. Tài khoản người dùng mẫu (mật khẩu: password)
INSERT IGNORE INTO users (role_id, full_name, email, password_hash) VALUES
  (2, 'Sỏn Sạ Vẳn', 'sonsavan@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi'),
  (2, 'Mai Lan', 'mailan@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi');

SET @uid_son = (SELECT id FROM users WHERE email = 'sonsavan@example.com' LIMIT 1);
SET @uid_lan = (SELECT id FROM users WHERE email = 'mailan@example.com' LIMIT 1);

-- 2. Công việc mẫu cho Sỏn Sạ Vẳn (bao gồm quá hạn, hôm nay, sắp tới và đã hoàn thành)
INSERT INTO tasks (user_id, title, description, priority, status, start_date, due_date) VALUES
  (@uid_son, 'Hoàn thiện trang Dashboard thống kê', 'Hiển thị biểu đồ tiến độ, phân bổ mức ưu tiên và danh sách công việc sắp đến hạn.', 'Cao', 'Đang thực hiện', CURDATE() - INTERVAL 2 DAY, CURDATE() + INTERVAL 1 DAY),
  (@uid_son, 'Kiểm thử chức năng nhắc nhở (Reminders)', 'Kiểm tra thêm, sửa, xóa và cập nhật trạng thái nhắc nhở bằng AJAX.', 'Cao', 'Chưa thực hiện', CURDATE() - INTERVAL 3 DAY, CURDATE() - INTERVAL 1 DAY),
  (@uid_son, 'Viết tài liệu test-cases.md và test-results.md', 'Tổng hợp kịch bản kiểm thử chức năng, bảo mật CSRF/XSS và kết quả thực tế trên XAMPP.', 'Trung bình', 'Đang thực hiện', CURDATE(), CURDATE() + INTERVAL 3 DAY),
  (@uid_son, 'Tối ưu giao diện responsive trên điện thoại', 'Kiểm tra bảng công việc, thẻ thống kê và form nhắc nhở ở màn hình dưới 700px.', 'Trung bình', 'Chưa thực hiện', CURDATE() + INTERVAL 1 DAY, CURDATE() + INTERVAL 5 DAY),
  (@uid_son, 'Tạo dữ liệu mẫu database/seed.sql', 'Chuẩn bị dữ liệu tài khoản, công việc và nhắc nhở để phục vụ buổi báo cáo.', 'Thấp', 'Hoàn thành', CURDATE() - INTERVAL 5 DAY, CURDATE() - INTERVAL 2 DAY),
  (@uid_son, 'Cập nhật tiến độ dự án docs/tien-do-du-an.md', 'Ghi nhận tiến độ hoàn thành các hạng mục của nhóm 01 trước ngày nộp bài.', 'Thấp', 'Hoàn thành', CURDATE() - INTERVAL 4 DAY, CURDATE() - INTERVAL 1 DAY);

-- 3. Công việc mẫu cho Mai Lan
INSERT INTO tasks (user_id, title, description, priority, status, start_date, due_date) VALUES
  (@uid_lan, 'Rà soát chức năng nhập/xuất CSV', 'Kiểm tra định dạng UTF-8 BOM và báo lỗi khi tệp CSV sai tiêu đề.', 'Cao', 'Đang thực hiện', CURDATE() - INTERVAL 1 DAY, CURDATE() + INTERVAL 2 DAY),
  (@uid_lan, 'Chuẩn bị slide thuyết trình Nhóm 01', 'Tổng hợp ảnh chụp màn hình các chức năng chính của TaskFlow.', 'Trung bình', 'Chưa thực hiện', CURDATE(), CURDATE() + INTERVAL 4 DAY);

-- 4. Nhắc nhở mẫu cho Sỏn Sạ Vẳn
SET @t1 = (SELECT id FROM tasks WHERE user_id = @uid_son AND title = 'Hoàn thiện trang Dashboard thống kê' ORDER BY id DESC LIMIT 1);
SET @t2 = (SELECT id FROM tasks WHERE user_id = @uid_son AND title = 'Kiểm thử chức năng nhắc nhở (Reminders)' ORDER BY id DESC LIMIT 1);
SET @t3 = (SELECT id FROM tasks WHERE user_id = @uid_son AND title = 'Viết tài liệu test-cases.md và test-results.md' ORDER BY id DESC LIMIT 1);
SET @t5 = (SELECT id FROM tasks WHERE user_id = @uid_son AND title = 'Tạo dữ liệu mẫu database/seed.sql' ORDER BY id DESC LIMIT 1);

INSERT INTO reminders (task_id, user_id, remind_at, note, status) VALUES
  (@t2, @uid_son, NOW() - INTERVAL 2 HOUR, 'Kiểm tra lại kịch bản xóa và đổi trạng thái AJAX trước khi họp nhóm.', 'Chưa nhắc'),
  (@t1, @uid_son, NOW() + INTERVAL 3 HOUR, 'Chụp ảnh màn hình Dashboard sau khi hoàn thành để đưa vào báo cáo.', 'Chưa nhắc'),
  (@t3, @uid_son, NOW() + INTERVAL 1 DAY, 'Điền kết quả kiểm thử thực tế vào tests/test-results.md.', 'Chưa nhắc'),
  (@t5, @uid_son, NOW() - INTERVAL 1 DAY, 'Đã chạy thử import seed.sql trên phpMyAdmin thành công.', 'Đã nhắc');
