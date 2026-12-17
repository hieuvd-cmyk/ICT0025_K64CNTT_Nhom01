<?php
use App\Core\Helpers;
$e = static fn($v) => Helpers::e($v);
$isEdit = $task !== null;
$taskReminder = $taskReminder ?? null;
$reminderValue = !empty($taskReminder['remind_at']) ? date('Y-m-d\TH:i', strtotime($taskReminder['remind_at'])) : '';
$reminderEnabled = $taskReminder && ($taskReminder['status'] ?? '') !== 'Đã hủy';
?>
<section class="card formcard">
    <h1><?= $isEdit ? 'Sửa công việc' : 'Thêm công việc' ?></h1>
    <form method="post" data-validate-dates>
        <input type="hidden" name="csrf" value="<?= $e($csrf) ?>">
        <input type="hidden" name="id" value="<?= $e($task['id'] ?? 0) ?>">
        <input type="hidden" name="action" value="save_task">

        <label>Tên công việc *</label>
        <input name="title" maxlength="255" required value="<?= $e($task['title'] ?? '') ?>">

        <label>Dự án <span class="muted small">(không bắt buộc)</span></label>
        <select name="project_id">
            <option value="">-- Không thuộc dự án nào --</option>
            <?php foreach ($projects as $p): ?>
                <option value="<?= $e($p['id']) ?>" <?= (int)($task['project_id'] ?? 0) === (int)$p['id'] ? 'selected' : '' ?>>
                    <?= $e($p['name']) ?>
                </option>
            <?php endforeach; ?>
        </select>

        <label>Mô tả <span class="muted small">(không bắt buộc)</span></label>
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

        <?php if (!empty($labels)): ?>
            <div class="form-section-heading"><label>Nhãn</label><a class="small" href="?page=labels" target="_blank" rel="noopener">Quản lý nhãn</a></div>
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
        <?php else: ?>
            <div class="muted small">Bạn chưa có nhãn nào. <a href="?page=labels">Tạo nhãn mới</a> nếu muốn phân loại công việc.</div>
        <?php endif; ?>

        <details class="task-reminder" <?= $taskReminder ? 'open' : '' ?>>
            <summary><span>⏰ Nhắc nhở</span><span class="muted small">Tùy chọn · Thiết lập cùng công việc</span></summary>
            <div class="reminder-fields">\n                <p class="muted small">Chọn thời điểm muốn TaskFlow nhắc bạn. Bạn có thể thay đổi hoặc tắt nhắc nhở bất cứ lúc nào.</p>
                <label class="checkline"><input type="checkbox" name="reminder_enabled" value="1" <?= $reminderEnabled ? 'checked' : '' ?> id="reminder-enabled"> Bật nhắc nhở cho công việc này</label>
                <div id="reminder-options" <?= $reminderEnabled ? '' : 'hidden' ?>>
                    <label>Ngày và giờ nhắc</label>
                    <input type="datetime-local" name="remind_at" value="<?= $e($reminderValue) ?>" <?= $reminderEnabled ? 'required' : '' ?> id="remind-at">
                    <label>Ghi chú nhắc nhở <span class="muted small">(không bắt buộc)</span></label>
                    <input name="reminder_note" maxlength="255" value="<?= $e($taskReminder['note'] ?? '') ?>" placeholder="Ví dụ: Nhớ gửi báo cáo cho giảng viên">
                </div>
            </div>
        </details>

        <div class="form-actions">
            <button class="btn primary">Lưu công việc</button>
            <a class="btn light" href="?page=tasks">Hủy</a>
        </div>
    </form>
</section>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const toggle = document.getElementById('reminder-enabled');
    const options = document.getElementById('reminder-options');
    const date = document.getElementById('remind-at');
    if (!toggle || !options) return;
    const sync = () => { options.hidden = !toggle.checked; if (date) date.required = toggle.checked; };
    toggle.addEventListener('change', sync);
    sync();
});
</script>
