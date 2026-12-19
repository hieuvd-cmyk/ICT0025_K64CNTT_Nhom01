<?php
// Sao chép file này thành config/mail.local.php rồi điền thông tin SMTP của bạn.
// KHÔNG đưa mail.local.php vào zip/Git khi chia sẻ mã nguồn.
// Với Gmail: dùng "Mật khẩu ứng dụng" (Tài khoản Google > Bảo mật > Xác minh 2 bước > Mật khẩu ứng dụng).
return [
    'MAIL_HOST' => 'smtp.gmail.com',
    'MAIL_PORT' => '587',            // 587 (STARTTLS) hoặc 465 (SSL)
    'MAIL_USER' => '',
    'MAIL_PASS' => '',
    'MAIL_FROM_NAME' => 'TaskFlow - Nhắc nhở công việc',
];
