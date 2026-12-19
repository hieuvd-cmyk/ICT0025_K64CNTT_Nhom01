<?php
use App\Core\Helpers;
$e = static fn($v) => Helpers::e($v);
$currentUser = Helpers::user();
$currentId = (int)($currentUser['id'] ?? 0);
$csrf = Helpers::csrf();

// Một nút/biểu mẫu POST nhỏ. Nội dung xác nhận nằm trong data-confirm (đã escape HTML), xử lý bởi admin.js.
$act = static function (string $action, int $uid, string $label, string $class, ?string $confirm = null, string $extra = '') use ($e, $csrf, $backQuery): string {
    return '<form method="post" action="?page=users"' . ($confirm !== null ? ' data-confirm="' . $e($confirm) . '"' : '') . '>'
        . '<input type="hidden" name="csrf" value="' . $e($csrf) . '">'
        . '<input type="hidden" name="action" value="' . $e($action) . '">'
        . '<input type="hidden" name="id" value="' . $uid . '">'
        . '<input type="hidden" name="back" value="' . $e($backQuery) . '">'
        . $extra
        . '<button type="submit" class="btn ' . $e($class) . ' tiny">' . $e($label) . '</button></form>';
};
$pageUrl = static fn(int $n): string => '?' . http_build_query(['page' => 'users'] + $filters + ['p' => $n]);
$hasFilter = !empty($filters);
?>
<section class="card">
    <div class="section-head">
        <div>
            <h1>Quản lý tài khoản</h1>
            <p class="muted">
                <?php if ($hasFilter): ?>
                    Tìm thấy <strong><?= (int)$total ?></strong> / <?= (int)$allTotal ?> tài khoản
                <?php else: ?>
                    Tổng cộng <strong><?= (int)$allTotal ?></strong> tài khoản trong hệ thống
                <?php endif; ?>
            </p>
        </div>
    </div>

    <details class="admin-create">
        <summary class="btn primary tiny">+ Thêm tài khoản</summary>
        <form method="post" action="?page=users" class="admin-create-form">
            <input type="hidden" name="csrf" value="<?= $e($csrf) ?>">
            <input type="hidden" name="action" value="admin_create_user">
            <input type="hidden" name="back" value="<?= $e($backQuery) ?>">
            <input type="text" name="full_name" placeholder="Họ và tên" maxlength="120" required>
            <input type="email" name="email" placeholder="Email" maxlength="190" required>
            <input type="password" name="password" placeholder="Mật khẩu (từ 8 ký tự)" minlength="8" maxlength="200" autocomplete="new-password" required>
            <select name="role" aria-label="Vai trò">
                <option value="user">Người dùng</option>
                <option value="admin">Admin</option>
            </select>
            <button type="submit" class="btn primary">Tạo tài khoản</button>
        </form>
    </details>

    <form method="get" action="" class="filters admin-filters">
        <input type="hidden" name="page" value="users">
        <input type="search" name="q" value="<?= $e($filters['q'] ?? '') ?>" placeholder="Tìm theo tên hoặc email" maxlength="100">
        <select name="role" aria-label="Lọc theo vai trò">
            <option value="">Mọi vai trò</option>
            <option value="admin" <?= ($filters['role'] ?? '') === 'admin' ? 'selected' : '' ?>>Admin</option>
            <option value="user" <?= ($filters['role'] ?? '') === 'user' ? 'selected' : '' ?>>Người dùng</option>
        </select>
        <select name="status" aria-label="Lọc theo trạng thái">
            <option value="">Mọi trạng thái</option>
            <option value="active" <?= ($filters['status'] ?? '') === 'active' ? 'selected' : '' ?>>Đang hoạt động</option>
            <option value="locked" <?= ($filters['status'] ?? '') === 'locked' ? 'selected' : '' ?>>Đã khóa</option>
        </select>
        <button type="submit" class="btn light">Lọc</button>
        <?php if ($hasFilter): ?><a class="btn light" href="?page=users">Xóa lọc</a><?php endif; ?>
    </form>

    <div class="tablewrap">
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Người dùng</th>
                    <th>Công việc</th>
                    <th>Vai trò</th>
                    <th>Trạng thái</th>
                    <th>Ngày tạo</th>
                    <th>Thao tác</th>
                </tr>
            </thead>
            <tbody>
            <?php if (!$users): ?>
                <tr><td colspan="7" class="muted" style="text-align:center;padding:24px;">Không có tài khoản nào phù hợp.</td></tr>
            <?php endif; ?>
            <?php foreach ($users as $u): ?>
                <?php
                    $uid = (int)$u['id'];
                    $isSelf = ($uid === $currentId);
                    $isUserAdmin = ($u['role'] === 'admin');
                    $isActive = ((int)($u['is_active'] ?? 1) === 1);
                    $done = (int)($u['done_tasks'] ?? 0);
                    $total_t = (int)($u['total_tasks'] ?? 0);
                    $name = (string)$u['full_name'];
                    $createdTs = strtotime((string)$u['created_at']);
                ?>
                <tr<?= $isActive ? '' : ' class="admin-row-locked"' ?>>
                    <td><?= $uid ?></td>
                    <td><strong><?= $e($name) ?></strong><small class="admin-sub"><?= $e($u['email']) ?></small></td>
                    <td>
                        <span class="pill <?= $total_t > 0 && $done === $total_t ? 'low' : 'muted-pill' ?>"><?= $done ?>/<?= $total_t ?> hoàn thành</span>
                    </td>
                    <td><span class="pill <?= $isUserAdmin ? 'high' : '' ?>"><?= $isUserAdmin ? 'Admin' : 'Người dùng' ?></span></td>
                    <td><span class="pill <?= $isActive ? 'low' : 'danger' ?>"><?= $isActive ? 'Hoạt động' : 'Đã khóa' ?></span></td>
                    <td><?= $createdTs ? $e(date('d/m/Y H:i', $createdTs)) : '—' ?></td>
                    <td>
                        <?php if ($isSelf): ?>
                            <span class="muted" style="font-size:12px;">Tài khoản hiện tại</span>
                        <?php else: ?>
                            <div class="actions">
                                <?= $isActive
                                    ? $act('admin_toggle_active', $uid, 'Khóa', 'light', "Khóa tài khoản {$name}? Họ sẽ bị đăng xuất và không đăng nhập lại được cho đến khi bạn mở khóa.")
                                    : $act('admin_toggle_active', $uid, 'Mở khóa', 'light') ?>
                                <?= $act('admin_toggle_role', $uid, $isUserAdmin ? 'Hạ xuống User' : 'Cấp Admin', 'light',
                                    $isUserAdmin ? "Hạ {$name} xuống Người dùng?" : "Cấp quyền Admin cho {$name}? Họ sẽ quản trị được toàn hệ thống.") ?>
                                <details class="admin-more">
                                    <summary class="btn light tiny">Khác ▾</summary>
                                    <div class="admin-more-panel">
                                        <?= $act('admin_reset_password', $uid, 'Đặt lại mật khẩu', 'light',
                                            "Đặt lại mật khẩu cho {$name}? Họ sẽ bị đăng xuất khỏi mọi thiết bị.",
                                            '<input type="password" name="password" placeholder="Mật khẩu mới (từ 8 ký tự)" minlength="8" maxlength="200" autocomplete="new-password" required>') ?>
                                        <?= $act('admin_force_logout', $uid, 'Đăng xuất mọi thiết bị', 'light', "Đăng xuất {$name} khỏi mọi thiết bị?") ?>
                                        <?= $act('admin_delete_user', $uid, 'Xóa vĩnh viễn', 'danger',
                                            "Xóa vĩnh viễn tài khoản {$name} và toàn bộ công việc, dự án, nhãn của người này? Không thể khôi phục. Nếu chỉ muốn ngăn họ đăng nhập, hãy dùng Khóa.") ?>
                                    </div>
                                </details>
                            </div>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>

    <?php if ($pages > 1): ?>
        <nav class="admin-pager" aria-label="Phân trang">
            <?php if ($page > 1): ?><a class="btn light tiny" href="<?= $e($pageUrl($page - 1)) ?>">← Trước</a><?php endif; ?>
            <span class="muted">Trang <?= (int)$page ?> / <?= (int)$pages ?></span>
            <?php if ($page < $pages): ?><a class="btn light tiny" href="<?= $e($pageUrl($page + 1)) ?>">Sau →</a><?php endif; ?>
        </nav>
    <?php endif; ?>
</section>
