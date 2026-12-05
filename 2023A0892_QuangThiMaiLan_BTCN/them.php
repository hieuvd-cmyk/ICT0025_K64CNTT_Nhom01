<?php
session_start();
require_once 'config.php';

$errors = [];
$tieude = '';
$mota = '';
$mucuutien = 'Trung bình';
$trangthai = 'Chưa làm';
$ngaybatdauInput = '';
$hanhoanthanhInput = '';
$nhacNhoBat = 1;
$nhacTruocPhut = 5;
$kieuLap = 'mot_lan';

$dsUuTien = ['Thấp', 'Trung bình', 'Cao'];
$dsTrangThai = ['Chưa làm', 'Đang làm', 'Hoàn thành'];
$dsNhacTruoc = [
    0 => 'Đúng giờ hạn',
    5 => 'Sớm hơn 5 phút',
    15 => 'Sớm hơn 15 phút',
    30 => 'Sớm hơn 30 phút',
    60 => 'Sớm hơn 1 giờ',
    1440 => 'Sớm hơn 1 ngày',
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $tieude = trim($_POST['tieude'] ?? '');
    $mota = trim($_POST['mota'] ?? '');
    $mucuutien = $_POST['mucuutien'] ?? 'Trung bình';
    $trangthai = $_POST['trangthai'] ?? 'Chưa làm';
    $ngaybatdauInput = trim($_POST['ngaybatdau'] ?? '');
    $hanhoanthanhInput = trim($_POST['hanhoanthanh'] ?? '');
    $nhacNhoBat = isset($_POST['nhac_nho_bat']) ? 1 : 0;
    $nhacTruocPhut = (int)($_POST['nhac_truoc_phut'] ?? 0);
    $kieuLap = $_POST['kieu_lap'] ?? 'mot_lan';

    if ($tieude === '') {
        $errors[] = 'Tiêu đề công việc không được để trống.';
    } elseif (mb_strlen($tieude) > 200) {
        $errors[] = 'Tiêu đề không được vượt quá 200 ký tự.';
    }

    if (!in_array($mucuutien, $dsUuTien, true)) {
        $errors[] = 'Mức ưu tiên không hợp lệ.';
    }
    if (!in_array($trangthai, $dsTrangThai, true)) {
        $errors[] = 'Trạng thái không hợp lệ.';
    }
    if (!array_key_exists($nhacTruocPhut, $dsNhacTruoc)) {
        $nhacTruocPhut = 0;
    }
    if (!in_array($kieuLap, ['mot_lan', 'hang_ngay'], true)) {
        $kieuLap = 'mot_lan';
    }

    $ngaybatdau = null;
    if ($ngaybatdauInput !== '') {
        $ts = strtotime($ngaybatdauInput);
        if ($ts === false) $errors[] = 'Ngày bắt đầu không đúng định dạng.';
        else $ngaybatdau = date('Y-m-d H:i:s', $ts);
    }

    $hanhoanthanh = null;
    if ($hanhoanthanhInput !== '') {
        $ts = strtotime($hanhoanthanhInput);
        if ($ts === false) $errors[] = 'Hạn hoàn thành không đúng định dạng.';
        else $hanhoanthanh = date('Y-m-d H:i:s', $ts);
    }

    if ($ngaybatdau !== null && $hanhoanthanh !== null && strtotime($hanhoanthanh) < strtotime($ngaybatdau)) {
        $errors[] = 'Hạn hoàn thành không được sớm hơn ngày bắt đầu.';
    }

    if (empty($errors)) {
        $sql = "INSERT INTO congviec (tieude, mota, mucuutien, trangthai, ngaybatdau, hanhoanthanh, nhac_nho_bat, nhac_truoc_phut, kieu_lap)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            $tieude,
            $mota === '' ? null : $mota,
            $mucuutien,
            $trangthai,
            $ngaybatdau,
            $hanhoanthanh,
            $nhacNhoBat,
            $nhacTruocPhut,
            $kieuLap,
        ]);

        $_SESSION['flash'] = ['type' => 'success', 'message' => 'Thêm công việc mới thành công!'];
        header('Location: index.php');
        exit;
    }
}

