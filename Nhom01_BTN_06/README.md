# BÀI TẬP NHÓM 06 – THAO TÁC SỬA VÀ XÓA DỮ LIỆU (CRUD) VỚI PHP & MYSQL

- **Học phần:** Lập trình ứng dụng Web (`ICT0025`)
- **Lớp:** K64 ĐH CNTT A
- **Nhóm thực hiện:** Nhóm 01
- **Đề tài:** Hệ thống Quản lý công việc cá nhân (Bảng `nguoidung` – CSDL `quanly_congviec`)

---

## 1. Phân công thành viên & Đổi vai kiểm tra (Tiết 2)

| STT | Họ và tên | Vai trò / Nhiệm vụ chính | Người kiểm tra chéo |
| :---: | :--- | :--- | :--- |
| 1 | Vũ Đình Hiệu | Xây dựng CSDL, kết nối `DB.php`, trang chủ `home.php`, định dạng `Style.css`, viết code xử lý CRUD (`Insert.php`, `Update.php`, `Delete.php`) và khung trang `List.php`, `Add.php`, `Edit.php` | Quàng Thị Mai Lan |
| 2 | Quàng Thị Mai Lan | Chỉnh sửa giao diện & thứ tự hiển thị `List.php` (thêm cột STT, sắp xếp `ASC`), sửa liên kết CSS/form ở `Add.php` và `Edit.php`, chạy kiểm thử 5 kịch bản và viết báo cáo `README.md` | Vũ Đình Hiệu |
| 3 | Vị Tha Kon Khăm Pha Văn | Hỗ trợ kiểm thử chức năng và rà soát giao diện | Sỏn Sạ Vẳn Vi La Sắc |
| 4 | Sỏn Sạ Vẳn Vi La Sắc | Hỗ trợ kiểm thử chức năng và rà soát tài liệu | Vị Tha Kon Khăm Pha Văn |

---

## 2. Cấu trúc thư mục dự án

```text
BTN_06/
├── DB.php          # Kết nối CSDL MySQL (mysqli, utf8mb4)
├── home.php        # Trang chủ điều hướng
├── List.php        # Hiển thị danh sách người dùng (có cột STT & ID khóa chính)
├── Add.php         # Giao diện biểu mẫu thêm người dùng mới
├── Insert.php      # Xử lý thêm dữ liệu vào CSDL bằng Prepared Statement
├── Edit.php        # Giao diện biểu mẫu sửa thông tin người dùng theo ID
├── Update.php      # Xử lý cập nhật dữ liệu bằng Prepared Statement & WHERE
├── Delete.php      # Xử lý xóa bản ghi an toàn bằng phương thức POST & WHERE
├── Style.css       # Định dạng giao diện chung cho toàn bộ trang
└── README.md       # Báo cáo phân công, thảo luận và kết quả kiểm thử