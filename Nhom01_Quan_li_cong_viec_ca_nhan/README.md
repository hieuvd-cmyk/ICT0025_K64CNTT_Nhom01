# TaskFlow – Quản lý công việc cá nhân (PHP + MySQL)

## Chạy thử trên XAMPP
1. Giải nén thư mục `quanly_congviec_demo` vào `C:\xampp\htdocs\`.
2. Mở XAMPP, bật Apache và MySQL.
3. Mở `http://localhost/phpmyadmin`, Import file `database/quanly_congviec.sql`.
4. Kiểm tra thông tin MySQL trong `config/config.php` (XAMPP mặc định user root, mật khẩu trống).
5. Truy cập `http://localhost/quanly_congviec_demo/public/`.
6. Tạo tài khoản bằng trang Đăng ký.
7. Để tạo admin demo, mở `http://localhost/quanly_congviec_demo/setup_admin.php`:
   - Email: `admin@example.com`
   - Mật khẩu: `Admin123!`
8. Xóa `setup_admin.php` sau khi tạo admin.

## Tính năng
- Đăng ký, đăng nhập, đăng xuất; role Admin/User
- CRUD task, tìm kiếm/lọc trạng thái và ưu tiên
- Admin xem danh sách tài khoản và công việc toàn hệ thống; User chỉ thao tác công việc của mình
- Cập nhật trạng thái qua AJAX
- CSV UTF-8 export, import có kiểm tra header và dữ liệu, CSV mẫu
- Prepared statements, escape HTML, CSRF token, session regeneration, password hashing
- Giao diện responsive

## Lưu ý demo
Đây là bản mẫu học tập để chạy thử. Trước khi triển khai thật cần bổ sung hardening cấu hình session/cookie, giới hạn tải CSV, logging và kiểm thử toàn diện.
