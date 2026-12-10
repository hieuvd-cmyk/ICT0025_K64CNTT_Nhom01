<?php
/**
 * Layout: phần cuối trang (đóng khung, hộp thoại xác nhận xóa dùng chung, nạp JS)
 * Biến view có thể đặt trước khi include: $extraJs - mảng tên file JS, ví dụ ['project.js']
 */
$base = defined('BASE_URL') ? BASE_URL : '';
$extraJs = $extraJs ?? [];
?>
    </main>
</div>

<dialog id="confirm-dialog" class="dialog" aria-labelledby="confirm-title">
    <form method="post" id="confirm-form">
        <h2 id="confirm-title">Xóa mục này?</h2>
        <p id="confirm-text"></p>
        <div class="dialog-actions">
            <button type="button" class="btn btn-ghost" data-close-dialog>Giữ lại</button>
            <button type="submit" class="btn btn-danger">Xóa</button>
        </div>
    </form>
</dialog>

<script src="<?= $base ?>/assets/js/main.js" defer></script>
<?php foreach ($extraJs as $js): ?>
<script src="<?= $base ?>/assets/js/<?= esc($js) ?>" defer></script>
<?php endforeach; ?>
</body>
</html>