$pageTitle = 'Thêm công việc mới';
include_once __DIR__ . '/partials/header.php';
?>

<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card table-card bg-white p-4">
            <h4 class="fw-bold mb-3 text-primary"><i class="fa-solid fa-plus-circle me-2"></i>Thêm công việc mới</h4>

            <?php if (!empty($errors)): ?>
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        <?php foreach ($errors as $err): ?>
                            <li><?= htmlspecialchars($err, ENT_QUOTES, 'UTF-8') ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php endif; ?>

            <form method="POST" action="them.php">
                <div class="mb-3">
                    <label class="form-label fw-semibold">Tiêu đề <span class="text-danger">*</span></label>
                    <input type="text" name="tieude" class="form-control" value="<?= htmlspecialchars($tieude, ENT_QUOTES, 'UTF-8') ?>" placeholder="Ví dụ: Ôn tập tiếng Anh mỗi tối">
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Mô tả chi tiết</label>
                    <textarea name="mota" class="form-control" rows="3"><?= htmlspecialchars($mota, ENT_QUOTES, 'UTF-8') ?></textarea>
                </div>

                <div class="row g-3 mb-3">
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Mức ưu tiên</label>
                        <select name="mucuutien" class="form-select">
                            <?php foreach ($dsUuTien as $ut): ?>
                                <option value="<?= $ut ?>" <?= $mucuutien === $ut ? 'selected' : '' ?>><?= $ut ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Trạng thái</label>
                        <select name="trangthai" class="form-select">
                            <?php foreach ($dsTrangThai as $tt): ?>
                                <option value="<?= $tt ?>" <?= $trangthai === $tt ? 'selected' : '' ?>><?= $tt ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>

                <div class="row g-3 mb-4">
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Ngày bắt đầu</label>
                        <input type="datetime-local" name="ngaybatdau" class="form-control" value="<?= htmlspecialchars($ngaybatdauInput, ENT_QUOTES, 'UTF-8') ?>">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Hạn hoàn thành</label>
                        <input type="datetime-local" name="hanhoanthanh" class="form-control" value="<?= htmlspecialchars($hanhoanthanhInput, ENT_QUOTES, 'UTF-8') ?>">
                    </div>
                </div>

                <!-- Khung cài đặt nhắc nhở -->
                <div class="p-3 bg-light rounded border mb-4">
                    <div class="form-check form-switch mb-3">
                        <input class="form-check-input" type="checkbox" name="nhac_nho_bat" id="nhacNhoBat" value="1" <?= $nhacNhoBat ? 'checked' : '' ?>>
                        <label class="form-check-label fw-semibold" for="nhacNhoBat">
                            <i class="fa-solid fa-bell text-warning me-1"></i>Bật thông báo nhắc nhở khi đến hạn
                        </label>
                    </div>
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">Thời điểm thông báo</label>
                            <select name="nhac_truoc_phut" class="form-select form-select-sm">
                                <?php foreach ($dsNhacTruoc as $phut => $nhan): ?>
                                    <option value="<?= $phut ?>" <?= $nhacTruocPhut === $phut ? 'selected' : '' ?>><?= $nhan ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">Chế độ lặp lại</label>
                            <select name="kieu_lap" class="form-select form-select-sm">
                                <option value="mot_lan" <?= $kieuLap === 'mot_lan' ? 'selected' : '' ?>>Chỉ hiện 1 lần</option>
                                <option value="hang_ngay" <?= $kieuLap === 'hang_ngay' ? 'selected' : '' ?>>Lặp lại mỗi ngày (theo giờ hạn)</option>
                            </select>
                        </div>
                    </div>
                </div>

                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-success"><i class="fa-solid fa-floppy-disk me-1"></i>Lưu công việc</button>
                    <a href="index.php" class="btn btn-outline-secondary">Quay lại</a>
                </div>
            </form>
        </div>
    </div>
</div>

<?php include_once __DIR__ . '/partials/footer.php'; ?>