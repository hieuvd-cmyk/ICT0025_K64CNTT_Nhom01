<?php
// Sao chép file này thành config/mail.local.php rồi điền thông tin Gmail của bạn.
// MAIL_PASS là "Mật khẩu ứng dụng" 16 ký tự của Google (không phải mật khẩu đăng nhập Gmail).
// Tạo tại: Tài khoản Google > Bảo mật > Xác minh 2 bước > Mật khẩu ứng dụng.
return [
    'MAIL_HOST' => 'smtp.gmail.com',
    'MAIL_PORT' => '587',            // 587 (STARTTLS) hoặc 465 (SSL)
    'MAIL_USER' => 'jaonsnsks@gmail.com',
    'MAIL_PASS' => 'kxrkomvqfdpakfqk',
    'MAIL_FROM_NAME' => 'TaskFlow - Nhắc nhở công việc',
];
