<?php
declare(strict_types=1);

/**
 * Kiểm tra các bảng cần thiết cho mô-đun Dự án/Nhãn A6.
 * Không thay đổi hoặc xóa các bảng cũ của ứng dụng.
 */
function a6_schema_ready(PDO $pdo): bool {
    $required = ['nguoidung', 'duan', 'congviec', 'nhan', 'congviec_nhan'];
    try {
        $marks = implode(',', array_fill(0, count($required), '?'));
        $st = $pdo->prepare(
            "SELECT COUNT(*) FROM information_schema.tables
             WHERE table_schema = DATABASE() AND table_name IN ($marks)"
        );
        $st->execute($required);
        return (int)$st->fetchColumn() === count($required);
    } catch (PDOException $e) {
        return false;
    }
}

/** Đếm ký tự UTF-8 để kiểm tra giới hạn dữ liệu tiếng Việt. */
function a6_text_length(string $value): int {
    if (function_exists('mb_strlen')) {
        return mb_strlen($value, 'UTF-8');
    }
    $matched = preg_match_all('/./us', $value, $characters);
    return $matched === false ? strlen($value) : $matched;
}

/**
 * Ánh xạ tài khoản đang đăng nhập ở bảng users sang nguoidung bằng email.
 * Tài khoản A6 mới được cấp mật khẩu ngẫu nhiên không dùng để đăng nhập.
 */
function a6_current_user_id(PDO $pdo): ?int {
    $current = user();
    $email = trim((string)($current['email'] ?? ''));
    if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        return null;
    }

    $find = $pdo->prepare('SELECT nguoidung_id FROM nguoidung WHERE email = ? LIMIT 1');
    $find->execute([$email]);
    $existingId = $find->fetchColumn();
    if ($existingId !== false) {
        return (int)$existingId;
    }

    $name = trim((string)($current['name'] ?? ''));
    if ($name === '') {
        $name = 'Người dùng';
    }

    $randomPassword = bin2hex(random_bytes(32));
    $passwordHash = password_hash($randomPassword, PASSWORD_DEFAULT);
    try {
        $insert = $pdo->prepare(
            'INSERT INTO nguoidung (hoten, email, matkhau) VALUES (?, ?, ?)'
        );
        $insert->execute([$name, $email, $passwordHash]);
        return (int)$pdo->lastInsertId();
    } catch (PDOException $e) {
        // Xử lý trường hợp hai request đồng thời cùng tạo một email.
        if ($e->getCode() !== '23000') {
            throw $e;
        }
        $find->execute([$email]);
        $existingId = $find->fetchColumn();
        return $existingId !== false ? (int)$existingId : null;
    }
}

/** Lấy dự án chỉ khi dự án thuộc đúng tài khoản A6 hiện tại. */
function a6_project_owned(PDO $pdo, int $id, int $ownerId): ?array {
    if ($id < 1 || $ownerId < 1) {
        return null;
    }
    $st = $pdo->prepare(
        'SELECT * FROM duan WHERE duan_id = ? AND nguoidung_id = ? LIMIT 1'
    );
    $st->execute([$id, $ownerId]);
    return $st->fetch() ?: null;
}

/** Lấy nhãn chỉ khi nhãn thuộc đúng tài khoản A6 hiện tại. */
function a6_label_owned(PDO $pdo, int $id, int $ownerId): ?array {
    if ($id < 1 || $ownerId < 1) {
        return null;
    }
    $st = $pdo->prepare(
        'SELECT * FROM nhan WHERE nhan_id = ? AND nguoidung_id = ? LIMIT 1'
    );
    $st->execute([$id, $ownerId]);
    return $st->fetch() ?: null;
}
