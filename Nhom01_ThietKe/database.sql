-- CSDL quanly_congviec | MySQL 8.0+ | utf8mb4 | InnoDB
-- Du lieu ben duoi la du lieu gia lap, khong phai thong tin ca nhan that.
CREATE DATABASE IF NOT EXISTS quanly_congviec
CHARACTER SET utf8mb4
COLLATE utf8mb4_unicode_ci;

USE quanly_congviec;

-- ==========================================
-- 1. BANG NGUOIDUNG
-- ==========================================

CREATE TABLE nguoidung (
    nguoidung_id INT AUTO_INCREMENT PRIMARY KEY,
    hoten VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    matkhau VARCHAR(255) NOT NULL,
    ngaytao DATETIME DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- ==========================================
-- 2. BANG DUAN
-- ==========================================

CREATE TABLE duan (
    duan_id INT AUTO_INCREMENT PRIMARY KEY,
    nguoidung_id INT NOT NULL,
    tenduan VARCHAR(150) NOT NULL,
    mota TEXT,
    ngaytao DATETIME DEFAULT CURRENT_TIMESTAMP,

    FOREIGN KEY (nguoidung_id)
    REFERENCES nguoidung(nguoidung_id)
    ON DELETE CASCADE
    ON UPDATE CASCADE
) ENGINE=InnoDB;

-- ==========================================
-- 3. BANG CONGVIEC
-- ==========================================

CREATE TABLE congviec (
    congviec_id INT AUTO_INCREMENT PRIMARY KEY,
    nguoidung_id INT NOT NULL,
    duan_id INT NULL,
    tieude VARCHAR(200) NOT NULL,
    mota TEXT,
    mucuutien ENUM('Thấp','Trung bình','Cao')
        DEFAULT 'Trung bình',
    trangthai ENUM('Chưa làm','Đang làm','Hoàn thành')
        DEFAULT 'Chưa làm',
    ngaybatdau DATETIME NULL,
    hanhoanthanh DATETIME NULL,
    CONSTRAINT chk_ngay_congviec CHECK (ngaybatdau IS NULL OR hanhoanthanh IS NULL OR hanhoanthanh >= ngaybatdau),

    FOREIGN KEY (nguoidung_id)
    REFERENCES nguoidung(nguoidung_id)
    ON DELETE CASCADE
    ON UPDATE CASCADE,

    FOREIGN KEY (duan_id)
    REFERENCES duan(duan_id)
    ON DELETE SET NULL
    ON UPDATE CASCADE
) ENGINE=InnoDB;

-- ==========================================
-- 4. BANG NHAN
-- ==========================================

CREATE TABLE nhan (
    nhan_id INT AUTO_INCREMENT PRIMARY KEY,
    nguoidung_id INT NOT NULL,
    tennhan VARCHAR(100) NOT NULL,
    mau VARCHAR(20),

    UNIQUE (nguoidung_id, tennhan),

    FOREIGN KEY (nguoidung_id)
    REFERENCES nguoidung(nguoidung_id)
    ON DELETE CASCADE
    ON UPDATE CASCADE
) ENGINE=InnoDB;

-- ==========================================
-- 5. BANG CONGVIEC_NHAN
-- ==========================================

CREATE TABLE congviec_nhan (
    congviec_id INT NOT NULL,
    nhan_id INT NOT NULL,

    PRIMARY KEY (congviec_id, nhan_id),

    FOREIGN KEY (congviec_id)
    REFERENCES congviec(congviec_id)
    ON DELETE CASCADE
    ON UPDATE CASCADE,

    FOREIGN KEY (nhan_id)
    REFERENCES nhan(nhan_id)
    ON DELETE CASCADE
    ON UPDATE CASCADE
) ENGINE=InnoDB;

-- ==========================================
-- 6. BANG NHAC_NHO
-- ==========================================

CREATE TABLE nhac_nho (
    nhacnho_id INT AUTO_INCREMENT PRIMARY KEY,
    congviec_id INT NOT NULL,
    thoigian_nhac DATETIME NOT NULL,
    trangthai ENUM('Chưa nhắc','Đã nhắc','Đã hủy')
        DEFAULT 'Chưa nhắc',

    FOREIGN KEY (congviec_id)
    REFERENCES congviec(congviec_id)
    ON DELETE CASCADE
    ON UPDATE CASCADE
) ENGINE=InnoDB;

-- ==========================================
-- 7. THEM DU LIEU MAU
-- ==========================================

INSERT INTO nguoidung
(hoten, email, matkhau)
VALUES
('Nguyen Van A', 'a@example.com', 'HASH_GIA_LAP_01'),
('Tran Thi B', 'b@example.com', 'HASH_GIA_LAP_02');

INSERT INTO duan
(nguoidung_id, tenduan, mota)
VALUES
(1, 'Du an hoc tap', 'Quan ly viec hoc tap'),
(1, 'Du an ca nhan', 'Quan ly viec ca nhan');

INSERT INTO congviec
(nguoidung_id, duan_id, tieude, mota,
 mucuutien, trangthai, ngaybatdau, hanhoanthanh)
VALUES
(1, 1, 'Hoc SQL', 'On tap truy van SQL',
 'Cao', 'Đang làm', NOW(), '2026-12-01 23:59:00'),

(1, 1, 'Lam bao cao', 'Hoan thanh bao cao',
 'Trung bình', 'Chưa làm', NOW(), '2026-12-10 23:59:00'),

(1, NULL, 'Doc sach', 'Doc sach ca nhan',
 'Thấp', 'Chưa làm', NOW(), '2026-12-15 23:59:00');

INSERT INTO nhan
(nguoidung_id, tennhan, mau)
VALUES
(1, 'Hoc tap', '#3498db'),
(1, 'Quan trong', '#e74c3c'),
(1, 'Ca nhan', '#f1c40f');

INSERT INTO congviec_nhan
(congviec_id, nhan_id)
VALUES
(1, 1),
(1, 2),
(2, 1),
(2, 2),
(3, 3);

INSERT INTO nhac_nho
(congviec_id, thoigian_nhac, trangthai)
VALUES
(1, '2026-12-01 08:00:00', 'Chưa nhắc'),
(1, '2026-12-01 20:00:00', 'Chưa nhắc'),
(2, '2026-12-09 08:00:00', 'Chưa nhắc');

-- ==========================================
-- 8. KIEM TRA CAC BANG
-- ==========================================

SHOW TABLES;

-- Kiem tra du lieu
SELECT * FROM nguoidung;
SELECT * FROM duan;
SELECT * FROM congviec;
SELECT * FROM nhan;
SELECT * FROM congviec_nhan;
SELECT * FROM nhac_nho;

-- Kiem tra cong viec va nhan
SELECT
    cv.congviec_id,
    cv.tieude,
    n.tennhan
FROM congviec cv
JOIN congviec_nhan cn
    ON cv.congviec_id = cn.congviec_id
JOIN nhan n
    ON cn.nhan_id = n.nhan_id;
