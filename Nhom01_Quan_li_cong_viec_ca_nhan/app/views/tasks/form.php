<?php
use App\Core\Helpers;
$e = static fn($v) => Helpers::e($v);
$isEdit = $task !== null;
?>
<section class="card formcard">
    <h1><?= $isEdit ? 'Sửa công việc' : 'Thêm công việc' ?></h1>
    <form method="post" data-validate-dates>
        <input type="hidden" name="csrf" value="<?= $e($csrf) ?>">
        <input type="hidden" name="id" value="<?= $e($task['id'] ?? 0) ?>">
        <input type="hidden" name="action" value="save_task">

        <label>Tên công việc *</label>
        <input name="title" maxlength="255" required value="<?= $e($task['title'] ?? '') ?>">

        <label>Dự án</label>
        <select name="project_id">
            <option value="">-- Không thuộc dự án nào --</option>
            <?php foreach ($projects as $p): ?>
                <option value="<?= $e($p['id']) ?>" <?= (int)($task['project_id'] ?? 0) === (int)$p['id'] ? 'selected' : '' ?>>
                    <?= $e($p['name']) ?>
                </option>
            <?php endforeach; ?>
        </select>

        <label>Mô tả</label>
        <textarea name="description" rows="4"><?= $e($task['description'] ?? '') ?></textarea>

        <div class="two">
            <div>
                <label>Mức ưu tiên</label>
                <select name="priority">
                    <?php foreach (['Thấp', 'Trung bình', 'Cao'] as $v): ?>
                        <option <?= $v === ($task['priority'] ?? 'Trung bình') ? 'selected' : '' ?>><?= $e($v) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div>
                <label>Trạng thái</label>
                <select name="status">
                    <?php foreach (['Chưa thực hiện', 'Đang thực hiện', 'Hoàn thành'] as $v): ?>
                        <option <?= $v === ($task['status'] ?? 'Chưa thực hiện') ? 'selected' : '' ?>><?= $e($v) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
        </div>

        <div class="two">
            <div>
                <label>Ngày bắt đầu</label>
                <input type="date" name="start_date" value="<?= $e($task['start_date'] ?? '') ?>">
            </div>
            <div>
                <label>Ngày kết thúc</label>
                <input type="date" name="due_date" value="<?= $e($task['due_date'] ?? '') ?>">
            </div>
        </div>

        <?php if (!empty($labels)): ?>
            <label>Nhãn gắn kèm</label>
            <div style="display:flex;gap:10px;flex-wrap:wrap;padding:8px 0;">
                <?php foreach ($labels as $lbl): ?>
                    <label style="display:inline-flex;align-items:center;gap:6px;font-weight:500;cursor:pointer;background:#f8fafc;border:1px solid #e2e8f0;padding:5px 10px;border-radius:999px;">
                        <input type="checkbox" name="label_ids[]" value="<?= $e($lbl['id']) ?>" style="width:auto;"
                            <?= in_array((int)$lbl['id'], $selectedLabelIds, true) ? 'checked' : '' ?>>
                        <span style="width:10px;height:10px;border-radius:50%;background:<?= $e($lbl['color']) ?>;"></span>
                        <?= $e($lbl['name']) ?>
                    </label>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <div class="form-actions">
            <button class="btn primary">Lưu công việc</button>
            <a class="btn light" href="?page=tasks">Hủy</a>
        </div>
    </form>
</section>
