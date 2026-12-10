<?php
require_once __DIR__ . '/../a6_helper.php';
if (!a6_schema_ready($pdo)) { a6_module_unavailable('Dự án', $flash); return; }
$ownerId = a6_current_user_id($pdo);
if (!$ownerId) { a6_module_unavailable('Dự án', 'Không xác định được tài khoản A6.'); return; }
$id = max(0, (int)($_GET['id'] ?? 0));
$project = $id ? a6_project_owned($pdo, $id, $ownerId) : null;
if ($id && !$project) { http_response_code(404); exit('Dự án không tồn tại hoặc bạn không có quyền truy cập.'); }
layout_start($id ? 'Chỉnh sửa dự án' : 'Tạo dự án', $flash); ?>
<section class="a6-form-shell card">
  <a class="a6-back-link" href="?page=projects">← Quay lại danh sách dự án</a>
  <p class="a6-eyebrow">PROJECT DETAILS</p><h1><?= $id ? 'Chỉnh sửa dự án' : 'Tạo dự án mới' ?></h1><p class="muted">Thông tin dự án được lưu riêng theo tài khoản của bạn.</p>
  <form method="post" class="a6-form">
    <input type="hidden" name="csrf" value="<?= e(csrf()) ?>"><input type="hidden" name="duan_id" value="<?= e($id) ?>"><input type="hidden" name="action" value="save_project">
    <div class="a6-field"><label for="tenduan">Tên dự án <span>*</span></label><input id="tenduan" name="tenduan" maxlength="150" required autofocus value="<?= e($project['tenduan'] ?? '') ?>" placeholder="Ví dụ: Học tập học kỳ 1"><small>Tối đa 150 ký tự.</small></div>
    <div class="a6-field"><label for="mota">Mô tả</label><textarea id="mota" name="mota" rows="5" maxlength="10000" placeholder="Mục tiêu và nội dung chính của dự án..."><?= e($project['mota'] ?? '') ?></textarea><small>Mô tả giúp bạn nhận biết mục tiêu của dự án.</small></div>
    <div class="a6-form-actions"><button class="btn primary" type="submit"><?= $id ? 'Lưu thay đổi' : 'Tạo dự án' ?></button><a class="btn light" href="?page=projects">Hủy</a></div>
  </form>
</section>
<?php layout_end(); ?>
