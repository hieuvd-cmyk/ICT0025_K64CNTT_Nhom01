<?php
declare(strict_types=1);

$flash = $_SESSION['flash'] ?? '';
unset($_SESSION['flash']);

if ($page === 'login') {
    layout_start('Đăng nhập', $flash); ?>
    <section class="auth card">
        <h1>Đăng nhập</h1>
        <p class="muted">Tiếp tục quản lý công việc của bạn.</p>
        <form method="post">
            <input type="hidden" name="csrf" value="<?= e(csrf()) ?>">
            <label>Email</label><input type="email" name="email" required>
            <label>Mật khẩu</label><input type="password" name="password" required>
            <button class="btn primary" name="action" value="login">Đăng nhập</button>
        </form>
        <p>Chưa có tài khoản? <a href="?page=register">Đăng ký</a></p>
    </section>
    <?php layout_end(); exit;
}

if ($page === 'register') {
    layout_start('Đăng ký', $flash); ?>
    <section class="auth card">
        <h1>Tạo tài khoản</h1>
        <form method="post">
            <input type="hidden" name="csrf" value="<?= e(csrf()) ?>">
            <label>Họ và tên</label><input name="full_name" required maxlength="120">
            <label>Email</label><input type="email" name="email" required>
            <label>Mật khẩu (ít nhất 8 ký tự)</label><input type="password" name="password" minlength="8" required>
            <button class="btn primary" name="action" value="register">Đăng ký</button>
        </form>
        <p><a href="?page=login">Quay lại đăng nhập</a></p>
    </section>
    <?php layout_end(); exit;
}

require_login();

if ($page === 'profile') {
    layout_start('Hồ sơ cá nhân', $flash);
    $av = !empty(user()['avatar']) ? 'uploads/avatars/' . e(user()['avatar']) : ''; ?>
    <section class="card formcard">
        <h1>Hồ sơ cá nhân</h1>
        <p class="muted"><?= e(user()['name']) ?> (<?= e(user()['email']) ?>)</p>
        <?php if ($av): ?>
            <img src="<?= $av ?>" alt="Avatar" style="width:96px;height:96px;border-radius:50%;object-fit:cover;margin:12px 0;border:2px solid #e2e8f0;">
        <?php endif; ?>
        <form method="post" enctype="multipart/form-data">
            <input type="hidden" name="csrf" value="<?= e(csrf()) ?>">
            <label>Đổi ảnh đại diện (JPG, PNG, WEBP — tối đa 2MB)</label>
            <input type="file" name="avatar" accept=".jpg,.jpeg,.png,.webp,image/*" required>
            <button class="btn primary" name="action" value="upload_avatar">Tải ảnh lên</button>
        </form>
    </section>
    <?php layout_end(); exit;
}

if ($page === 'logs') {
    if (!is_admin()) { http_response_code(403); exit('Chỉ Admin được xem nhật ký.'); }
    $logFile = __DIR__ . '/../logs/activity.log';
    $lines = file_exists($logFile) ? array_reverse(file($logFile, FILE_IGNORE_NEW_LINES)) : [];
    layout_start('Nhật ký hoạt động', $flash); ?>
    <section class="card">
        <h1>Nhật ký hoạt động (Log)</h1>
        <?php if (!$lines): ?>
            <p class="muted">Chưa có bản ghi nhật ký nào.</p>
        <?php else: ?>
            <pre style="background:#0f172a;color:#e2e8f0;padding:16px;border-radius:10px;overflow-x:auto;font-size:13px;max-height:450px;"><?= e(implode("\n", array_slice($lines, 0, 100))) ?></pre>
        <?php endif; ?>
    </section>
    <?php layout_end(); exit;
}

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

if ($page === 'import') {
    layout_start('Nhập CSV', $flash); ?>
    <section class="card formcard">
        <h1>Nhập công việc từ CSV</h1>
        <p>CSV UTF-8 có tiêu đề: title, description, priority, status, start_date, due_date. Ngày theo YYYY-MM-DD.</p>
        <a class="btn light" href="../templates/tasks_template.csv" download>Tải tệp mẫu</a>
        <form method="post" enctype="multipart/form-data">
            <input type="hidden" name="csrf" value="<?= e(csrf()) ?>">
            <label>Chọn tệp CSV</label>
            <input type="file" name="csv" accept=".csv,text/csv" required>
            <button class="btn primary" name="action" value="import_csv">Nhập dữ liệu</button>
        </form>
    </section>
    <?php layout_end(); exit;
}

if ($page === 'users') {
    $st = $pdo->query("SELECT u.id,u.full_name,u.email,r.name role,u.created_at FROM users u JOIN roles r ON r.id=u.role_id ORDER BY u.id");
    $users = $st->fetchAll();
    layout_start('Quản lý tài khoản', $flash); ?>
    <section class="card">
        <h1>Quản lý tài khoản</h1>
        <div class="tablewrap">
            <table>
                <thead><tr><th>ID</th><th>Họ tên</th><th>Email</th><th>Vai trò</th><th>Ngày tạo</th></tr></thead>
                <tbody>
                <?php foreach ($users as $u): ?>
                    <tr><td><?= e($u['id']) ?></td><td><?= e($u['full_name']) ?></td><td><?= e($u['email']) ?></td><td><span class="pill"><?= e($u['role']) ?></span></td><td><?= e($u['created_at']) ?></td></tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </section>
    <?php layout_end(); exit;
}

