CREATE DATABASE IF NOT EXISTS btcn_congviec
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE btcn_congviec;

CREATE TABLE IF NOT EXISTS congviec (
    congviec_id INT AUTO_INCREMENT PRIMARY KEY,
    tieude VARCHAR(200) NOT NULL,
    mota TEXT NULL,
    mucuutien ENUM('Thấp', 'Trung bình', 'Cao') NOT NULL DEFAULT 'Trung bình',
    trangthai ENUM('Chưa làm', 'Đang làm', 'Hoàn thành') NOT NULL DEFAULT 'Chưa làm',
    ngaybatdau DATETIME NULL,
    hanhoanthanh DATETIME NULL,
    nhac_nho_bat TINYINT(1) NOT NULL DEFAULT 1 COMMENT '1: Bật, 0: Tắt hẳn',
    nhac_truoc_phut INT NOT NULL DEFAULT 0 COMMENT '0: Đúng giờ, 5: 5 phút, 60: 1 giờ, 1440: 1 ngày',
    kieu_lap ENUM('mot_lan', 'hang_ngay') NOT NULL DEFAULT 'mot_lan' COMMENT 'Hiện 1 lần hay lặp mỗi ngày',
    da_tat_nhac TINYINT(1) NOT NULL DEFAULT 0 COMMENT 'Dùng cho kiểu 1 lần (1 = đã tích tắt)',
    ngay_tat_cuoi DATE NULL COMMENT 'Dùng cho kiểu hàng ngày (lưu ngày đã tích tắt)'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO congviec (
    tieude, mota, mucuutien, trangthai, ngaybatdau, hanhoanthanh,
    nhac_nho_bat, nhac_truoc_phut, kieu_lap, da_tat_nhac, ngay_tat_cuoi
) VALUES
('Hoàn thiện báo cáo thiết kế CSDL', 'Kiểm tra lại 6 bảng và sơ đồ UML cho đề tài A6', 'Cao', 'Hoàn thành', '2026-11-20 08:00:00', '2026-11-25 17:00:00', 0, 0, 'mot_lan', 1, NULL),
('Xây dựng chức năng CRUD bảng công việc', 'Viết trang xem danh sách, thêm, sửa, xóa bằng PHP PDO', 'Cao', 'Đang làm', '2026-11-25 19:00:00', '2026-12-05 23:59:00', 1, 60, 'mot_lan', 0, NULL),
('Ôn tập từ vựng tiếng Anh chuyên ngành', 'Học 20 từ mới về cơ sở dữ liệu và lập trình web mỗi ngày', 'Trung bình', 'Đang làm', '2026-11-26 20:00:00', '2026-12-31 20:30:00', 1, 5, 'hang_ngay', 0, NULL),
('Dọn dẹp góc học tập cuối tuần', 'Sắp xếp lại tài liệu và sao lưu bài tập lên Google Drive', 'Thấp', 'Chưa làm', NULL, '2026-12-06 18:00:00', 1, 0, 'mot_lan', 0, NULL);