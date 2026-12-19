# Sửa lỗi thông báo (TaskFlow)

1. Thêm biểu tượng chuông + popover + huy hiệu số chưa đọc vào layout (trước đó thiếu nên JS không chạy được).
2. Đồng bộ múi giờ MySQL (SET time_zone) với PHP Asia/Ho_Chi_Minh để NOW() không lệch giờ.
3. Toast / thông báo máy tính hiện ngay cả ở lần kiểm tra đầu tiên khi mở trang; thông báo máy tính được tạo cả khi tắt "trong ứng dụng".
4. Trang Thông báo có nút "Cho phép thông báo" / "Gửi thử" và cảnh báo nếu web chạy HTTP.
5. Mailer hỗ trợ cổng 465/587, ghi lỗi vào logs/activity.log (MAIL_ERROR ...).
6. Cấu hình Gmail: sao chép config/mail.local.example.php -> config/mail.local.php và điền Gmail + Mật khẩu ứng dụng.

## Quên mật khẩu bằng OTP
- Nhập email -> nhận OTP 6 số qua email (hiệu lực 10 phút, tối đa 5 lần nhập sai/mã, 3 yêu cầu/15 phút/email).
- Nhập email + OTP + mật khẩu mới ở trang ?page=verify_reset_otp.
- Bảng password_resets tự tạo khi dùng (có thể chạy thêm database/migrations/007_password_reset_otp.sql).
- Cần cấu hình Gmail trong config/mail.local.php để gửi được OTP. Đã bỏ mã khôi phục.
