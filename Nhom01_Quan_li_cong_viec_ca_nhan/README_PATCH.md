# Bản vá khu quản trị TaskFlow

Bản này chỉ chứa các file đã thay đổi. **Upload đè** lên thư mục website, giữ nguyên cấu trúc thư mục.
Có một script dọn CSDL (xem mục "Dọn cơ sở dữ liệu" bên dưới); không đụng tới `config/config.php`, `config/mail.local.php` hay `logs/`.

## Việc cần làm trên hosting
1. Sao lưu website và database trước khi upload.
2. Upload đè các file trong bản vá.
3. **Xóa** các file tạm: `db_check.php` (thư mục gốc) và `public/reset_cache.php`.
4. **Thu hồi Mật khẩu ứng dụng Gmail** cũ (đã nằm trong file zip bạn gửi), tạo cái mới và điền vào `config/mail.local.php` trên hosting. Từ giờ không đưa file này vào zip khi chia sẻ (đã có `config/mail.local.example.php` để làm mẫu).
5. Nếu hosting dùng opcache và vẫn thấy giao diện cũ, tải lại trang bằng Ctrl+F5 (hoặc đợi opcache làm mới).
6. Tạo Admin đầu tiên khi cần bằng dòng lệnh: `php setup_admin.php` (xóa file sau khi dùng).
7. `logs/activity.log` cũ vẫn chứa tiêu đề công việc của người dùng (các bản ghi trước khi vá). Nên sao lưu rồi làm trống file này.

## Thay đổi
**Bảo mật**
- Sửa XSS ở nút Xóa tài khoản: tên người dùng không còn được chèn vào mã JavaScript (dùng `data-confirm` + `admin.js`).
- Nhật ký không còn ghi tiêu đề công việc, tên dự án/nhãn, email; chỉ ghi ID.
- Admin chỉ vào khu quản trị; các trang công việc cá nhân (tasks, projects, labels, import/export, notifications…) bị chặn với tài khoản admin kể cả khi gõ URL.
- Trình duyệt admin không còn gọi thăm dò thông báo mỗi 20 giây.

**Quản lý tài khoản**
- Khóa / mở khóa tài khoản (thu hồi phiên ngay lập tức).
- Thêm tài khoản (chọn vai trò), đặt lại mật khẩu, đăng xuất mọi thiết bị.
- Tìm kiếm theo tên/email, lọc theo vai trò và trạng thái, phân trang 15 dòng/trang; giữ bộ lọc sau mỗi thao tác.
- Xác nhận trước khi cấp/hạ quyền Admin; chặn khóa/xóa/hạ quyền Admin cuối cùng; xóa tài khoản sẽ dọn luôn ảnh đại diện.
- Hiển thị vai trò và ngày giờ theo tiếng Việt (`d/m/Y H:i`).

**Nhật ký**
- Bảng có lọc theo sự kiện, ngày, từ khóa; phân trang 50 dòng; hiện tên người thực hiện thay vì `user#ID`.
- Chỉ đọc 1 MB cuối của file (không nạp cả file vào RAM); tự xoay vòng khi file > 2 MB, giữ 5 bản.

**Dashboard admin**
- Thêm thẻ: tài khoản đã khóa, đăng ký mới 7 ngày, đăng nhập sai 24 giờ; biểu đồ đăng ký theo ngày; bỏ dòng trống thừa.

**Khác**
- `Controller::render()` đọc `app/views/` (trước đây là `app/Views/`, sẽ lỗi trên hosting Linux).
- Thêm `setup_admin.php` (CLI) và `config/mail.local.example.php`.

## Kiểm tra nhanh sau khi upload
1. Đăng nhập admin: dashboard hiện thẻ mới và biểu đồ.
2. Trang Quản lý tài khoản: tìm kiếm, lọc, tạo thử một tài khoản, khóa rồi mở khóa nó.
3. Đăng ký thử tên có dấu nháy, ví dụ `O'Brien');alert(1);('`, rồi bấm Xóa ở admin: chỉ hiện hộp xác nhận bình thường.
4. Trang Nhật ký: lọc theo `LOGIN_FAIL`.

## Dọn cơ sở dữ liệu
Thứ tự: (1) upload code của bản vá, (2) xuất sao lưu database trong phpMyAdmin, (3) chạy script SQL.

Chạy nội dung file `database/migrations/008_cleanup_unused.sql` trong phpMyAdmin (tab SQL). Script chạy lại nhiều lần vẫn an toàn.
- Xóa bảng `password_recovery_attempts` (không code nào dùng; tính năng đã chuyển sang OTP qua email).
- Xóa cột `users.recovery_code_hash` (chỉ phục vụ tính năng mã khôi phục đã bỏ). Code liên quan cũng đã được gỡ: route `generate_recovery_code`, `ProfileController::generateRecoveryCode`, `User::setRecoveryCode`, khối hiển thị mã ở trang đăng nhập.
- Thêm khóa ngoại cho `notifications.user_id` và `notification_settings.user_id`, trước đó thiếu nên khi admin xóa một tài khoản, thông báo và cài đặt của họ bị bỏ lại trong database.
- Xóa bản ghi OTP đã dùng/hết hạn và lượt đăng nhập sai quá 1 ngày.

`database/quanly_congviec.sql` đã được viết lại: schema đầy đủ, khớp với database sau khi dọn, không còn lệnh `DROP TABLE`. Chỉ dùng để cài mới trên database trống.

Nên xóa khỏi hosting các file cũ không còn dùng: `database/a6_schema.sql`, `database/README_A6.md`, `database/seed.sql` (có tài khoản mẫu mật khẩu mặc định `password`).
