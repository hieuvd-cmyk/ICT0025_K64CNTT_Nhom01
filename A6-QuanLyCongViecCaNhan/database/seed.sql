-- ============================================================================
-- DỮ LIỆU MẪU (SEED DATA) - HỆ THỐNG QUẢN LÝ CÔNG VIỆC CÁ NHÂN
-- Dự án: A6-QuanLyCongViecCaNhan (Nhóm 01 - Lớp K64 ĐH CNTT A)
-- Người phụ trách: Thành viên 4 - VILASACK SONESAVANH (Sỏn Sạ Vẳn)
-- Lưu ý: Chạy file database/schema.sql (hoặc quanLyCongViec.sql) trước khi chạy file này.
-- Mật khẩu đăng nhập mẫu cho tất cả tài khoản bên dưới: password
-- (Đã mã hóa bằng bcrypt chuẩn PHP password_hash('password', PASSWORD_BCRYPT))
-- ============================================================================

USE quanly_congviec;

SET FOREIGN_KEY_CHECKS = 0;
TRUNCATE TABLE nhac_nho;
TRUNCATE TABLE congviec_nhan;
TRUNCATE TABLE nhan;
TRUNCATE TABLE congviec;
TRUNCATE TABLE duan;
TRUNCATE TABLE nguoidung;
SET FOREIGN_KEY_CHECKS = 1;

