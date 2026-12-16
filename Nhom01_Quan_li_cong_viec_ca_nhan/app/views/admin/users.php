<?php
use App\Core\Helpers;
$e = static fn($v) => Helpers::e($v);
$currentUser = Helpers::user();
$currentId = (int)($currentUser['id'] ?? 0);
$csrf = Helpers::csrf();
?>
<section class="card">
    <div class="section-head">
        <div>
            <h1>Quản lý tài khoản</h1>
            <p class="muted">Tổng cộng <strong><?= count($users) ?></strong> tài khoản trong hệ thống</p>
        </div>
    </div>

    <div class="tablewrap">
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Họ tên</th>
                    <th>Email</th>
                    <th>Công việc</th>
                    <th>Vai trò</th>
                    <th>Ngày tạo</th>
                    <th>Thao tác</th>
                </tr>
            </thead>
            <tbody>
            <?php foreach ($users as $u): ?>
                <?php
                    $uid = (int)$u['id'];
                    $isSelf = ($uid === $currentId);
                    $isUserAdmin = ($u['role'] === 'admin');
                    $done = (int)($u['done_tasks'] ?? 0);
                    $total = (int)($u['total_tasks'] ?? 0);
                ?>
                <tr>
                    <td><?= $uid ?></td>
                    <td><strong><?= $e($u['full_name']) ?></strong></td>
                    <td><?= $e($u['email']) ?></td>
                    <td>
                        <span class="pill <?= $total > 0 && $done === $total ? 'low' : 'muted-pill' ?>">
                            <?= $done ?>/<?= $total ?> hoàn thành
                        </span>
                    </td>
                    <td>
                        <span class="pill <?= $isUserAdmin ? 'high' : '' ?>">
                            <?= $e($u['role']) ?>
                        </span>
                    </td>
                    <td><?= $e($u['created_at']) ?></td>
                    <td>
                        <?php if ($isSelf): ?>
                            <span class="muted" style="font-size:12px;">Tài khoản hiện tại</span>
                        <?php else: ?>
                            <div class="actions">
                                <form method="post" action="?page=users">
                                    <input type="hidden" name="csrf" value="<?= $e($csrf) ?>">
                                    <input type="hidden" name="action" value="admin_toggle_role">
                                    <input type="hidden" name="id" value="<?= $uid ?>">
                                    <button type="submit" class="btn light tiny">
                                        <?= $isUserAdmin ? 'Hạ xuống User' : 'Cấp Admin' ?>
                                    </button>
                                </form>

                                <form method="post" action="?page=users" onsubmit="return confirm('Đặt lại mật khẩu của <?= $e($u['full_name']) ?> về mặc định 123456?');">
                                    <input type="hidden" name="csrf" value="<?= $e($csrf) ?>">
                                    <input type="hidden" name="action" value="admin_reset_password">
                                    <input type="hidden" name="id" value="<?= $uid ?>">
                                    <button type="submit" class="btn light tiny">Reset MK</button>
                                </form>

                                <form method="post" action="?page=users" onsubmit="return confirm('Xóa vĩnh viễn tài khoản <?= $e($u['full_name']) ?> và toàn bộ công việc của người này?');">
                                    <input type="hidden" name="csrf" value="<?= $e($csrf) ?>">
                                    <input type="hidden" name="action" value="admin_delete_user">
                                    <input type="hidden" name="id" value="<?= $uid ?>">
                                    <button type="submit" class="btn danger tiny">Xóa</button>
                                </form>
                            </div>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</section>
