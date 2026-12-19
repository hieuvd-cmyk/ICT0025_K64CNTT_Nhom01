# TaskFlow Security Upgrade v4

## Sửa giới hạn đăng nhập sai và thông báo khóa tạm thời
- Giữ ngưỡng 5 lần sai cho cùng email + IP trong 15 phút.
- Giữ ngưỡng 30 lần sai cho cùng IP trong 15 phút.
- Khi chạm ngưỡng, từ chối cả đăng nhập bằng mật khẩu đúng trong thời gian giới hạn.
- Hiển thị thông báo tạm khóa và số phút ước tính còn lại; không tiết lộ email có tồn tại hay không.
- Thời gian mở lại được tính theo bản ghi cũ nhất trong cửa sổ 15 phút (rolling window), không phải 15 phút tính từ lần thử bị chặn cuối cùng.
- Tự dọn bản ghi đăng nhập cũ hơn 24 giờ.
- Ghi nhật ký sự kiện bị giới hạn, không lưu địa chỉ IP dạng thô.

## Cập nhật
Không cần migration mới nếu bảng `login_attempts` đã tồn tại và có các cột `email`, `ip_hash`, `attempted_at`.
Không import lại toàn bộ database schema vào database đang sử dụng.

## Quên mật khẩu bằng OTP
- Thay liên kết reset bằng mã OTP 6 chữ số gửi tới email đã đăng ký.
- OTP hết hạn sau 10 phút, chỉ dùng một lần và giới hạn 5 lần nhập sai.
- Cần cấu hình SMTP để gửi OTP qua email.
- Database hiện có: chạy migration `005_password_reset_otp_attempts.sql` một lần.
