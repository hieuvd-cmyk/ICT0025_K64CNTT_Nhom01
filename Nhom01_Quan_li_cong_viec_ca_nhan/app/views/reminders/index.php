<?php
declare(strict_types=1);

if ($page === 'dashboard') {
    $stats = get_task_stats($pdo);
    $total = $stats['total'];
    $donePct = $total > 0 ? (int)round(($stats['done'] / $total) * 100) : 0;
    $highPct = $total > 0 ? (int)round(($stats['high_priority'] / $total) * 100) : 0;
    $medPct  = $total > 0 ? (int)round(($stats['medium_priority'] / $total) * 100) : 0;
    $lowPct  = $total > 0 ? (int)round(($stats['low_priority'] / $total) * 100) : 0;

    $whereUpcoming = is_admin()
        ? "t.status <> 'Hoàn thành' AND t.due_date IS NOT NULL AND t.due_date <= DATE_ADD(CURDATE(), INTERVAL 7 DAY)"
        : "t.user_id = ? AND t.status <> 'Hoàn thành' AND t.due_date IS NOT NULL AND t.due_date <= DATE_ADD(CURDATE(), INTERVAL 7 DAY)";
    $stUp = $pdo->prepare("SELECT t.*, u.full_name owner FROM tasks t JOIN users u ON u.id = t.user_id WHERE {$whereUpcoming} ORDER BY t.due_date ASC, t.id DESC LIMIT 6");
    $stUp->execute(is_admin() ? [] : [user()['id']]);
    $upcomingTasks = $stUp->fetchAll();

    $upcomingReminders = [];
    $reminderTableReady = true;
    try {
        $whereRem = is_admin()
            ? "r.status = 'Chưa nhắc'"
            : "r.user_id = ? AND r.status = 'Chưa nhắc'";
        $stRem = $pdo->prepare("SELECT r.*, t.title AS task_title FROM reminders r JOIN tasks t ON t.id = r.task_id WHERE {$whereRem} ORDER BY r.remind_at ASC LIMIT 5");
        $stRem->execute(is_admin() ? [] : [user()['id']]);
        $upcomingReminders = $stRem->fetchAll();
    } catch (PDOException $e) {
        $reminderTableReady = false;
    }

    $today = date('Y-m-d');
    $nowTs = time();

    layout_start('Tổng quan', $flash);
    ?>
    <section class="hero">
      <div>
        <h1>Tổng quan công việc 📊</h1>
        <p class="muted">Xin chào <?= e(user()['name']) ?> — theo dõi tiến độ, hạn hoàn thành và nhắc nhở quan trọng.</p>
      </div>
      <div class="hero-actions">
        <a class="btn light" href="?page=reminders">⏰ Nhắc nhở</a>
        <a class="btn primary" href="?page=create">＋ Thêm công việc</a>
      </div>
    </section>

    <div class="stats stats-4">
      <div class="stat">
        <span>Tổng công việc</span>
        <strong data-stat="total"><?= e($stats['total']) ?></strong>
      </div>
      <div class="stat stat-doing">
        <span>Đang thực hiện</span>
        <strong data-stat="doing"><?= e($stats['doing']) ?></strong>
      </div>
      <div class="stat stat-done">
        <span>Hoàn thành</span>
        <strong data-stat="done"><?= e($stats['done']) ?></strong>
      </div>
      <div class="stat stat-overdue">
        <span>Quá hạn</span>
        <strong data-stat="overdue"><?= e($stats['overdue']) ?></strong>
      </div>
    </div>

    <div class="dash-grid">
      <section class="card">
        <div class="section-head">
          <h2>Tiến độ hoàn thành</h2>
          <span class="progress-label" data-stat="done-pct"><?= e($donePct) ?>%</span>
        </div>
        <div class="progress-track" role="progressbar" aria-valuenow="<?= e($donePct) ?>" aria-valuemin="0" aria-valuemax="100">
          <div class="progress-fill" data-stat="done-bar" style="width: <?= e($donePct) ?>%"></div>
        </div>
        <div class="mini-breakdown">
          <span>Chưa thực hiện: <strong data-stat="todo"><?= e($stats['todo']) ?></strong></span>
          <span>Đang thực hiện: <strong data-stat="doing-sub"><?= e($stats['doing']) ?></strong></span>
          <span>Hoàn thành: <strong data-stat="done-sub"><?= e($stats['done']) ?></strong></span>
        </div>
      </section>

      <section class="card">
        <div class="section-head">
          <h2>Phân bổ mức ưu tiên</h2>
          <span class="muted small"><?= e($total) ?> công việc</span>
        </div>
        <div class="priority-bars">
          <div class="pbar-row">
            <span class="pill high">Cao</span>
            <div class="pbar-track"><div class="pbar-fill high" style="width: <?= e($highPct) ?>%"></div></div>
            <span class="pbar-val"><?= e($stats['high_priority']) ?></span>
          </div>
          <div class="pbar-row">
            <span class="pill">Trung bình</span>
            <div class="pbar-track"><div class="pbar-fill medium" style="width: <?= e($medPct) ?>%"></div></div>
            <span class="pbar-val"><?= e($stats['medium_priority']) ?></span>
          </div>
          <div class="pbar-row">
            <span class="pill low">Thấp</span>
            <div class="pbar-track"><div class="pbar-fill low" style="width: <?= e($lowPct) ?>%"></div></div>
            <span class="pbar-val"><?= e($stats['low_priority']) ?></span>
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
          <div class="empty compact">
            <p>Không có công việc quá hạn hoặc sắp đến hạn trong 7 ngày tới.</p>
          </div>
        <?php else: ?>
          <ul class="dash-list">
            <?php foreach ($upcomingTasks as $t):
              $isOverdue = $t['due_date'] < $today;
              $statusClass = $t['status'] === 'Hoàn thành' ? 'status-done' : ($t['status'] === 'Đang thực hiện' ? 'status-doing' : 'status-todo');
            ?>
              <li class="dash-item">
                <div class="dash-item-main">
                  <a class="dash-title" href="?page=edit&id=<?= e($t['id']) ?>"><?= e($t['title']) ?></a>
                  <div class="dash-meta">
                    <span class="pill <?= ($t['priority'] === 'Cao' ? 'high' : ($t['priority'] === 'Thấp' ? 'low' : '')) ?>"><?= e($t['priority']) ?></span>
                    <span class="due-tag <?= $isOverdue ? 'overdue' : 'soon' ?>">
                      <?= $isOverdue ? 'Quá hạn: ' : 'Hạn: ' ?><?= e($t['due_date']) ?>
                    </span>
                  </div>
                </div>
                <button class="status-btn <?= $statusClass ?>" data-id="<?= e($t['id']) ?>" data-csrf="<?= e(csrf()) ?>" title="Nhấn để chuyển trạng thái"><?= e($t['status']) ?></button>
              </li>
            <?php endforeach; ?>
          </ul>
        <?php endif; ?>
      </section>

      <section class="card">
        <div class="section-head">
          <h2>Nhắc nhở chờ xử lý</h2>
          <a class="link-more" href="?page=reminders">Quản lý →</a>
        </div>
        <?php if (!$reminderTableReady): ?>
          <div class="empty compact">
            <p>Chưa có bảng <code>reminders</code>. Hãy import lại <code>database/quanly_congviec.sql</code>.</p>
          </div>
        <?php elseif (!$upcomingReminders): ?>
          <div class="empty compact">
            <p>Chưa có nhắc nhở nào đang chờ. <a href="?page=reminders">Tạo nhắc nhở mới</a>.</p>
          </div>
        <?php else: ?>
          <ul class="dash-list">
            <?php foreach ($upcomingReminders as $r):
              $remTs = strtotime((string)$r['remind_at']);
              $isLate = $remTs !== false && $remTs <= $nowTs;
            ?>
              <li class="dash-item" data-reminder-row="<?= e($r['id']) ?>">
                <div class="dash-item-main">
                  <strong class="dash-title"><?= e($r['task_title']) ?></strong>
                  <?php if (!empty($r['note'])): ?>
                    <div class="muted small"><?= e($r['note']) ?></div>
                  <?php endif; ?>
                  <div class="dash-meta">
                    <span class="due-tag <?= $isLate ? 'overdue' : 'soon' ?>">
                      <?= $isLate ? 'Đã đến giờ: ' : 'Lúc: ' ?><?= e(date('d/m/Y H:i', $remTs ?: time())) ?>
                    </span>
                  </div>
                </div>
                <div class="actions">
                  <button type="button" class="btn tiny primary reminder-status-btn" data-id="<?= e($r['id']) ?>" data-status="Đã nhắc" data-csrf="<?= e(csrf()) ?>">Đã nhắc</button>
                </div>
              </li>
            <?php endforeach; ?>
          </ul>
        <?php endif; ?>
      </section>
    </div>
    <script src="assets/js/ajax.js"></script>
    <script src="assets/js/task-ajax.js"></script>
    <?php
    layout_end();
    exit;
}
