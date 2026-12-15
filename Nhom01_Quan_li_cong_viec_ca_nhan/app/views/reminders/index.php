<?php
use App\Core\Helpers;
$e = static fn($v) => Helpers::e($v);
$editVal = '';
if (!empty($editing['remind_at'])) {
    $editVal = date('Y-m-d\TH:i', strtotime((string)$editing['remind_at']));
}
?>
<section class="hero">
    <div>
        <h1>Quản lý nhắc nhở</h1>
        <p class="muted">Đặt lịch nhắc cho các công việc quan trọng để không bỏ lỡ hạn chót.</p>
    </div>
</section>

<div class="reminder-layout">
    <section class="card">
        <h2><?= $editing ? 'Sửa nhắc nhở' : 'Tạo nhắc nhở mới' ?></h2>
        <form method="post" class="stack-form">
            <input type="hidden" name="csrf" value="<?= $e($csrf) ?>">
            <input type="hidden" name="action" value="save_reminder">
            <input type="hidden" name="id" value="<?= $e($editing['id'] ?? 0) ?>">

            <label>Công việc *</label>
            <select name="task_id" required>
                <option value="">-- Chọn công việc --</option>
                <?php foreach ($tasks as $t): ?>
                    <option value="<?= $e($t['id']) ?>" <?= (int)($editing['task_id'] ?? 0) === (int)$t['id'] ? 'selected' : '' ?>>
                        <?= $e($t['title']) ?>
                    </option>
                <?php endforeach; ?>
            </select>

            <label>Thời gian nhắc *</label>
            <input type="datetime-local" name="remind_at" required value="<?= $e($editVal) ?>">

            <label>Ghi chú</label>
            <input name="note" maxlength="255" value="<?= $e($editing['note'] ?? '') ?>" placeholder="Nội dung ghi chú ngắn...">

            <label>Trạng thái</label>
            <select name="status">
                <?php foreach (['Chưa nhắc', 'Đã nhắc', 'Đã hủy'] as $st): ?>
                    <option <?= ($editing['status'] ?? 'Chưa nhắc') === $st ? 'selected' : '' ?>><?= $e($st) ?></option>
                <?php endforeach; ?>
            </select>

            <div class="form-actions">
                <button class="btn primary"><?= $editing ? 'Lưu cập nhật' : 'Thêm nhắc nhở' ?></button>
                <?php if ($editing): ?><a class="btn light" href="?page=reminders">Hủy sửa</a><?php endif; ?>
            </div>
        </form>
    </section>

    <section class="card">
        <div class="section-head">
            <h2>Danh sách nhắc nhở</h2>
            <form method="get" class="inline-filter">
                <input type="hidden" name="page" value="reminders">
                <select name="status" onchange="this.form.submit()">
                    <option value="">Tất cả trạng thái</option>
                    <?php foreach (['Chưa nhắc', 'Đã nhắc', 'Đã hủy'] as $st): ?>
                        <option <?= $statusFilter === $st ? 'selected' : '' ?>><?= $e($st) ?></option>
                    <?php endforeach; ?>
                </select>
            </form>
        </div>

        <?php if (!$reminders): ?>
            <div class="empty compact"><p>Chưa có nhắc nhở nào phù hợp.</p></div>
        <?php else: ?>
            <div class="tablewrap">
                <table>
                    <thead>
                        <tr>
                            <th>Công việc</th>
                            <th>Thời gian nhắc</th>
                            <th>Trạng thái</th>
                            <th>Thao tác</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php foreach ($reminders as $r):
                        $badgeClass = $r['status'] === 'Đã nhắc' ? 'low' : ($r['status'] === 'Đã hủy' ? 'muted-pill' : '');
                    ?>
                        <tr data-reminder-row="<?= $e($r['id']) ?>">
                            <td>
                                <strong><?= $e($r['task_title']) ?></strong>
                                <?php if (!empty($r['note'])): ?>
                                    <div class="muted small"><?= $e($r['note']) ?></div>
                                <?php endif; ?>
                            </td>
                            <td><?= $e(date('d/m/Y H:i', strtotime((string)$r['remind_at']))) ?></td>
                            <td><span class="pill <?= $badgeClass ?>" data-reminder-badge><?= $e($r['status']) ?></span></td>
                            <td class="actions">
                                <?php if ($r['status'] === 'Chưa nhắc'): ?>
                                    <button type="button" class="btn tiny primary reminder-status-btn" data-id="<?= $e($r['id']) ?>" data-status="Đã nhắc" data-csrf="<?= $e($csrf) ?>">Đã nhắc</button>
                                <?php endif; ?>
                                <a class="btn tiny light" href="?page=reminders&edit_id=<?= $e($r['id']) ?>">Sửa</a>
                                <form method="post" onsubmit="return confirm('Xóa nhắc nhở này?');">
                                    <input type="hidden" name="csrf" value="<?= $e($csrf) ?>">
                                    <input type="hidden" name="id" value="<?= $e($r['id']) ?>">
                                    <button class="btn tiny danger" name="action" value="delete_reminder">Xóa</button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </section>
</div>
<script src="assets/js/ajax.js"></script>
