<?php
require_once __DIR__ . '/db.php';
require_once __DIR__ . '/functions.php';

$stmt = $pdo->query("SELECT * FROM nguoidung");
$posts = $stmt->fetchAll();
?>
<?php
$pageTitle = 'Danh sách người dùng';
include __DIR__ . '/partials/header.php';
?>

    <!-- Main Content -->
    <main class="container my-4 flex-grow-1">

        <!-- Action Bar -->
        <div class="action-bar">
            <div class="d-flex align-items-center gap-2">
                <h5 class="fw-bold mb-0">Danh sách tài khoản</h5>
                <span class="badge bg-secondary rounded-pill"><?= count($posts) ?></span>
            </div>
        </div>

        <!-- Posts Grid -->
        <?php if (empty($posts)): ?>
            <div class="empty-state">
                <i class="fa-regular fa-folder-open fa-3x text-muted mb-3"></i>
                <h5 class="fw-bold">Chưa có người dùng nào</h5>
                <p class="text-muted">Hãy thêm người dùng mới đầu tiên để bắt đầu quản lý.</p>
                <a href="create.php" class="btn btn-primary-custom mt-2">
                    <i class="fa-solid fa-plus me-1"></i> Thêm mới
                </a>
            </div>
        <?php else: ?>
            <div class="row g-4">
                <?php foreach ($posts as $post): ?>
                    <?php 
                        $firstKey = array_key_first($post);
                        $id = $post['nguidung_id'] ?? $post['id'] ?? $post[$firstKey] ?? 0;
                    ?>
                    <div class="col-12 col-md-6 col-lg-4">
                        <div class="post-card">
                            <div class="card-body">
                                <div class="post-meta">
                                    <i class="fa-regular fa-clock"></i>
                                    <span><?= !empty($post['ngaytao']) ? date('d/m/Y - H:i', strtotime($post['ngaytao'])) : 'N/A' ?></span>
                                </div>
                                <h3 class="post-title">
                                    <a href="edit.php?id=<?= $id ?>">
                                        <?= htmlspecialchars($post['hoten'] ?? $post['name'] ?? 'Chưa đặt tên') ?>
                                    </a>
                                </h3>
                                <p class="post-content">
                                    <i class="fa-regular fa-envelope me-1"></i> <?= htmlspecialchars($post['email'] ?? '') ?>
                                </p>
                                <div class="post-actions">
                                    <a href="edit.php?id=<?= $id ?>" class="btn-icon" title="Chỉnh sửa">
                                        <i class="fa-solid fa-pen-to-square"></i>
                                    </a>
                                    <a href="delete.php?id=<?= $id ?>" 
                                       class="btn-icon btn-icon-danger" 
                                       title="Xóa"
                                       onclick="return confirm('Bạn có chắc chắn muốn xóa người dùng này không?');">
                                        <i class="fa-solid fa-trash"></i>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

    </main>

<?php include __DIR__ . '/partials/footer.php'; ?>