-- ==========================================
-- 1. DỮ LIỆU MẪU BẢNG NGUOIDUNG
-- Mật khẩu đăng nhập mẫu: password
-- ==========================================
INSERT INTO nguoidung (nguoidung_id, hoten, email, matkhau, ngaytao) VALUES
(1, 'Vũ Đình Hiệu',          'hieu.vd@utb.edu.vn',       '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '2026-10-01 08:00:00'),
(2, 'Quàng Thị Mai Lan',     'lan.qtm@utb.edu.vn',       '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '2026-10-02 09:15:00'),
(3, 'Vilasack Sonesavanh',   'sonesavanh@utb.edu.vn',    '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '2026-10-03 10:30:00'),
(4, 'Khamphavanh Vithakone', 'vithakone@utb.edu.vn',     '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '2026-10-04 14:00:00');

-- ==========================================
-- 2. DỮ LIỆU MẪU BẢNG DUAN
-- ==========================================
INSERT INTO duan (duan_id, nguoidung_id, tenduan, mota, ngaytao) VALUES
(1, 1, 'Đồ án Lập trình Web PHP',     'Xây dựng hệ thống Quản lý công việc cá nhân theo mô hình MVC', '2026-10-05 08:30:00'),
(2, 1, 'Ôn thi học kỳ I',             'Lập kế hoạch ôn tập các môn chuyên ngành CNTT',                 '2026-10-10 19:00:00'),
(3, 1, 'Kế hoạch cá nhân tháng 11',   'Các mục tiêu rèn luyện thể chất, đọc sách và ngoại ngữ',       '2026-11-01 07:00:00'),
(4, 2, 'Thiết kế CSDL & Backend',     'Phân tích ERD, viết SQL và xây dựng phân hệ công việc',        '2026-10-06 09:00:00'),
(5, 3, 'Theo dõi tiến độ & Kiểm thử', 'Hoàn thiện Dashboard, Nhắc việc, dữ liệu mẫu và kiểm thử',     '2026-10-07 10:00:00');

-- ==========================================
-- 3. DỮ LIỆU MẪU BẢNG CONGVIEC
-- Bao phủ đủ 3 trạng thái (Chưa làm, Đang làm, Hoàn thành),
-- 3 mức ưu tiên (Thấp, Trung bình, Cao), cả công việc quá hạn và sắp đến hạn.
-- ==========================================
INSERT INTO congviec (congviec_id, nguoidung_id, duan_id, tieude, mota, mucuutien, trangthai, ngaybatdau, hanhoanthanh) VALUES
-- Công việc của người dùng 1 (Vũ Đình Hiệu)
(1,  1, 1, 'Thiết kế cấu trúc thư mục MVC',          'Khởi tạo repository GitHub và phân quyền cho các thành viên',            'Cao',        'Hoàn thành', '2026-10-05 08:30:00', '2026-10-12 23:59:00'),
(2,  1, 1, 'Xây dựng chức năng Đăng nhập/Đăng ký',   'Sử dụng password_hash, session_regenerate_id và CSRF token',             'Cao',        'Hoàn thành', '2026-10-13 08:00:00', '2026-10-25 23:59:00'),
(3,  1, 1, 'Tích hợp phân hệ Dashboard & Nhắc việc', 'Gộp nhánh Git của các thành viên và kiểm thử toàn bộ luồng',             'Cao',        'Đang làm',   '2026-11-18 09:00:00', '2026-11-26 23:59:00'),
(4,  1, 1, 'Viết tài liệu báo cáo cuối kỳ',          'Tổng hợp tài liệu thiết kế CSDL, giao diện và kết quả kiểm thử',         'Trung bình', 'Chưa làm',   '2026-11-24 08:00:00', '2026-12-05 23:59:00'),
(5,  1, 2, 'Ôn tập truy vấn SQL & Prepared Statement','Làm hết bài tập Chương 3 và Chương 4 trong giáo trình',                 'Cao',        'Đang làm',   '2026-11-10 19:00:00', '2026-11-20 22:00:00'),
(6,  1, 2, 'Luyện tập AJAX với Fetch API',           'Thực hành gọi JSON từ PHP và cập nhật DOM không tải lại trang',          'Trung bình', 'Hoàn thành', '2026-11-01 18:00:00', '2026-11-15 22:00:00'),
(7,  1, 3, 'Đọc sách Clean Code (Chương 1–3)',       'Ghi chú các nguyên tắc đặt tên biến, viết hàm ngắn gọn',                 'Thấp',       'Đang làm',   '2026-11-05 20:00:00', '2026-11-30 22:00:00'),
(8,  1, NULL, 'Gia hạn thẻ thư viện trường',         'Mang thẻ sinh viên lên phòng thư viện trước khi hết hạn',                'Thấp',       'Chưa làm',   '2026-11-22 08:00:00', '2026-11-28 17:00:00'),

-- Công việc của người dùng 2 (Quàng Thị Mai Lan)
(9,  2, 4, 'Viết kịch bản SQL tạo 6 bảng CSDL',      'Hoàn thiện khóa chính, khóa ngoại, ENUM và import kiểm thử trên XAMPP',  'Cao',        'Hoàn thành', '2026-10-06 09:00:00', '2026-10-20 23:59:00'),
(10, 2, 4, 'Xây dựng CRUD công việc (TaskController)','Hoàn thiện thêm, sửa, xóa, xem chi tiết và lọc công việc',               'Cao',        'Đang làm',   '2026-11-01 08:00:00', '2026-11-25 23:59:00'),

-- Công việc của người dùng 3 (Vilasack Sonesavanh)
(11, 3, 5, 'Xây dựng DashboardController và giao diện thống kê', 'Thống kê tiến độ theo trạng thái, ưu tiên, dự án và nhãn',   'Cao',        'Hoàn thành', '2026-11-10 08:00:00', '2026-11-22 23:59:00'),
(12, 3, 5, 'Hoàn thiện chức năng Nhắc việc & AJAX',  'Tạo Reminder.php, ReminderController.php, ajax.js và giao diện nhắc việc','Cao',       'Đang làm',   '2026-11-15 08:00:00', '2026-11-24 23:59:00'),
(13, 3, 5, 'Thực hiện kiểm thử chức năng toàn hệ thống', 'Chạy toàn bộ test-cases.md và cập nhật test-results.md',             'Trung bình', 'Chưa làm',   '2026-11-23 09:00:00', '2026-11-27 23:59:00'),
(14, 3, NULL, 'Chuẩn bị slide thuyết trình nhóm',    'Tóm tắt phần Dashboard, Nhắc việc và demo trực tiếp trên localhost',       'Trung bình', 'Chưa làm',   '2026-11-25 14:00:00', '2026-12-01 18:00:00');

-- ==========================================
-- 4. DỮ LIỆU MẪU BẢNG NHAN
-- ==========================================
INSERT INTO nhan (nhan_id, nguoidung_id, tennhan, mau) VALUES
(1, 1, 'Học tập',    '#2563eb'),
(2, 1, 'Quan trọng', '#dc2626'),
(3, 1, 'Lập trình',  '#059669'),
(4, 1, 'Cá nhân',    '#d97706'),
(5, 2, 'CSDL',       '#7c3aed'),
(6, 3, 'Kiểm thử',   '#0891b2'),
(7, 3, 'Gấp',        '#e11d48');

-- ==========================================
-- 5. DỮ LIỆU MẪU BẢNG CONGVIEC_NHAN
-- ==========================================
INSERT INTO congviec_nhan (congviec_id, nhan_id) VALUES
(1, 1), (1, 3),
(2, 2), (2, 3),
(3, 2), (3, 3),
(4, 1),
(5, 1), (5, 2),
(6, 1), (6, 3),
(7, 4),
(8, 4),
(9, 5),
(10, 5),
(11, 6),
(12, 6), (12, 7),
(13, 6);

-- ==========================================
-- 6. DỮ LIỆU MẪU BẢNG NHAC_NHO
-- Bao phủ đủ 3 trạng thái: 'Chưa nhắc', 'Đã nhắc', 'Đã hủy'
-- ==========================================
INSERT INTO nhac_nho (nhacnho_id, congviec_id, thoigian_nhac, trangthai) VALUES
(1,  1,  '2026-10-12 08:00:00', 'Đã nhắc'),
(2,  2,  '2026-10-25 09:00:00', 'Đã nhắc'),
(3,  3,  '2026-11-24 08:30:00', 'Chưa nhắc'),
(4,  3,  '2026-11-26 19:00:00', 'Chưa nhắc'),
(5,  4,  '2026-12-03 09:00:00', 'Chưa nhắc'),
(6,  5,  '2026-11-20 18:00:00', 'Chưa nhắc'),
(7,  7,  '2026-11-28 20:00:00', 'Chưa nhắc'),
(8,  8,  '2026-11-27 08:00:00', 'Đã hủy'),
(9,  10, '2026-11-25 08:00:00', 'Chưa nhắc'),
(10, 11, '2026-11-22 08:00:00', 'Đã nhắc'),
(11, 12, '2026-11-24 09:00:00', 'Chưa nhắc'),
(12, 13, '2026-11-26 14:00:00', 'Chưa nhắc');
