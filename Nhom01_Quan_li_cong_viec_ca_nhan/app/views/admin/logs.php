<?php
use App\Core\Helpers;
$e = static fn($v) => Helpers::e($v);
?>
<section class="card">
    <h1>Nhật ký hoạt động (Log)</h1>
    <?php if (!$lines): ?>
        <p class="muted">Chưa có bản ghi nhật ký nào.</p>
    <?php else: ?>
        <pre style="background:#0f172a;color:#e2e8f0;padding:16px;border-radius:10px;overflow-x:auto;font-size:13px;max-height:450px;"><?= $e(implode("\n", $lines)) ?></pre>
    <?php endif; ?>
</section>
