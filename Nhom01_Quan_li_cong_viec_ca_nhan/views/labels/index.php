<?php
require_once __DIR__ . '/../a6_helper.php';
if (!a6_schema_ready($pdo)) { a6_module_unavailable('Quản lý nhãn', $flash); return; }
$ownerId = a6_current_user_id($pdo);
if (!$ownerId) { a6_module_unavailable('Quản lý nhãn', 'Không xác định được tài khoản A6.'); return; }
$st = $pdo->prepare("SELECT n.nhan_id, n.tennhan, n.mau, COUNT(cn.congviec_id) AS usage_count FROM nhan n LEFT JOIN congviec_nhan cn ON cn.nhan_id = n.nhan_id WHERE n.nguoidung_id = ? GROUP BY n.nhan_id ORDER BY n.tennhan");
$st->execute([$ownerId]); $labels = $st->fetchAll();
layout_start('Quản lý nhãn', $flash); ?>
<section class="a6-page-head"><div><p class="a6-eyebrow">ORGANIZATION · A6</p><h1>Quản lý nhãn</h1><p class="muted">Tạo nhãn màu để phân loại và tìm công việc nhanh hơn.</p></div><a class="btn primary" href="?page=label_form">＋ Tạo nhãn</a></section>
<section class="a6-label-summary card"><div><span class="a6-summary-icon">⌁</span><div><strong><?= e(count($labels)) ?> nhãn</strong><small>Trong không gian cá nhân của bạn</small></div></div><a class="btn light" href="?page=task_labels">Gắn nhãn cho công việc →</a></section>
<?php if (!$labels): ?><section class="a6-empty-state card"><div class="a6-empty-icon">⌁</div><h2>Chưa có nhãn nào</h2><p class="muted">Tạo nhãn đầu tiên để phân loại công việc theo chủ đề hoặc mức độ.</p><a class="btn primary" href="?page=label_form">＋ Tạo nhãn đầu tiên</a></section><?php else: ?>
<section class="a6-label-grid">
<?php foreach ($labels as $label): $color = preg_match('/^#[0-9A-Fa-f]{6}$/', (string)$label['mau']) ? $label['mau'] : '#6366F1'; ?>
<article class="a6-label-card"><div class="a6-label-card-head"><span class="a6-label-color" style="--label-color:<?= e($color) ?>"></span><span class="a6-label-count"><?= e((int)$label['usage_count']) ?> công việc</span></div><div class="a6-label-chip" style="--label-color:<?= e($color) ?>"><span></span><?= e($label['tennhan']) ?></div><div class="a6-card-actions"><a class="btn light" href="?page=label_form&id=<?= e($label['nhan_id']) ?>">Chỉnh sửa</a><form method="post" onsubmit="return confirm('Xóa nhãn này? Các liên kết nhãn với công việc cũng sẽ bị xóa.');"><input type="hidden" name="csrf" value="<?= e(csrf()) ?>"><input type="hidden" name="nhan_id" value="<?= e($label['nhan_id']) ?>"><button class="btn danger" name="action" value="delete_label">Xóa</button></form></div></article>
<?php endforeach; ?>
</section><?php endif; ?>
<?php layout_end(); ?>
