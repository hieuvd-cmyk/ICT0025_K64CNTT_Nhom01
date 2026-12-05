<?php
session_start();
require_once 'config.php';

// Lấy toàn bộ danh sách để thống kê và chạy nhắc nhở ngầm
$allTasks =$pdo->query("SELECT * FROM congviec ORDER BY congviec_id ASC")->fetchAll();

$tongCongViec = count($allTasks);$soDangLam = 0;
$soHoanThanh = 0;
$soCoNhacNho = 0;

foreach ($allTasks as$t) {
    if ($t['trangthai'] === 'Đang làm') $soDangLam++;
    if ($t['trangthai'] === 'Hoàn thành') $soHoanThanh++;
    if ((int)$t['nhac_nho_bat'] === 1 && !empty($t['hanhoanthanh']))$soCoNhacNho++;
}

// Lọc theo trạng thái (nếu người dùng chọn)
$locTrangThai = $_GET['trangthai'] ?? '';$dsTrangThaiHopLe = ['Chưa làm', 'Đang làm', 'Hoàn thành'];
if (in_array($locTrangThai,$dsTrangThaiHopLe, true)) {
    $stmt =$pdo->prepare("SELECT * FROM congviec WHERE trangthai = ? ORDER BY congviec_id ASC");
    $stmt->execute([$locTrangThai]);
    $dsCongViec =$stmt->fetchAll();
} else {
    $locTrangThai = '';
    $dsCongViec =$allTasks;
}

// Đóng gói dữ liệu nhắc nhở sang JSON cho footer.php
$dsNhacNhoJson = json_encode($allTasks, JSON_UNESCAPED_UNICODE);

// Lấy thông báo 1 lần từ Session (Flash Message)
$flash =$_SESSION['flash'] ?? null;
unset($_SESSION['flash']);

function badgeUuTien(string $ut): string {
    return match ($ut) {
        'Cao' => '<span class="badge bg-danger">Cao</span>',
        'Trung bình' => '<span class="badge bg-warning text-dark">Trung bình</span>',
        default => '<span class="badge bg-secondary">Thấp</span>',
    };
}

function badgeTrangThai(string $tt): string {
    return match ($tt) {
        'Hoàn thành' => '<span class="badge bg-success"><i class="fa-solid fa-check me-1"></i>Hoàn thành</span>',
        'Đang làm' => '<span class="badge bg-primary"><i class="fa-solid fa-spinner me-1"></i>Đang làm</span>',
        default => '<span class="badge bg-light text-dark border">Chưa làm</span>',
    };
}

function labelNhacTruoc(int $phut): string {
    return match ($phut) {
        0 => 'Đúng giờ',
        5 => 'Trước 5 phút',
        15 => 'Trước 15 phút',
        30 => 'Trước 30 phút',
        60 => 'Trước 1 giờ',
        1440 => 'Trước 1 ngày',
        default => "Trước {$phut} phút",
    };
}

$pageTitle = 'Danh sách công việc';
include_once __DIR__ . '/partials/header.php';
?>

<?php if ($flash): ?>
    <div class="alert alert-<?= htmlspecialchars($flash['type'], ENT_QUOTES, 'UTF-8') ?> alert-dismissible fade show shadow-sm" role="alert">
        <i class="fa-solid fa-circle-info me-2"></i><?= htmlspecialchars($flash['message'], ENT_QUOTES, 'UTF-8') ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Đóng"></button>
    </div>
<?php endif; ?>

<!-- Thẻ thống kê nhanh -->
<div class="row g-3 mb-4">
    <div class="col-6 col-md-3">
        <div class="card card-stat bg-white p-3">
            <div class="text-muted small">Tổng công việc</div>
            <div class="fs-3 fw-bold text-primary"><?= $tongCongViec ?></div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="card card-stat bg-white p-3">
            <div class="text-muted small">Đang thực hiện</div>
            <div class="fs-3 fw-bold text-warning"><?= $soDangLam ?></div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="card card-stat bg-white p-3">
            <div class="text-muted small">Đã hoàn thành</div>
            <div class="fs-3 fw-bold text-success"><?= $soHoanThanh ?></div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="card card-stat bg-white p-3">
            <div class="text-muted small">Đang bật nhắc nhở</div>
            <div class="fs-3 fw-bold text-danger"><?= $soCoNhacNho ?></div>
        </div>
    </div>
</div>

