# THIẾT KẾ HỆ THỐNG — QUẢN LÝ CÔNG VIỆC CÁ NHÂN (ĐỀ TÀI A6)

## 1. Thông tin chung
* **Tên nhóm:** Nhóm 01 (Lớp K64 ĐH CNTT A — Học phần ICT0025)
* **Đề tài:** Hệ thống Quản lý Công việc Cá nhân (`A6-QuanLyCongViecCaNhan`)
* **Mục tiêu tài liệu:** Bản thiết kế hệ thống chung (mô tả chức năng, cơ sở dữ liệu và các sơ đồ UML) làm cơ sở để các thành viên thực hiện bài CRUD cá nhân và phát triển ứng dụng web hoàn chỉnh bằng PHP (PDO) + MySQL.

## 2. Danh sách thành viên

| STT | Họ và tên | Vai trò / Phụ trách chính |
| :---: | :--- | :--- |
| 1 | **Vũ Đình Hiệu** | Trưởng nhóm — Hệ thống chung & quản lý người dùng (`nguoidung`) |
| 2 | **Quàng Thị Mai Lan** | Phân hệ quản lý công việc (`congviec`, `congviec_nhan`) & thiết kế CSDL lõi |
| 3 | **KHAMPHAVANH VITHAKONE** | Phân hệ phân loại dự án (`duan`) và nhãn (`nhan`) |
| 4 | **VILASACK SONESAVANH** | Phân hệ nhắc nhở (`nhac_nho`), kiểm thử import SQL & theo dõi tiến độ |

*(Chi tiết phân công và ghi nhận đóng góp xem thêm tại `PHAN_CONG.md` và `DONG_GOP.md`.)*

## 3. Cấu trúc thư mục nộp bài (`Nhom01_ThietKe/`)

```text
Nhom01_ThietKe/
├── ThietKe.pdf         # Tài liệu thiết kế tổng hợp (mô tả, CSDL, các sơ đồ UML)
├── database.sql        # Kịch bản tạo CSDL, 6 bảng, ràng buộc và dữ liệu giả lập
├── README.md           # Giới thiệu nhóm và hướng dẫn cài đặt CSDL
├── PHAN_CONG.md        # Bảng phân công thiết kế và bài CRUD cá nhân
└── DONG_GOP.md         # Ghi nhận đóng góp thực tế, kiểm tra chéo và sử dụng AI