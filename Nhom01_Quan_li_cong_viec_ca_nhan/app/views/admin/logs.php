<?php
use App\Core\Helpers;
$e = static fn($v) => Helpers::e($v);
$pageUrl = static fn(int $n): string => '?' . http_build_query(['page' => 'logs'] + $filters + ['p' => $n]);
$hasFilter = !empty($filters);
$tone = static function (string $event): string {
    if (str_contains($event, 'FAIL') || str_contains($event, 'THROTTLED') || str_contains($event, 'DELETE') || str_contains($event, 'LOCK_USER') && !str_contains($event, 'UNLOCK')) {
        return 'danger';
    }
    if (str_starts_with($event, 'ADMIN_') || str_contains($event, 'PASSWORD')) {
        return 'high';
    }
    return '';
};
$from = $total ? (($page - 1) * $perPage + 1) : 0;
$to = min($total, $page * $perPage);
?>
<section class="card">
    <div class="section-head">
        <div>
            <h1>Nhật ký hoạt động</h1>
            <p class="muted">
                <?= $total ? 'Hiển thị ' . $from . '–' . $to . ' / ' . $total . ' bản ghi' : 'Không có bản ghi nào' ?>
                · mới nhất trước · chỉ đọc phần cuối của file log hiện tại
            </p>
        </div>
    </div>

    <form method="get" action="" class="filters admin-filters">
        <input type="hidden" name="page" value="logs">
        <select name="event" aria-label="Lọc theo sự kiện">
            <option value="">Mọi sự kiện</option>
            <?php foreach ($events as $ev): ?>
                <option value="<?= $e($ev) ?>" <?= ($filters['event'] ?? '') === $ev ? 'selected' : '' ?>><?= $e($ev) ?></option>
            <?php endforeach; ?>
        </select>
        <input type="date" name="date" value="<?= $e($filters['date'] ?? '') ?>" aria-label="Lọc theo ngày">
        <input type="search" name="q" value="<?= $e($filters['q'] ?? '') ?>" placeholder="Tìm trong nhật ký" maxlength="100">
        <button type="submit" class="btn light">Lọc</button>
        <?php if ($hasFilter): ?><a class="btn light" href="?page=logs">Xóa lọc</a><?php endif; ?>
    </form>

    <?php if (!$entries): ?>
        <p class="muted"><?= $fileExists ? 'Không có bản ghi nào khớp bộ lọc.' : 'Chưa có bản ghi nhật ký nào.' ?></p>
    <?php else: ?>
        <div class="tablewrap">
            <table class="log-table">
                <thead><tr><th>Thời gian</th><th>Người thực hiện</th><th>Sự kiện</th><th>Chi tiết</th><th>IP (mã hóa)</th></tr></thead>
                <tbody>
                <?php foreach ($entries as $en): ?>
                    <tr>
                        <td class="log-time"><?= $e($en['time'] !== '' ? $en['time'] : '—') ?></td>
                        <td>
                            <?php if ($en['actor_id'] > 0): ?>
                                <?= $e($names[$en['actor_id']] ?? ('Tài khoản đã xóa')) ?> <small class="admin-sub">#<?= (int)$en['actor_id'] ?></small>
                            <?php else: ?>
                                <?= $e($en['actor'] !== '' ? $en['actor'] : '—') ?>
                            <?php endif; ?>
                        </td>
                        <td><?php if ($en['event'] !== ''): ?><span class="pill <?= $e($tone($en['event'])) ?>"><?= $e($en['event']) ?></span><?php endif; ?></td>
                        <td><?= $e($en['detail']) ?></td>
                        <td class="log-ip"><?= $e($en['ip'] !== '' ? $en['ip'] : '—') ?></td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>

    <?php if ($pages > 1): ?>
        <nav class="admin-pager" aria-label="Phân trang">
            <?php if ($page > 1): ?><a class="btn light tiny" href="<?= $e($pageUrl($page - 1)) ?>">← Mới hơn</a><?php endif; ?>
            <span class="muted">Trang <?= (int)$page ?> / <?= (int)$pages ?></span>
            <?php if ($page < $pages): ?><a class="btn light tiny" href="<?= $e($pageUrl($page + 1)) ?>">Cũ hơn →</a><?php endif; ?>
        </nav>
    <?php endif; ?>
</section>