if ($page === 'tasks') {
    $search = trim($_GET['q'] ?? '');
    $status = $_GET['status'] ?? '';
    $priority = $_GET['priority'] ?? '';
    $where = [];
    $params = [];
    if (!is_admin()) { $where[] = 't.user_id=?'; $params[] = user()['id']; }
    if ($search !== '') { $where[] = 't.title LIKE ?'; $params[] = '%' . $search . '%'; }
    if (in_array($status, ['Chưa thực hiện', 'Đang thực hiện', 'Hoàn thành'], true)) { $where[] = 't.status=?'; $params[] = $status; }
    if (in_array($priority, ['Thấp', 'Trung bình', 'Cao'], true)) { $where[] = 't.priority=?'; $params[] = $priority; }
    $sql = "SELECT t.*,u.full_name owner FROM tasks t JOIN users u ON u.id=t.user_id" . ($where ? ' WHERE ' . implode(' AND ', $where) : '') . " ORDER BY t.due_date IS NULL,t.due_date ASC,t.id DESC";
    $st = $pdo->prepare($sql);
    $st->execute($params);
    $tasks = $st->fetchAll();
    $statsSql = "SELECT COUNT(*) total,SUM(status='Hoàn thành') done,SUM(status='Đang thực hiện') doing FROM tasks" . (is_admin() ? '' : ' WHERE user_id=?');
    $st = $pdo->prepare($statsSql);
    $st->execute(is_admin() ? [] : [user()['id']]);
    $stats = $st->fetch();
    layout_start('Công việc', $flash); ?>
    <section class="hero">
        <div><h1>Xin chào, <?= e(user()['name']) ?> 👋</h1><p class="muted">Sắp xếp công việc, từng bước hoàn thành mục tiêu.</p></div>
        <a class="btn primary" href="?page=create">＋ Thêm công việc</a>
    </section>
    <div class="stats">
        <div class="stat"><span>Tổng công việc</span><strong><?= e($stats['total'] ?? 0) ?></strong></div>
        <div class="stat"><span>Đang thực hiện</span><strong><?= e($stats['doing'] ?? 0) ?></strong></div>
        <div class="stat"><span>Hoàn thành</span><strong><?= e($stats['done'] ?? 0) ?></strong></div>
    </div>
    <section class="card">
        <form class="filters" method="get">
            <input type="hidden" name="page" value="tasks">
            <input name="q" placeholder="Tìm theo tên công việc..." value="<?= e($search) ?>">
            <select name="status"><option value="">Tất cả trạng thái</option><?php foreach (['Chưa thực hiện', 'Đang thực hiện', 'Hoàn thành'] as $v): ?><option <?= $status === $v ? 'selected' : '' ?>><?= e($v) ?></option><?php endforeach; ?></select>
            <select name="priority"><option value="">Mọi ưu tiên</option><?php foreach (['Thấp', 'Trung bình', 'Cao'] as $v): ?><option <?= $priority === $v ? 'selected' : '' ?>><?= e($v) ?></option><?php endforeach; ?></select>
            <button class="btn primary">Lọc</button>
            <a class="btn light" href="?page=tasks">Xóa lọc</a>
        </form>
        <?php if (!$tasks): ?>
            <div class="empty"><h3>Chưa có công việc phù hợp</h3><p>Thêm công việc hoặc thay đổi bộ lọc.</p></div>
        <?php else: ?>
            <div class="tablewrap">
                <table>
                    <thead><tr><th>Công việc</th><?php if (is_admin()): ?><th>Người tạo</th><?php endif; ?><th>Ưu tiên</th><th>Trạng thái</th><th>Hạn</th><th>Thao tác</th></tr></thead>
                    <tbody>
                    <?php foreach ($tasks as $t): ?>
                        <tr>
                            <td><strong><?= e($t['title']) ?></strong><div class="muted small"><?= e($t['description']) ?></div></td>
                            <?php if (is_admin()): ?><td><?= e($t['owner']) ?></td><?php endif; ?>
                            <td><span class="pill <?= ($t['priority'] === 'Cao' ? 'high' : ($t['priority'] === 'Thấp' ? 'low' : '')) ?>"><?= e($t['priority']) ?></span></td>
                            <td><button class="status-btn" data-id="<?= e($t['id']) ?>" data-csrf="<?= e(csrf()) ?>"><?= e($t['status']) ?></button></td>
                            <td><?= e($t['due_date'] ?: '—') ?></td>
                            <td class="actions">
                                <a href="?page=edit&id=<?= e($t['id']) ?>" class="btn tiny light">Sửa</a>
                                <form method="post" onsubmit="return confirm('Bạn có chắc muốn xóa công việc này?')">
                                    <input type="hidden" name="csrf" value="<?= e(csrf()) ?>">
                                    <input type="hidden" name="id" value="<?= e($t['id']) ?>">
                                    <button class="btn tiny danger" name="action" value="delete_task">Xóa</button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </section>
    <script src="assets/js/task-ajax.js"></script>
    <?php layout_end(); exit;
}

go('?page=tasks');