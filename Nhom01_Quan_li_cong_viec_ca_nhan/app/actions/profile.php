<?php
declare(strict_types=1);

if (user() && $action === 'upload_avatar') {
    check_csrf();
    if (empty($_FILES['avatar']) || $_FILES['avatar']['error'] !== UPLOAD_ERR_OK) {
        flash('Vui lòng chọn tệp ảnh hợp lệ.');
        go('?page=profile');
    }
    $file = $_FILES['avatar'];
    if ($file['size'] > 2 * 1024 * 1024) {
        flash('Ảnh quá lớn (tối đa 2MB).');
        go('?page=profile');
    }

    $finfo = finfo_open(FILEINFO_MIME_TYPE);
    $mime = finfo_file($finfo, $file['tmp_name']);
    finfo_close($finfo);

    $allowed = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp'];
    if (!isset($allowed[$mime])) {
        flash('Chỉ chấp nhận ảnh JPG, PNG hoặc WEBP.');
        go('?page=profile');
    }

    $uploadDir = __DIR__ . '/../public/uploads/avatars';
    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0755, true);
    }

    $newName = 'u' . user()['id'] . '_' . bin2hex(random_bytes(8)) . '.' . $allowed[$mime];
    if (move_uploaded_file($file['tmp_name'], $uploadDir . '/' . $newName)) {
        if (!empty(user()['avatar']) && file_exists($uploadDir . '/' . user()['avatar'])) {
            @unlink($uploadDir . '/' . user()['avatar']);
        }
        $st = $pdo->prepare("UPDATE users SET avatar = ? WHERE id = ?");
        $st->execute([$newName, user()['id']]);
        $_SESSION['user']['avatar'] = $newName;
        write_log('UPLOAD_AVATAR', $newName);
        flash('Cập nhật ảnh đại diện thành công!');
    } else {
        flash('Không thể lưu tệp ảnh.');
    }
    go('?page=profile');
}
