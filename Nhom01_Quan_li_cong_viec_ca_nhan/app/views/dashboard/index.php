<?php
use App\Core\Helpers;
$e = static fn($v) => Helpers::e($v);
$today = date('Y-m-d');
$nowTs = time();
?>
<section class="hero hero-modern">
    <div>
        <div class="eyebrow">KHÔNG GIAN CỦA BẠN</div>
        <h1>Tổng quan công việc</h1>
        <p class="muted">Xin chào <?= $e($currentUser['name']) ?>! Hãy cùng hoàn thành những việc quan trọng hôm nay.</p>
    </div>
    <div class="hero-actions">
        <a class="btn light" href="?page=projects">Dự án (<?= $e($projectCount) ?>)</a>
        <a class="btn primary" href="?page=create">＋ Thêm công việc</a>
    </div>
</section>

<div class="stats stats-4">
    <div class="stat">
        <span>Tổng công việc</span>
        <strong><?= $e($stats['total']) ?></strong>
    </div>
    <div class="stat stat-doing">
        <span>Đang thực hiện</span>
        <strong><?= $e($stats['doing']) ?></strong>
    </div>
    <div class="stat stat-done">
        <span>Hoàn thành</span>
        <strong><?= $e($stats['done']) ?></strong>
    </div>
    <div class="stat stat-overdue">
        <span>Quá hạn</span>
        <strong><?= $e($stats['overdue']) ?></strong>
    </div>
</div>

<section class="card my-day-card">
    <div class="section-head">
        <div>
            <div class="eyebrow">BẮT ĐẦU TỪ NHỮNG ĐIỀU QUAN TRỌNG</div>
            <h2>Việc cần làm hôm nay</h2>
            <p class="muted small">Các công việc đang thực hiện hoặc đến hạn trong ngày hôm nay.</p>
        </div>
        <a class="btn primary" href="?page=create">＋ Tạo công việc</a>
    </div>

    <?php if (empty($todayTasks)): ?>
        <div class="empty-state">
            <div class="empty-state-icon">✓</div>
            <strong>Bạn đã sẵn sàng cho hôm nay!</strong>
            <p>Hiện chưa có công việc nào cần xử lý trong ngày. Bạn có thể thêm một nhiệm vụ mới hoặc xem toàn bộ danh sách.</p>
            <a class="link-more" href="?page=tasks">Xem tất cả công việc →</a>
        </div>
    <?php else: ?>
        <ul class="dash-list today-list">
            <?php foreach ($todayTasks as $t): ?>
                <li class="dash-item">
                    <div class="dash-item-main">
                        <a class="dash-title" href="?page=edit&id=<?= $e($t['id']) ?>">
                            <?= $e($t['title']) ?>
                        </a>
                        <div class="dash-meta">
                            <span class="pill <?= $t['priority'] === 'Cao' ? 'high' : ($t['priority'] === 'Thấp' ? 'low' : '') ?>">
                                <?= $e($t['priority']) ?>
                            </span>
                            <?php if (!empty($t['project_name'])): ?>
                                <span class="muted small"><?= $e($t['project_name']) ?></span>
                            <?php endif; ?>
                            <?php if (!empty($t['due_date'])): ?>
                                <span class="due-tag">Hạn <?= $e(date('d/m/Y', strtotime((string)$t['due_date']))) ?></span>
                            <?php elseif (!empty($t['remind_at'])): ?>
                                <span class="due-tag">⏰ <?= $e(date('d/m/Y H:i', strtotime((string)$t['remind_at']))) ?></span>
                            <?php endif; ?>
                        </div>
                    </div>
                    <a class="btn tiny light" href="?page=edit&id=<?= $e($t['id']) ?>">Cập nhật</a>
                </li>
            <?php endforeach; ?>
        </ul>
    <?php endif; ?>
</section>

<div class="dash-grid">
    <section class="card">
        <div class="section-head">
            <h2>Tiến độ hoàn thành</h2>
            <span class="progress-label"><?= $e($donePct) ?>%</span>
        </div>
        <div class="progress-track">
            <div class="progress-fill" style="width: <?= $e($donePct) ?>%"></div>
        </div>
        <div class="mini-breakdown">
            <span>Chưa thực hiện: <strong><?= $e($stats['todo']) ?></strong></span>
            <span>Đang thực hiện: <strong><?= $e($stats['doing']) ?></strong></span>
            <span>Hoàn thành: <strong><?= $e($stats['done']) ?></strong></span>
        </div>
    </section>

    <section class="card">
        <div class="section-head">
            <h2>Phân bổ mức ưu tiên</h2>
            <span class="muted small"><?= $e($stats['total']) ?> công việc</span>
        </div>
        <div class="priority-bars">
            <div class="pbar-row">
                <span class="pill high">Cao</span>
                <div class="pbar-track"><div class="pbar-fill high" style="width: <?= $e($highPct) ?>%"></div></div>
                <span class="pbar-val"><?= $e($stats['high_priority']) ?></span>
            </div>
            <div class="pbar-row">
                <span class="pill">Trung bình</span>
                <div class="pbar-track"><div class="pbar-fill medium" style="width: <?= $e($medPct) ?>%"></div></div>
                <span class="pbar-val"><?= $e($stats['medium_priority']) ?></span>
            </div>
            <div class="pbar-row">
                <span class="pill low">Thấp</span>
                <div class="pbar-track"><div class="pbar-fill low" style="width: <?= $e($lowPct) ?>%"></div></div>
                <span class="pbar-val"><?= $e($stats['low_priority']) ?></span>
            </div>
        </div>
    </section>
