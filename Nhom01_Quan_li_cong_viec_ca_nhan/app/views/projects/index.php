<?php
require_once __DIR__ . '/../a6_helper.php';
if (!a6_schema_ready($pdo)) { a6_module_unavailable('Quản lý dự án', $flash); return; }
$ownerId = a6_current_user_id($pdo);
if (!$ownerId) { a6_module_unavailable('Quản lý dự án', 'Không xác định được tài khoản A6.'); return; }
$q = trim((string)($_GET['q'] ?? ''));
$sql = "SELECT d.duan_id, d.tenduan, d.mota, d.ngaytao, COUNT(c.congviec_id) AS total_tasks,
        SUM(c.trangthai = 'Hoàn thành') AS completed_tasks
        FROM duan d LEFT JOIN congviec c ON c.duan_id = d.duan_id AND c.nguoidung_id = d.nguoidung_id
        WHERE d.nguoidung_id = ?";
$params = [$ownerId];
if ($q !== '') { $sql .= ' AND (d.tenduan LIKE ? OR d.mota LIKE ?)'; $params[] = '%' . $q . '%'; $params[] = '%' . $q . '%'; }
$sql .= ' GROUP BY d.duan_id ORDER BY d.duan_id DESC';
$st = $pdo->prepare($sql); $st->execute($params); $projects = $st->fetchAll();
$countProjects = count($projects);
$totalTasks = array_sum(array_map(static fn($p) => (int)$p['total_tasks'], $projects));
$completed = array_sum(array_map(static fn($p) => (int)$p['completed_tasks'], $projects));
layout_start('Quản lý dự án', $flash); ?>
<section class="a6-page-head">
  <div><p class="a6-eyebrow">WORKSPACE · A6</p><h1>Quản lý dự án</h1><p class="muted">Nhóm các công việc theo từng mục tiêu cá nhân.</p></div>
  <a class="btn primary" href="?page=project_form">＋ Tạo dự án</a>
</section>
<section class="a6-metrics">
  <article class="a6-metric"><span class="a6-metric-icon purple">▦</span><div><small>Tổng dự án</small><strong><?= e($countProjects) ?></strong></div></article>
  <article class="a6-metric"><span class="a6-metric-icon blue">☷</span><div><small>Công việc liên kết</small><strong><?= e($totalTasks) ?></strong></div></article>
  <article class="a6-metric"><span class="a6-metric-icon green">✓</span><div><small>Công việc hoàn thành</small><strong><?= e($completed) ?></strong></div></article>
</section>
<section class="a6-toolbar card">
  <form method="get" class="a6-search-form"><input type="hidden" name="page" value="projects"><input type="search" name="q" value="<?= e($q) ?>" placeholder="Tìm tên hoặc mô tả dự án..."><button class="btn primary">Tìm kiếm</button><?php if ($q !== ''): ?><a class="btn light" href="?page=projects">Xóa lọc</a><?php endif; ?></form>
</section>
<?php if (!$projects): ?>
<section class="a6-empty-state card"><div class="a6-empty-icon">▦</div><h2><?= $q !== '' ? 'Không tìm thấy dự án' : 'Bắt đầu với dự án đầu tiên' ?></h2><p class="muted"><?= $q !== '' ? 'Thử một từ khóa khác.' : 'Tạo dự án để gom các công việc có cùng mục tiêu vào một nơi.' ?></p><?php if ($q === ''): ?><a class="btn primary" href="?page=project_form">＋ Tạo dự án đầu tiên</a><?php endif; ?></section>
<?php else: ?>
<section class="a6-project-grid">
<?php foreach ($projects as $project): $total = (int)$project['total_tasks']; $done = (int)$project['completed_tasks']; $percent = $total > 0 ? (int)round($done / $total * 100) : 0; ?>
<article class="a6-project-card">
  <div class="a6-project-card-top"><span class="a6-project-symbol">▦</span><span class="a6-date"><?= e($project['ngaytao'] ? date('d/m/Y', strtotime($project['ngaytao'])) : '—') ?></span></div>
  <h2><?= e($project['tenduan']) ?></h2><p class="a6-project-description"><?= e($project['mota'] ?: 'Chưa có mô tả cho dự án này.') ?></p>
  <div class="a6-progress-meta"><span><?= e($done) ?>/<?= e($total) ?> công việc hoàn thành</span><strong><?= e($percent) ?>%</strong></div>
  <div class="a6-progress"><span style="width:<?= $percent ?>%"></span></div>
  <div class="a6-card-actions"><a class="btn light" href="?page=project_form&id=<?= e($project['duan_id']) ?>">Chỉnh sửa</a><form method="post" onsubmit="return confirm('Bạn chắc chắn muốn xóa dự án này? Công việc vẫn được giữ lại và bỏ liên kết dự án.');"><input type="hidden" name="csrf" value="<?= e(csrf()) ?>"><input type="hidden" name="duan_id" value="<?= e($project['duan_id']) ?>"><button class="btn danger" name="action" value="delete_project">Xóa</button></form></div>
</article>
<?php endforeach; ?>
</section>
<?php endif; ?>
<?php layout_end(); ?>
