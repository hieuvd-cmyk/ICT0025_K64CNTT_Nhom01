<?php

if ($page === 'create' || $page === 'edit') {
    $task = null;
    if ($page === 'edit') {
        $task = owned_task($pdo, (int)($_GET['id'] ?? 0));
        if (!$task) { http_response_code(404); exit('Công việc không tồn tại hoặc không có quyền.'); }
    }
    layout_start($page === 'edit' ? 'Sửa công việc' : 'Thêm công việc', $flash); ?>
    <section class="card formcard">
        <h1><?= $page === 'edit' ? 'Sửa công việc' : 'Thêm công việc' ?></h1>
        <form method="post">
            <input type="hidden" name="csrf" value="<?= e(csrf()) ?>">
            <input type="hidden" name="id" value="<?= e($task['id'] ?? 0) ?>">
            <input type="hidden" name="action" value="save_task">
            <label>Tên công việc *</label><input name="title" maxlength="255" required value="<?= e($task['title'] ?? '') ?>">
            <label>Mô tả</label><textarea name="description" rows="4"><?= e($task['description'] ?? '') ?></textarea>
            <div class="two">
                <div><label>Mức ưu tiên</label><select name="priority"><?php foreach (['Thấp', 'Trung bình', 'Cao'] as $v): ?><option <?= $v === ($task['priority'] ?? 'Trung bình') ? 'selected' : '' ?>><?= e($v) ?></option><?php endforeach; ?></select></div>
                <div><label>Trạng thái</label><select name="status"><?php foreach (['Chưa thực hiện', 'Đang thực hiện', 'Hoàn thành'] as $v): ?><option <?= $v === ($task['status'] ?? 'Chưa thực hiện') ? 'selected' : '' ?>><?= e($v) ?></option><?php endforeach; ?></select></div>
            </div>
            <div class="two">
                <div><label>Ngày bắt đầu</label><input type="date" name="start_date" value="<?= e($task['start_date'] ?? '') ?>"></div>
                <div><label>Ngày kết thúc</label><input type="date" name="due_date" value="<?= e($task['due_date'] ?? '') ?>"></div>
            </div>
            <button class="btn primary">Lưu công việc</button>
            <a class="btn light" href="?page=tasks">Hủy</a>
        </form>
    </section>
    <?php layout_end(); exit;
}