</div>

<div class="dash-grid">
    <section class="card">
        <div class="section-head">
            <h2>Sắp đến hạn &amp; Quá hạn (7 ngày)</h2>
            <a class="link-more" href="?page=tasks">Xem tất cả →</a>
        </div>
        <?php if (!$upcomingTasks): ?>
            <div class="empty compact"><p>Không có công việc quá hạn hoặc sắp đến hạn trong 7 ngày tới.</p></div>
        <?php else: ?>
            <ul class="dash-list">
                <?php foreach ($upcomingTasks as $t):
                    $hasDue = !empty($t['due_date']);
                    $hasRemind = !empty($t['remind_at']);
                    $isOverdue = $hasDue
                        ? ($t['due_date'] < $today)
                        : ($hasRemind && strtotime((string)$t['remind_at']) <= $nowTs);
                    $statusClass = $t['status'] === 'Hoàn thành' ? 'status-done' : ($t['status'] === 'Đang thực hiện' ? 'status-doing' : '');
                ?>
                    <li class="dash-item">
                        <div class="dash-item-main">
                            <a class="dash-title" href="?page=edit&id=<?= $e($t['id']) ?>"><?= $e($t['title']) ?></a>
                            <div class="dash-meta">
                                <span class="pill <?= $t['priority'] === 'Cao' ? 'high' : ($t['priority'] === 'Thấp' ? 'low' : '') ?>"><?= $e($t['priority']) ?></span>
                                <?php if ($hasDue): ?>
                                    <span class="due-tag <?= $isOverdue ? 'overdue' : 'soon' ?>">
                                        <?= $isOverdue ? 'Quá hạn: ' : 'Hạn: ' ?><?= $e(date('d/m/Y', strtotime((string)$t['due_date']))) ?>
                                    </span>
                                <?php elseif ($hasRemind): ?>
                                    <span class="due-tag <?= $isOverdue ? 'overdue' : 'soon' ?>">
                                        <?= $isOverdue ? 'Quá giờ: ' : 'Nhắc: ' ?><?= $e(date('d/m/Y H:i', strtotime((string)$t['remind_at']))) ?>
                                    </span>
                                <?php endif; ?>
                            </div>
                        </div>
                        <button class="status-btn <?= $statusClass ?>" data-id="<?= $e($t['id']) ?>" data-csrf="<?= $e($csrf) ?>"><?= $e($t['status']) ?></button>
                    </li>
                <?php endforeach; ?>
            </ul>
        <?php endif; ?>
    </section>

    <section class="card">
        <div class="section-head">
            <h2>Nhắc nhở sắp tới</h2>
        </div>
        <?php if (!$upcomingReminders): ?>
            <div class="empty compact"><p>Chưa có nhắc nhở nào đang chờ. Bạn có thể bật nhắc nhở ngay khi thêm hoặc sửa công việc.</p></div>
        <?php else: ?>
            <ul class="dash-list">
                <?php foreach ($upcomingReminders as $r):
                    $remTs = strtotime((string)$r['remind_at']);
                    $isLate = $remTs !== false && $remTs <= $nowTs;
                ?>
                    <li class="dash-item" data-reminder-row="<?= $e($r['id']) ?>">
                        <div class="dash-item-main">
                            <strong class="dash-title"><?= $e($r['task_title']) ?></strong>
                            <?php if (!empty($r['note'])): ?>
                                <div class="muted small"><?= $e($r['note']) ?></div>
                            <?php endif; ?>
                            <div class="dash-meta">
                                <span class="due-tag <?= $isLate ? 'overdue' : 'soon' ?>">
                                    <?= $isLate ? 'Đã đến giờ: ' : 'Lúc: ' ?><?= $e(date('d/m/Y H:i', $remTs ?: time())) ?>
                                </span>
                            </div>
                        </div>
                        <button type="button" class="btn tiny primary reminder-status-btn" data-id="<?= $e($r['id']) ?>" data-status="Đã nhắc" data-csrf="<?= $e($csrf) ?>">Đã nhắc</button>
                    </li>
                <?php endforeach; ?>
            </ul>
        <?php endif; ?>
    </section>
</div>
