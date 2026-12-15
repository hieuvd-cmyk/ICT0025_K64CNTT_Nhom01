<?php
use App\Core\Helpers;
$e = static fn($v) => Helpers::e($v);
?>
<section class="hero">
    <div>
        <h1>Quản lý dự án</h1>
        <p class="muted">Nhóm các công việc theo từng mục tiêu cá nhân.</p>
    </div>
    <a class="btn primary" href="?page=project_form">＋ Tạo dự án</a>
</section>

<div class="stats">
    <div class="stat"><span>Tổng dự án</span><strong><?= $e($countProjects) ?></strong></div>
    <div class="stat"><span>Công việc liên kết</span><strong><?= $e($totalTasks) ?></strong></div>
    <div class="stat"><span>Công việc hoàn thành</span><strong><?= $e($completedTasks) ?></strong></div>
</div>

<section class="card">
    <form method="get" class="filters">
        <input type="hidden" name="page" value="projects">
        <input type="search" name="q" value="<?= $e($q) ?>" placeholder="Tìm tên hoặc mô tả dự án...">
        <button class="btn primary">Tìm kiếm</button>
        <?php if ($q !== ''): ?><a class="btn light" href="?page=projects">Xóa lọc</a><?php endif; ?>
    </form>

    <?php if (!$projects): ?>
        <div class="empty">
            <h3><?= $q !== '' ? 'Không tìm thấy dự án' : 'Chưa có dự án nào' ?></h3>
            <p><?= $q !== '' ? 'Thử một từ khóa khác.' : 'Tạo dự án đầu tiên để gom nhóm các công việc.' ?></p>
        </div>
    <?php else: ?>
        <div class="tablewrap">
            <table>
                <thead>
                    <tr>
                        <th>Tên dự án</th>
                        <th>Mô tả</th>
                        <?php if ($isAdmin): ?><th>Người tạo</th><?php endif; ?>
                        <th>Tiến độ</th>
                        <th>Ngày tạo</th>
                        <th>Thao tác</th>
                    </tr>
                </thead>
                <tbody>
                <?php foreach ($projects as $project):
                    $total = (int)$project['total_tasks'];
                    $done = (int)$project['completed_tasks'];
                    $percent = $total > 0 ? (int)round($done / $total * 100) : 0;
                ?>
                    <tr>
                        <td><strong><?= $e($project['name']) ?></strong></td>
                        <td class="muted small"><?= $e($project['description'] ?: 'Chưa có mô tả') ?></td>
                        <?php if ($isAdmin): ?><td><?= $e($project['owner']) ?></td><?php endif; ?>
                        <td>
                            <div style="min-width:140px;">
                                <div class="muted small"><?= $e($done) ?>/<?= $e($total) ?> (<?= $e($percent) ?>%)</div>
                                <div class="progress-track" style="height:8px;margin:4px 0 0;">
                                    <div class="progress-fill" style="width:<?= $percent ?>%"></div>
                                </div>
                            </div>
                        </td>
                        <td><?= $e($project['created_at'] ? date('d/m/Y', strtotime($project['created_at'])) : '—') ?></td>
                        <td class="actions">
                            <a class="btn tiny light" href="?page=tasks&project_id=<?= $e($project['id']) ?>">Xem việc</a>
                            <a class="btn tiny light" href="?page=project_form&id=<?= $e($project['id']) ?>">Sửa</a>
                            <form method="post" onsubmit="return confirm('Xóa dự án này? Các công việc liên quan vẫn được giữ lại.');">
                                <input type="hidden" name="csrf" value="<?= $e($csrf) ?>">
                                <input type="hidden" name="id" value="<?= $e($project['id']) ?>">
                                <button class="btn tiny danger" name="action" value="delete_project">Xóa</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</section>