<!-- Thanh tiêu đề + Bộ lọc -->
<div class="d-flex flex-wrap justify-content-between align-items-center mb-3 gap-2">
    <div class="btn-group" role="group">
        <a href="index.php" class="btn btn-sm <?= $locTrangThai === '' ? 'btn-primary' : 'btn-outline-primary' ?>">Tất cả</a>
        <a href="index.php?trangthai=Chưa làm" class="btn btn-sm <?= $locTrangThai === 'Chưa làm' ? 'btn-primary' : 'btn-outline-primary' ?>">Chưa làm</a>
        <a href="index.php?trangthai=Đang làm" class="btn btn-sm <?= $locTrangThai === 'Đang làm' ? 'btn-primary' : 'btn-outline-primary' ?>">Đang làm</a>
        <a href="index.php?trangthai=Hoàn thành" class="btn btn-sm <?= $locTrangThai === 'Hoàn thành' ? 'btn-primary' : 'btn-outline-primary' ?>">Hoàn thành</a>
    </div>
    <a href="them.php" class="btn btn-success btn-sm">
        <i class="fa-solid fa-plus me-1"></i>Thêm công việc mới
    </a>
</div>

<!-- Bảng danh sách -->
<div class="card table-card bg-white">
    <?php if (empty($dsCongViec)): ?>
        <div class="p-5 text-center text-muted">
            <i class="fa-regular fa-folder-open fa-3x mb-3"></i>
            <p class="mb-2">Không có công việc nào trong danh sách.</p>
            <a href="them.php" class="btn btn-primary btn-sm">Tạo công việc đầu tiên</a>
        </div>
    <?php else: ?>
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th style="width: 55px;">ID</th>
                        <th>Công việc</th>
                        <th>Ưu tiên</th>
                        <th>Trạng thái</th>
                        <th>Hạn hoàn thành</th>
                        <th>Nhắc nhở</th>
                        <th class="text-end" style="width: 130px;">Thao tác</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($dsCongViec as$cv): ?>
                        <tr>
                            <td class="text-muted fw-semibold">#<?= (int)$cv['congviec_id'] ?></td>
                            <td>
                                <div class="fw-semibold"><?= htmlspecialchars($cv['tieude'], ENT_QUOTES, 'UTF-8') ?></div>
                                <?php if (!empty($cv['mota'])): ?>
                                    <div class="text-muted small"><?= htmlspecialchars($cv['mota'], ENT_QUOTES, 'UTF-8') ?></div>
                                <?php endif; ?>
                            </td>
                            <td><?= badgeUuTien($cv['mucuutien']) ?></td>
                            <td><?= badgeTrangThai($cv['trangthai']) ?></td>
                            <td class="small">
                                <?php if (!empty($cv['hanhoanthanh'])): ?>
                                    <i class="fa-regular fa-clock text-muted me-1"></i>
                                    <?= date('d/m/Y H:i', strtotime($cv['hanhoanthanh'])) ?>
                                <?php else: ?>
                                    <span class="text-muted">—</span>
                                <?php endif; ?>
                            </td>
                            <td class="small">
                                <?php if ((int)$cv['nhac_nho_bat'] === 1 && !empty($cv['hanhoanthanh'])): ?>
                                    <span class="badge bg-info-subtle text-info-emphasis border border-info-subtle">
                                        <i class="fa-solid fa-bell me-1"></i><?= labelNhacTruoc((int)$cv['nhac_truoc_phut']) ?>
                                    </span>
                                    <div class="text-muted mt-1" style="font-size: 0.78rem;">
                                        <?= $cv['kieu_lap'] === 'hang_ngay' ? 'Lặp hàng ngày' : 'Hiện 1 lần' ?>
                                    </div>
                                <?php else: ?>
                                    <span class="text-muted"><i class="fa-regular fa-bell-slash me-1"></i>Tắt</span>
                                <?php endif; ?>
                            </td>
                            <td class="text-end">
                                <a href="sua.php?id=<?= (int)$cv['congviec_id'] ?>" class="btn btn-outline-primary btn-sm" title="Sửa">
                                    <i class="fa-solid fa-pen"></i>
                                </a>
                                <form method="POST" action="xoa.php" class="d-inline"
                                      onsubmit="return confirm('Bạn có chắc chắn muốn xóa công việc này?');">
                                    <input type="hidden" name="congviec_id" value="<?= (int)$cv['congviec_id'] ?>">
                                    <button type="submit" class="btn btn-outline-danger btn-sm" title="Xóa">
                                        <i class="fa-solid fa-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</div>

<?php include_once __DIR__ . '/partials/footer.php'; ?>