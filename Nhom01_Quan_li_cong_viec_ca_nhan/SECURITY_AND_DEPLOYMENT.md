# TaskFlow – triển khai an toàn và mở rộng

## Những thay đổi bảo mật trong bản nâng cấp
- Cookie phiên bật `HttpOnly`, `SameSite=Lax`, `Secure` khi chạy HTTPS; bật strict session mode và tái tạo session sau đăng nhập. Phiên có timeout không hoạt động 30 phút và tuổi thọ tối đa 12 giờ.
- Thêm các HTTP security headers (CSP cơ bản, chống nhúng iframe, COOP/CORP) và tắt cache riêng tư cho trang ứng dụng. Chỉ xác định HTTPS từ biến server `HTTPS`, không tin header `X-Forwarded-Proto` do client gửi.
- Thêm giới hạn đăng nhập sai theo cặp email/IP và theo IP (5 lần/15 phút/cặp; 30 lần/15 phút/IP). Bảng `login_attempts` được tạo trong schema.
- Đăng ký và đổi mật khẩu yêu cầu mật khẩu tối thiểu 12 ký tự; người dùng đổi mật khẩu phải xác thực mật khẩu hiện tại; email được chuẩn hóa chữ thường.
- Quan trọng: Admin không có quyền đọc/sửa/xóa công việc, dự án, nhãn, nhắc nhở của thành viên. Mọi truy vấn nghiệp vụ luôn giới hạn theo `user_id`, kể cả khi tài khoản có role Admin. Dashboard Admin chỉ phục vụ quản trị tài khoản và số liệu tổng hợp.
- Gỡ nút đặt lại mật khẩu về `123456`; script tạo admin chỉ chạy bằng CLI và sinh mật khẩu ngẫu nhiên. `auth_version` thu hồi các phiên cũ khi đổi mật khẩu/đổi quyền.
- Upload avatar chỉ nhận ảnh theo MIME, có giới hạn dung lượng và chặn thực thi script trong thư mục upload.
- Thông tin cấu hình được đọc từ biến môi trường; production từ chối chạy nếu thiếu DB_PASSWORD/APP_KEY.

## Yêu cầu môi trường
- PHP 8.2+ (khuyến nghị PHP 8.3/8.4) với PDO MySQL, fileinfo, mbstring.
- MySQL 8 hoặc MariaDB tương thích, InnoDB, HTTPS bắt buộc khi public.
- Web server DocumentRoot phải trỏ vào thư mục `public/`, KHÔNG trỏ vào thư mục gốc dự án.

## Cài đặt local
1. Database mới: tạo database và import `database/quanly_congviec.sql` (đã có `is_active` và `auth_version`). Database đã có dữ liệu: backup rồi chạy lần lượt `database/migrations/001_security_hardening.sql` và `database/migrations/002_session_revocation.sql` thay vì import lại schema (schema chính có DROP TABLE). Không chạy migration 001/002 trên database mới vừa import schema vì các cột đã tồn tại.
2. Cấu hình biến môi trường hoặc chỉnh cấu hình local trong `config/config.php`.
3. Chạy web server với DocumentRoot là `public/`.
4. Tạo admin bằng lệnh `php setup_admin.php` từ terminal. Script chỉ chạy CLI và sinh mật khẩu ngẫu nhiên.
5. Tạo Admin bằng email của bạn: `php setup_admin.php admin@domain.com "Tên quản trị"`. Đăng nhập và đổi mật khẩu trong Hồ sơ cá nhân; xóa script `setup_admin.php` sau khi bootstrap admin.

## Biến môi trường production
Thiết lập tối thiểu:
- `APP_ENV=production`
- `APP_KEY`: chuỗi bí mật ngẫu nhiên tối thiểu 32 ký tự (ví dụ tạo bằng `php -r "echo bin2hex(random_bytes(32)), PHP_EOL;"`).
- `DB_HOST`, `DB_NAME`, `DB_USER`, `DB_PASSWORD`
- `APP_TIMEZONE=Asia/Ho_Chi_Minh`
- SMTP: `MAIL_HOST`, `MAIL_PORT`, `MAIL_USER`, `MAIL_PASS`

File `.env.example` chỉ là mẫu; hãy cấu hình biến môi trường thực tế ở hosting/container (ứng dụng không tự nạp file `.env`). Không commit `.env`, mật khẩu database, SMTP credentials hoặc bản sao database lên Git. Không chạy `database/seed.sql` trên production vì có mật khẩu demo đã biết. Tạo DB user riêng chỉ có quyền cần thiết trên đúng database; không dùng `root` cho website.

## Việc cần hoàn tất trước khi mở đăng ký công khai
Đây là nền tảng hardening ban đầu, chưa phải chứng nhận an toàn hoặc kiểm thử xâm nhập. Trước khi public cần bổ sung và kiểm thử: xác minh email; quy trình quên/đặt lại mật khẩu bằng token dùng một lần; MFA cho Admin; xác nhận mật khẩu hiện tại khi đổi email/mật khẩu; kiểm thử quyền sở hữu cho mọi endpoint; log tập trung và cảnh báo; thiết lập cron xóa `login_attempts` cũ hơn 30 ngày và xoay vòng log; backup mã hóa + thử khôi phục; CAPTCHA/risk-based rate limit; quét dependency; giám sát uptime; chính sách lưu trữ/xóa dữ liệu; kiểm thử tải và kiểm thử bảo mật độc lập.

## Ghi chú dữ liệu mẫu
SQL đi kèm có dữ liệu demo. Không sử dụng tài khoản, email hay mật khẩu mẫu trên production. Với hệ thống đã có dữ liệu, hãy backup trước khi import schema mới; không import file SQL có lệnh DROP TABLE vào database đang chạy vì sẽ xóa dữ liệu.

## Kiểm soát phiên bản v3
- Sau khi áp dụng migration `002_session_revocation.sql`, đăng nhập sẽ lưu `auth_version`. Khi đổi mật khẩu hoặc đổi vai trò, các phiên cũ bị thu hồi ở request kế tiếp.
- Phiên không hoạt động 30 phút sẽ hết hạn; phiên có tuổi đời 12 giờ phải đăng nhập lại.
- Định kỳ chạy: `DELETE FROM login_attempts WHERE attempted_at < (NOW() - INTERVAL 30 DAY);` bằng cron/maintenance job.
- Không đưa ứng dụng lên Internet trước khi bật HTTPS thật, đặt DocumentRoot vào `public/`, đặt APP_ENV=production, dùng DB user riêng, và xác nhận các migration đã được áp dụng.
- CSP hiện giữ `unsafe-inline` cho CSS/JS để tương thích giao diện hiện tại; trước khi tuyên bố CSP nghiêm ngặt, cần chuyển inline script/style sang file hoặc nonce và kiểm thử toàn bộ trang.
