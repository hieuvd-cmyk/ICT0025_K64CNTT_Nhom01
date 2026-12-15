<?php
use App\Core\Helpers;
$e = static fn($v) => Helpers::e($v);
?>
<section class="card">
    <h1>Quản lý tài khoản</h1>
    <div class="tablewrap">
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Họ tên</th>
                    <th>Email</th>
                    <th>Vai trò</th>
                    <th>Ngày tạo</th>
                </tr>
            </thead>
            <tbody>
            <?php foreach ($users as $u): ?>
                <tr>
                    <td><?= $e($u['id']) ?></td>
                    <td><?= $e($u['full_name']) ?></td>
                    <td><?= $e($u['email']) ?></td>
                    <td><span class="pill"><?= $e($u['role']) ?></span></td>
                    <td><?= $e($u['created_at']) ?></td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</section>
