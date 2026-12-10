<?php

if ($page === 'logs') {
    if (!is_admin()) { http_response_code(403); exit('Chỉ Admin được xem nhật ký.'); }
    $logFile = __DIR__ . '/../../logs/activity.log';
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

