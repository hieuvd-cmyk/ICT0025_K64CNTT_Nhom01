<?php
$extraCss = ['projects.css'];
$extraJs = ['project.js'];
require __DIR__ . '/../layouts/header.php';
?>
<header class="page-head">
    <div>
        <h1>Dự án</h1>
        <p class="lede">Gom các công việc liên quan vào cùng một dự án để dễ theo dõi.</p>
    </div>
    <a class="btn btn-primary" href="<?= $base ?>/projects/create">Thêm dự án</a>
</header>

<?php if (empty($projects)): ?>
    <section class="empty">
        <h2>Chưa có dự án nào</h2>
        <p>Tạo dự án đầu tiên, ví dụ "Đồ án môn học" hoặc "Việc nhà", rồi gán công việc vào đó.</p>
        <a class="btn btn-primary" href="<?= $base ?>/projects/create">Tạo dự án đầu tiên</a>
    </section>
<?php else: ?>
    <div class="toolbar">
        <label class="sr-only" for="project-filter">Tìm dự án</label>
        <input type="search" id="project-filter" class="input" placeholder="Tìm theo tên dự án" autocomplete="off">
        <span class="toolbar-count" id="project-count"><?= count($projects) ?> dự án</span>
    </div>

    <ul class="project-list" id="project-list">
        <?php foreach ($projects as $p): ?>
            <li class="project-row" style="--c: <?= esc($p['color']) ?>" data-name="<?= esc(mb_strtolower($p['name'])) ?>">
                <div class="project-main">
                    <h2 class="project-name"><?= esc($p['name']) ?></h2>
                    <?php if (!empty($p['description'])): ?>
                        <p class="project-desc"><?= esc($p['description']) ?></p>
                    <?php endif; ?>
                </div>
                <div class="project-count">
                    <strong><?= (int)$p['task_count'] ?></strong>
                    <span>công việc</span>
                </div>
                <div class="project-actions">
                    <a class="btn btn-ghost btn-sm" href="<?= $base ?>/projects/edit/<?= (int)$p['id'] ?>">Sửa</a>
                    <button type="button" class="btn btn-ghost btn-sm btn-danger-text"
                            data-confirm
                            data-action="<?= $base ?>/projects/delete/<?= (int)$p['id'] ?>"
                            data-title="Xóa dự án này?"
                            data-text="Dự án &quot;<?= esc($p['name']) ?>&quot; sẽ bị xóa. Các công việc bên trong được giữ lại và chuyển sang không thuộc dự án nào.">Xóa</button>
                </div>
            </li>
        <?php endforeach; ?>
    </ul>
    <p class="empty-filter" id="project-empty" hidden>Không có dự án nào khớp với từ khóa.</p>
<?php endif; ?>
<?php require __DIR__ . '/../layouts/footer.php'; ?>
