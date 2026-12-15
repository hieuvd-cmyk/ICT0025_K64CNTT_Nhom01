<?php
use App\Core\Helpers;
$e = static fn($v) => Helpers::e($v);
?>
<section class="hero">
    <div>
        <h1>Gắn nhãn công việc</h1>
        <p class="muted">Chọn một hoặc nhiều nhãn cho từng công việc.</p>
    </div>
    <a class="btn light" href="?page=labels">Quản lý nhãn</a>
</section>

<?php if (!$labels): ?>
    <div class="notice"><span>Bạn chưa tạo nhãn nào. Hãy <a href="?page=label_form">tạo nhãn</a> trước khi gắn vào công việc.</span></div>
<?php endif; ?>

<?php if (!$tasks): ?>
    <section class="card empty"><h3>Chưa có công việc nào</h3><p>Hãy tạo công việc trước để gắn nhãn.</p></section>
<?php else: ?>
    <div style="display:grid;gap:14px;">
        <?php foreach ($tasks as $task): $selected = $selectedMap[(int)$task['id']] ?? []; ?>
            <article class="card">
                <div style="display:flex;justify-content:space-between;align-items:center;gap:12px;flex-wrap:wrap;margin-bottom:10px;">
                    <div>
                        <strong>#<?= $e($task['id']) ?> · <?= $e($task['title']) ?></strong>
                        <div class="muted small"><?= $e($task['project_name'] ?: 'Chưa thuộc dự án') ?> · <?= $e($task['status']) ?></div>
                    </div>
                </div>
                <form method="post" style="display:flex;justify-content:space-between;align-items:center;gap:12px;flex-wrap:wrap;">
                    <input type="hidden" name="csrf" value="<?= $e($csrf) ?>">
                    <input type="hidden" name="action" value="save_task_labels">
                    <input type="hidden" name="task_id" value="<?= $e($task['id']) ?>">
                    <div style="display:flex;gap:8px;flex-wrap:wrap;">
                        <?php foreach ($labels as $label):
                            $color = preg_match('/^#[0-9A-Fa-f]{6}$/', (string)$label['color']) ? $label['color'] : '#6366F1';
                        ?>
                            <label style="display:inline-flex;align-items:center;gap:6px;cursor:pointer;background:#f8fafc;border:1px solid #e2e8f0;padding:5px 10px;border-radius:999px;font-weight:500;">
                                <input type="checkbox" name="label_ids[]" value="<?= $e($label['id']) ?>" style="width:auto;"
                                    <?= in_array((int)$label['id'], $selected, true) ? 'checked' : '' ?>>
                                <span style="width:10px;height:10px;border-radius:50%;background:<?= $e($color) ?>;"></span>
                                <?= $e($label['name']) ?>
                            </label>
                        <?php endforeach; ?>
                    </div>
                    <button class="btn tiny primary" type="submit">Lưu nhãn</button>
                </form>
            </article>
        <?php endforeach; ?>
    </div>
<?php endif; ?>
