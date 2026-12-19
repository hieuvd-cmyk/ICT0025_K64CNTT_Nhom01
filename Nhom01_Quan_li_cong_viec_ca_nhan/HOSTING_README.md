# Hướng dẫn đưa TaskFlow lên hosting

## 1. Cấu hình CSDL
File `config/config.php` đã được điền các thông tin nhìn thấy trong ảnh Control Panel:
- Host: `mysql8003.site4now.net`
- Database: `db_ad2587_quanlycongviec`
- Username: `ad2587_quanlycongviec`

**Bạn phải tự nhập mật khẩu MySQL** vào dòng:
`$dbPassword = $env('DB_PASSWORD', 'NHAP_MAT_KHAU_MYSQL_TAI_DAY');`
Thay `NHAP_MAT_KHAU_MYSQL_TAI_DAY` bằng mật khẩu CSDL thực tế. Không gửi mật khẩu cho người khác.

## 2. Upload mã nguồn
- Giải nén ZIP.
- Upload toàn bộ nội dung bên trong thư mục `Nhom01_Quan_li_cong_viec_ca_nhan` lên thư mục hosting đang chạy website (thường là `public_html`).
- Giữ nguyên cấu trúc `app`, `config`, `database`, `public`, `routes`, `index.php`.
- Truy cập website qua HTTPS.

## 3. CSDL hiện có
Ảnh phpMyAdmin cho thấy database đã có các bảng `labels`, `login_attempts`, `notifications`, `notification_settings`, `projects`, `reminders`, `roles`, `tasks`, `task_labels`, `users`.
Vì vậy **không import `database/quanly_congviec.sql` lên database đang dùng**: file đó có lệnh DROP TABLE và có thể xóa dữ liệu hiện có.
Các migration 001/002/003 có vẻ đã được áp dụng dựa trên danh sách bảng, nhưng cần xác minh các cột. Không chạy lại migration ALTER TABLE nếu chưa kiểm tra cấu trúc từng bảng.

## 4. Nếu website báo lỗi
- `Không kết nối được CSDL`: kiểm tra lại mật khẩu và 3 thông tin kết nối trong `config/config.php`.
- Lỗi thiếu bảng/cột: mở phpMyAdmin, kiểm tra cấu trúc database và đối chiếu các file trong `database/migrations`.
- Nếu hosting không chạy PHP 8.2+, chọn phiên bản PHP 8.2 trở lên và bật extension `pdo_mysql`, `fileinfo`, `mbstring`.

## 5. Email
Thông tin SMTP đã được để trống an toàn. Chức năng email sẽ không gửi được cho đến khi bạn cấu hình `MAIL_USER` và `MAIL_PASS` bằng thông tin SMTP riêng. Mật khẩu ứng dụng Gmail từng được ghi trực tiếp trong mã nguồn gốc; hãy thu hồi mật khẩu ứng dụng đó và tạo mật khẩu mới nếu còn sử dụng.


## 6. Kiểm tra kết nối nhanh (tạm thời)
1. Trước hết, mở `config/config.php`, thay `NHAP_MAT_KHAU_MYSQL_TAI_DAY` bằng mật khẩu MySQL thật. Không gửi mật khẩu này qua chat.
2. Upload file `db_check.php` nằm ở thư mục gốc dự án cùng cấp với `index.php`.
3. Mở `https://TEN-MIEN-CUA-BAN/db_check.php`. Nếu thành công sẽ hiện `KET NOI MYSQL THANH CONG`.
4. Nếu thất bại, đọc thông điệp để biết sai host/tên DB/user/mật khẩu hoặc thiếu quyền.
5. **Xóa `db_check.php` ngay sau khi kiểm tra** vì file này chỉ dùng chẩn đoán tạm thời.

Lưu ý: ZIP không thể tự điền mật khẩu MySQL vì đó là thông tin riêng của tài khoản hosting. Các giá trị host/database/user hiện có trong `config/config.php` được giữ theo cấu hình đã có trong dự án; nếu Control Panel hiển thị giá trị khác thì phải thay bằng đúng giá trị ở đó.


## Quên mật khẩu (bổ sung)
- Chạy một lần file `database/migrations/004_password_reset.sql` trên đúng database TaskFlow đang sử dụng.
- Cấu hình SMTP trong `config/config.php` hoặc biến môi trường: `MAIL_HOST`, `MAIL_PORT`, `MAIL_USER`, `MAIL_PASS`, `MAIL_FROM_NAME`.
- Với Gmail, `MAIL_USER` là địa chỉ Gmail và `MAIL_PASS` là Mật khẩu ứng dụng (App Password), không phải mật khẩu đăng nhập Gmail.
- Người dùng chọn **Quên mật khẩu?**, nhập email và mở liên kết nhận được. Liên kết chỉ dùng một lần và hết hạn sau 60 phút.


## Khôi phục mật khẩu bằng mã khôi phục (không cần SMTP)

- Chạy migration `database/migrations/006_password_recovery_code.sql` một lần trên database hiện tại.
- Tài khoản đăng ký mới sẽ được cấp mã khôi phục một lần sau khi đăng ký; hãy lưu mã ngay.
- Tài khoản cũ: đăng nhập, vào Hồ sơ cá nhân và chọn “Tạo / cấp lại mã khôi phục”.
- Khi quên mật khẩu, nhập email, mã khôi phục và mật khẩu mới. Mã sẽ bị vô hiệu hóa sau khi sử dụng thành công.
- Không chia sẻ mã khôi phục. Nếu mất mã, chỉ có thể tạo mã mới khi còn đăng nhập được.
