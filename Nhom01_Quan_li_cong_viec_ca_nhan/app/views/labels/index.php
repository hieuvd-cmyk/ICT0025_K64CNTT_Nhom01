<?php
use App\Core\Helpers;
$e = static fn($v) => Helpers::e($v);
?>
<section class="hero">
    <div>
        <h1>Quản lý nhãn</h1>
        <p class="muted">Tạo nhãn màu để phân loại và tìm công việc nhanh hơn.</p>
    </div>
    <div class="hero-actions">
        <a class="btn light" href="?page=task_labels">Gắn nhãn công việc</a>
        <a class="btn primary" href="?page=label_form">＋ Tạo nhãn</a>
    </div>
</section>

<section class="card">
    <?php if (!$labels): ?>
        <div class="empty">
            <h3>Chưa có nhãn nào</h3>
            <p>Tạo nhãn đầu tiên để phân loại công việc theo chủ đề hoặc mức độ.</p>
            <a class="btn primary" href="?page=label_form">＋ Tạo nhãn đầu tiên</a>
        </div>
    <?php else: ?>
        <div class="tablewrap">
            <table>
                <thead>
                    <tr>
                        <th>Nhãn</th>
                        <th>Mã màu</th>
                        <?php if ($isAdmin): ?><th>Người tạo</th><?php endif; ?>
                        <th>Số công việc</th>
                        <th>Thao tác</th>
                    </tr>
                </thead>
                <tbody>
                <?php foreach ($labels as $label):
                    $color = preg_match('/^#[0-9A-Fa-f]{6}$/', (string)$label['color']) ? $label['color'] : '#6366F1';
                ?>
                    <tr>
                        <td>
                            <span class="pill" style="background:<?= $e($color) ?>20;color:<?= $e($color) ?>;border:1px solid <?= $e($color) ?>55;font-weight:650;">
                                ● <?= $e($label['name']) ?>
                            </span>
                        </td>
                        <td><code><?= $e($color) ?></code></td>
                        <?php if ($isAdmin): ?><td><?= $e($label['owner']) ?></td><?php endif; ?>
                        <td><?= $e((int)$label['usage_count']) ?> công việc</td>
                        <td class="actions">
                            <a class="btn tiny light" href="?page=label_form&id=<?= $e($label['id']) ?>">Sửa</a>
                            <form method="post" onsubmit="return confirm('Xóa nhãn này? Các liên kết nhãn với công việc cũng sẽ bị xóa.');">
                                <input type="hidden" name="csrf" value="<?= $e($csrf) ?>">
                                <input type="hidden" name="id" value="<?= $e($label['id']) ?>">
                                <button class="btn tiny danger" name="action" value="delete_label">Xóa</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</section>
