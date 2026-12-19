<?php
use App\Core\Helpers;
$e = static fn($v) => Helpers::e($v);
?>
<section class="hero hero-modern admin-hero">
    <div>
        <div class="eyebrow">TASKFLOW · ADMINISTRATION</div>
        <h1>Trung tâm quản trị</h1>
        <p class="muted">Quản lý tài khoản, phân quyền và theo dõi tình trạng vận hành bằng số liệu tổng hợp.</p>
    </div>
    <div class="hero-actions">
        <a class="btn light" href="?page=logs">Xem nhật ký</a>
        <a class="btn primary" href="?page=users">♙ Quản lý tài khoản</a>
    </div>
</section>

<div class="admin-section-label">TỔNG QUAN HỆ THỐNG</div>
<div class="stats stats-4 admin-stats">
    <a class="stat admin-stat-link" href="?page=users"><span>Tổng tài khoản</span><strong><?= $e($userSummary['total'] ?? 0) ?></strong><small><?= $e($userSummary['admins'] ?? 0) ?> quản trị viên · <?= $e($userSummary['members'] ?? 0) ?> người dùng</small></a>
    <div class="stat"><span>Tổng công việc</span><strong><?= $e($taskSummary['total'] ?? 0) ?></strong><small>Số liệu tổng hợp, không hiển thị nội dung cá nhân</small></div>
    <div class="stat"><span>Tổng dự án</span><strong><?= $e($projectTotal) ?></strong><small>Số lượng dự án toàn hệ thống</small></div>
    <div class="stat"><span>Công việc quá hạn</span><strong class="admin-overdue"><?= $e($taskSummary['overdue'] ?? 0) ?></strong><small>Chỉ hiển thị số liệu tổng hợp</small></div>
</div>

<div class="admin-section-label">TÀI KHOẢN &amp; AN NINH</div>
<div class="stats stats-3 admin-stats">
    <a class="stat admin-stat-link" href="?page=users&amp;status=locked"><span>Tài khoản đã khóa</span><strong class="<?= (int)($userSummary['locked'] ?? 0) > 0 ? 'admin-overdue' : '' ?>"><?= $e($userSummary['locked'] ?? 0) ?></strong><small>Bấm để xem và mở khóa</small></a>
    <a class="stat admin-stat-link" href="?page=users"><span>Đăng ký mới (7 ngày)</span><strong><?= $e($userSummary['new7'] ?? 0) ?></strong><small>Tài khoản tạo trong 7 ngày gần nhất</small></a>
    <a class="stat admin-stat-link" href="?page=logs&amp;event=LOGIN_FAIL"><span>Đăng nhập sai (24 giờ)</span><strong class="<?= (int)$failedLogins >= 10 ? 'admin-overdue' : '' ?>"><?= $e($failedLogins) ?></strong><small>Xem chi tiết trong nhật ký</small></a>
</div>

<section class="card admin-chart-card">
    <div class="section-head"><div><div class="eyebrow">XU HƯỚNG</div><h2>Đăng ký mới theo ngày</h2></div></div>
    <?php $maxSignup = max(1, max(array_column($signups, 'count'))); ?>
    <div class="admin-bars" role="img" aria-label="Biểu đồ số tài khoản đăng ký mới trong 7 ngày gần nhất">
        <?php foreach ($signups as $day): ?>
            <div class="admin-bar">
                <b><?= $e($day['count']) ?></b>
                <span style="height: <?= (int)round($day['count'] / $maxSignup * 100) ?>%"></span>
                <small><?= $e($day['label']) ?></small>
            </div>
        <?php endforeach; ?>
    </div>
</section>

<div class="admin-management-grid">
    <section class="card">
        <div class="section-head">
            <div><div class="eyebrow">QUẢN TRỊ NGƯỜI DÙNG</div><h2>Tài khoản mới</h2></div>
            <a class="link-more" href="?page=users">Quản lý tất cả →</a>
        </div>
        <?php if (!$recentUsers): ?>
            <div class="empty compact"><p>Chưa có tài khoản nào.</p></div>
        <?php else: ?>
            <div class="admin-table-wrap"><table class="admin-table">
                <thead><tr><th>Người dùng</th><th>Vai trò</th><th>Ngày tham gia</th></tr></thead>
                <tbody><?php foreach ($recentUsers as $u): ?>
                    <tr><td><strong><?= $e($u['full_name']) ?></strong><small><?= $e($u['email']) ?></small></td>
                    <td><span class="admin-role <?= $u['role'] === 'admin' ? 'is-admin' : '' ?>"><?= $u['role'] === 'admin' ? 'Admin' : 'User' ?></span></td>
                    <td><?= $e(date('d/m/Y', strtotime($u['created_at']))) ?></td></tr>
                <?php endforeach; ?></tbody>
            </table></div>
        <?php endif; ?>
    </section>

    <section class="card">
        <div class="section-head"><div><div class="eyebrow">ĐIỀU HÀNH</div><h2>Tình trạng tổng hợp</h2></div></div>
        <?php
        $totalTasks = max(1, (int)($taskSummary['total'] ?? 0));
        $states = [
            ['label'=>'Chưa thực hiện','count'=>(int)($taskSummary['todo'] ?? 0),'class'=>'todo'],
            ['label'=>'Đang thực hiện','count'=>(int)($taskSummary['doing'] ?? 0),'class'=>'doing'],
            ['label'=>'Hoàn thành','count'=>(int)($taskSummary['done'] ?? 0),'class'=>'done'],
        ];
        ?>
        <div class="admin-status-list"><?php foreach ($states as $state): ?>
            <div class="admin-status-row"><div><span><?= $e($state['label']) ?></span><strong><?= $e($state['count']) ?></strong></div>
            <div class="admin-meter"><span class="<?= $e($state['class']) ?>" style="width: <?= $e((int)round($state['count'] / $totalTasks * 100)) ?>%"></span></div></div>
        <?php endforeach; ?></div>
        <div class="admin-quick-links">
            <a href="?page=users"><span>♙</span><b>Quản lý tài khoản</b><small>Vai trò và quyền truy cập</small></a>
            
            <a href="?page=logs"><span>▤</span><b>Nhật ký hoạt động</b><small>Kiểm tra thao tác quản trị</small></a>
        </div>
    </section>
</div>

