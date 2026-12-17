<?php
use App\Core\Helpers;
$e = static fn($v) => Helpers::e($v);
?>
<section class="hero">
    <div>
        <h1>Xin chào, <?= $e($currentUser['name']) ?></h1>
        <p class="muted">Sắp xếp công việc, từng bước hoàn thành mục tiêu.</p>
    </div>
    <a class="btn primary" href="?page=create">＋ Thêm công việc</a>
</section>

<div class="stats">
    <div class="stat"><span>Tổng công việc</span><strong><?= $e($stats['total']) ?></strong></div>
    <div class="stat"><span>Đang thực hiện</span><strong><?= $e($stats['doing']) ?></strong></div>
    <div class="stat"><span>Hoàn thành</span><strong><?= $e($stats['done']) ?></strong></div>
</div>

<section class="card">
    <form class="filters" method="get">
        <input type="hidden" name="page" value="tasks">
        <input name="q" placeholder="Tìm theo tên công việc..." value="<?= $e($filters['q']) ?>">
        <select name="project_id">
            <option value="">Tất cả dự án</option>
            <?php foreach ($projects as $p): ?>
                <option value="<?= $e($p['id']) ?>" <?= (int)$filters['project_id'] === (int)$p['id'] ? 'selected' : '' ?>>
                    <?= $e($p['name']) ?>
                </option>
            <?php endforeach; ?>
        </select>
        <select name="status">
            <option value="">Tất cả trạng thái</option>
            <?php foreach (['Chưa thực hiện', 'Đang thực hiện', 'Hoàn thành'] as $v): ?>
                <option <?= $filters['status'] === $v ? 'selected' : '' ?>><?= $e($v) ?></option>
            <?php endforeach; ?>
        </select>
        <select name="priority">
            <option value="">Mọi ưu tiên</option>
            <?php foreach (['Thấp', 'Trung bình', 'Cao'] as $v): ?>
                <option <?= $filters['priority'] === $v ? 'selected' : '' ?>><?= $e($v) ?></option>
            <?php endforeach; ?>
        </select>
        <button class="btn primary">Lọc</button>
        <a class="btn light" href="?page=tasks">Xóa lọc</a>
    </form>

    <?php if (!$tasks): ?>
        <div class="empty"><h3>Chưa có công việc phù hợp</h3><p>Thêm công việc hoặc thay đổi bộ lọc.</p></div>
    <?php else: ?>
        <div class="tablewrap">
            <table>
                <thead>
                    <tr>
                        <th>Công việc</th>
                        <th>Dự án</th>
                        <?php if ($isAdmin): ?><th>Người tạo</th><?php endif; ?>
                        <th>Ưu tiên</th>
                        <th>Trạng thái</th>
                        <th>Hạn</th>
                        <th>Thao tác</th>
                    </tr>
                </thead>
                <tbody>
                <?php foreach ($tasks as $t): $tLabels = $taskLabelsMap[(int)$t['id']] ?? []; ?>
                    <tr>
                        <td>
                            <strong><?= $e($t['title']) ?></strong>
                            <?php if (!empty($t['description'])): ?>
                                <div class="muted small"><?= $e($t['description']) ?></div>
                            <?php endif; ?>
                            <?php if ($tLabels): ?>
                                <div style="display:flex;gap:6px;flex-wrap:wrap;margin-top:6px;">
                                    <?php foreach ($tLabels as $lbl): ?>
                                        <span class="pill" style="background:<?= $e($lbl['color']) ?>20;color:<?= $e($lbl['color']) ?>;border:1px solid <?= $e($lbl['color']) ?>55;">
                                            <?= $e($lbl['name']) ?>
                                        </span>
                                    <?php endforeach; ?>
                                </div>
                            <?php endif; ?>
                        </td>
                        <td><?= $e($t['project_name'] ?: '—') ?></td>
                        <?php if ($isAdmin): ?><td><?= $e($t['owner']) ?></td><?php endif; ?>
                        <td><span class="pill <?= $t['priority'] === 'Cao' ? 'high' : ($t['priority'] === 'Thấp' ? 'low' : '') ?>"><?= $e($t['priority']) ?></span></td>
                        <td><button class="status-btn" data-id="<?= $e($t['id']) ?>" data-csrf="<?= $e($csrf) ?>"><?= $e($t['status']) ?></button></td>
                        <td>
    <?php if (!empty($t['due_date'])): ?>
        <?= $e(date('d/m/Y', strtotime((string)$t['due_date']))) ?>
    <?php elseif (!empty($t['remind_at'])): ?>
        <span class="muted small" title="Thời gian nhắc nhở">⏰ <?= $e(date('d/m/Y H:i', strtotime((string)$t['remind_at']))) ?></span>
    <?php else: ?>
        —
    <?php endif; ?>
                        </td>
                        <td class="actions">
                            <a href="?page=edit&id=<?= $e($t['id']) ?>" class="btn tiny light">Sửa</a>
                            <form method="post" onsubmit="return confirm('Bạn có chắc muốn xóa công việc này?')">
                                <input type="hidden" name="csrf" value="<?= $e($csrf) ?>">
                                <input type="hidden" name="id" value="<?= $e($t['id']) ?>">
                                <button class="btn tiny danger" name="action" value="delete_task">Xóa</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</section>

