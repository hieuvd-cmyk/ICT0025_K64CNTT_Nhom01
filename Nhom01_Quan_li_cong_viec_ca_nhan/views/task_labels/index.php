<?php
require_once __DIR__ . '/../a6_helper.php';
if (!a6_schema_ready($pdo)) { a6_module_unavailable('Gắn nhãn công việc', $flash); return; }
$ownerId = a6_current_user_id($pdo);
if (!$ownerId) { a6_module_unavailable('Gắn nhãn công việc', 'Không xác định được tài khoản A6.'); return; }
$labelSt = $pdo->prepare('SELECT nhan_id, tennhan, mau FROM nhan WHERE nguoidung_id = ? ORDER BY tennhan');
$labelSt->execute([$ownerId]); $labels = $labelSt->fetchAll();
$taskSt = $pdo->prepare("SELECT c.congviec_id, c.tieude, c.trangthai, d.tenduan FROM congviec c LEFT JOIN duan d ON d.duan_id = c.duan_id AND d.nguoidung_id = c.nguoidung_id WHERE c.nguoidung_id = ? ORDER BY c.congviec_id DESC");
$taskSt->execute([$ownerId]); $tasks = $taskSt->fetchAll();
$mapSt = $pdo->prepare('SELECT nhan_id FROM congviec_nhan WHERE congviec_id = ?');
layout_start('Gắn nhãn công việc', $flash); ?>
<section class="a6-page-head"><div><p class="a6-eyebrow">TASK ORGANIZATION · A6</p><h1>Gắn nhãn công việc</h1><p class="muted">Chọn một hoặc nhiều nhãn cho từng công việc.</p></div><a class="btn light" href="?page=labels">Quản lý nhãn</a></section>
<?php if (!$labels): ?><section class="notice">Bạn chưa tạo nhãn nào. Hãy <a href="?page=label_form">tạo nhãn</a> trước khi gắn vào công việc.</section><?php endif; ?>
<?php if (!$tasks): ?><section class="a6-empty-state card"><div class="a6-empty-icon">☷</div><h2>Chưa có công việc trong hệ thống A6</h2><p class="muted">Khi mô-đun công việc của nhóm tạo dữ liệu trong bảng <code>congviec</code>, danh sách sẽ xuất hiện ở đây.</p></section><?php else: ?>
<section class="a6-task-label-list">
<?php foreach ($tasks as $task): $mapSt->execute([$task['congviec_id']]); $selected = array_map('intval', array_column($mapSt->fetchAll(), 'nhan_id')); ?>
<article class="a6-task-label-card"><div class="a6-task-label-info"><span class="a6-task-id">TASK #<?= e($task['congviec_id']) ?></span><h2><?= e($task['tieude']) ?></h2><p><?= e($task['tenduan'] ?: 'Chưa thuộc dự án') ?> · <?= e($task['trangthai']) ?></p></div>
<form method="post" class="a6-task-label-form"><input type="hidden" name="csrf" value="<?= e(csrf()) ?>"><input type="hidden" name="action" value="save_task_labels"><input type="hidden" name="congviec_id" value="<?= e($task['congviec_id']) ?>">
<?php if ($labels): ?><div class="a6-checkbox-cloud"><?php foreach ($labels as $label): $color = preg_match('/^#[0-9A-Fa-f]{6}$/', (string)$label['mau']) ? $label['mau'] : '#6366F1'; ?><label class="a6-checkbox-chip"><input type="checkbox" name="nhan_ids[]" value="<?= e($label['nhan_id']) ?>" <?= in_array((int)$label['nhan_id'], $selected, true) ? 'checked' : '' ?>><span class="a6-checkbox-visual" style="--label-color:<?= e($color) ?>"><?= e($label['tennhan']) ?></span></label><?php endforeach; ?></div><?php endif; ?>
<button class="btn primary" type="submit">Lưu nhãn</button></form></article>
<?php endforeach; ?></section><?php endif; ?>
<?php layout_end(); ?>
