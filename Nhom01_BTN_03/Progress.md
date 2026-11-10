# Tiến độ dự án FORM

## Mục tiêu
Xây dựng website đăng ký, đăng nhập và quản lý thông tin tài khoản bằng PHP, HTML, CSS. Không sử dụng MySQL; dữ liệu được lưu trong tệp JSON.

## Cấu trúc
- `Dang_ky.php`: biểu mẫu đăng ký và kiểm tra dữ liệu.
- `Dang_nhap.php`: xác thực tài khoản.
- `home.php`: trang cá nhân, cập nhật thông tin, đổi mật khẩu, đăng xuất.
- `Khoi_tao.php`: session, hàm đọc/ghi JSON, CSRF và hàm dùng chung.
- `Style.css`: giao diện.
- `data/users.json`: dữ liệu tài khoản do chương trình tạo.

## Danh sách kiểm thử
- [ ] Đăng ký tài khoản mới.
- [ ] Không cho đăng ký email đã tồn tại.
- [ ] Kiểm tra email và mật khẩu khi đăng nhập.
- [ ] Không cho truy cập `home.php` khi chưa đăng nhập.
- [ ] Cập nhật họ tên, số điện thoại, giới tính.
- [ ] Đổi mật khẩu và kiểm tra mật khẩu cũ.
- [ ] Đăng xuất và kiểm tra phiên đăng nhập.
- [ ] Kiểm tra dữ liệu vẫn còn sau khi tắt/mở lại Apache.

## Cách chạy
1. Đặt thư mục dự án trong `xampp/htdocs/`.
2. Mở XAMPP và bật Apache.
3. Truy cập `http://localhost/FORM_PHP_JSON/Dang_ky.php`.
4. Đăng ký tài khoản rồi đăng nhập.

## Lưu ý
- Không xóa `data/users.json` nếu muốn giữ tài khoản đã đăng ký.
- Không đưa dữ liệu người dùng thật lên GitHub.
- Đây là phiên bản học tập chạy local. Nếu triển khai công khai, cần cấu hình máy chủ để bảo vệ thư mục `data`, HTTPS, sao lưu và kiểm soát quyền truy cập.
