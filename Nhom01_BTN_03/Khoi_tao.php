<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Nếu chưa có danh sách users trong session, khởi tạo sẵn 1 tài khoản Admin mẫu
// Mật khẩu admin mẫu là: admin123
if (!isset($_SESSION['all_users'])) {
    $_SESSION['all_users'] = [
        [
            'id' => 1,
            'hovaten' => 'Quản trị viên',
            'email' => 'admin@gmail.com',
            'matkhau' => '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi',
            'sodienthoai' => '0123456789',
            'vai_tro' => 'admin'
        ]
    ];
}
?>