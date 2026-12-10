<?php
require_once __DIR__ . '/../a6_helper.php';
if (!a6_schema_ready($pdo)) { a6_module_unavailable('Nhãn', $flash); return; }
$ownerId = a6_current_user_id($pdo);
if (!$ownerId) { a6_module_unavailable('Nhãn', 'Không xác định được tài khoản A6.'); return; }
$id = max(0, (int)($_GET['id'] ?? 0));
$label = $id ? a6_label_owned($pdo, $id, $ownerId) : null;
if ($id && !$label) { http_response_code(404); exit('Nhãn không tồn tại hoặc bạn không có quyền truy cập.'); }
$color = $label['mau'] ?? '#6366F1';
if (!preg_match('/^#[0-9A-Fa-f]{6}$/', (string)$color)) $color = '#6366F1';
layout_start($id ? 'Chỉnh sửa nhãn' : 'Tạo nhãn', $flash); ?>
<section class="a6-form-shell card a6-label-form-shell"><a class="a6-back-link" href="?page=labels">← Quay lại danh sách nhãn</a><p class="a6-eyebrow">LABEL SETTINGS</p><h1><?= $id ? 'Chỉnh sửa nhãn' : 'Tạo nhãn mới' ?></h1><p class="muted">Chọn tên và màu để dễ nhận biết nhãn khi phân loại công việc.</p>
<form method="post" class="a6-form"><input type="hidden" name="csrf" value="<?= e(csrf()) ?>"><input type="hidden" name="nhan_id" value="<?= e($id) ?>"><input type="hidden" name="action" value="save_label">
<div class="a6-field"><label for="tennhan">Tên nhãn <span>*</span></label><input id="tennhan" name="tennhan" maxlength="100" required autofocus value="<?= e($label['tennhan'] ?? '') ?>" placeholder="Ví dụ: Học tập"></div>
<div class="a6-field"><label for="mau">Màu nhãn</label><div class="a6-color-row"><input id="mau" type="color" name="mau" value="<?= e($color) ?>"><span>Chọn màu hiển thị cho nhãn.</span></div></div>
<div class="a6-live-preview"><small>XEM TRƯỚC</small><span id="labelPreview" class="a6-label-chip" style="--label-color:<?= e($color) ?>"><span></span><?= e($label['tennhan'] ?? 'Nhãn mới') ?></span></div>
<div class="a6-form-actions"><button class="btn primary" type="submit"><?= $id ? 'Lưu thay đổi' : 'Tạo nhãn' ?></button><a class="btn light" href="?page=labels">Hủy</a></div></form></section>
<script>
(() => { const name = document.getElementById('tennhan'); const color = document.getElementById('mau'); const preview = document.getElementById('labelPreview'); if (!name || !color || !preview) return; const update = () => { preview.style.setProperty('--label-color', color.value); preview.lastChild.textContent = name.value.trim() || 'Nhãn mới'; }; name.addEventListener('input', update); color.addEventListener('input', update); })();
</script>
<?php layout_end(); ?>
