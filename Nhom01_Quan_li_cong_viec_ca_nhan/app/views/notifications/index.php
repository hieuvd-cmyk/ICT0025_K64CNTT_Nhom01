<?php
use App\Core\Helpers;

$e = static fn($v) => Helpers::e($v);
$csrf = Helpers::csrf();
$filter = $filter ?? 'all';
$items = $items ?? [];
$unreadCount = (int)($unreadCount ?? 0);
$settings = $settings ?? ['in_app_enabled' => 1, 'desktop_enabled' => 0, 'email_enabled' => 0];
?>

<section class="hero">
    <div>
        <div class="sidebar-label" style="padding:0 0 6px;">NHẮC NHỞ &amp; THÔNG BÁO</div>
        <h1>Lịch sử thông báo</h1>
        <p class="muted">Mỗi tài khoản chỉ nhận và quản lý thông báo của riêng mình. Hiện có <strong><?= $unreadCount ?></strong> thông báo chưa đọc.</p>
    </div>
    <div class="hero-actions">
        <form method="post" action="?page=notification_read_all">
            <input type="hidden" name="csrf" value="<?= $e($csrf) ?>">
            <button type="submit" class="btn light">Đánh dấu đã đọc hết</button>
        </form>
        <form method="post" action="?page=notification_delete_read">
            <input type="hidden" name="csrf" value="<?= $e($csrf) ?>">
            <button type="submit" class="btn light">Xóa đã đọc</button>
        </form>
    </div>
</section>

<div class="tf-notif-layout">
    <section class="card">
        <div class="section-head">
            <div class="tf-notif-tabs">
                <a class="btn tiny <?= $filter === 'all' ? 'primary' : 'light' ?>" href="?page=notifications&amp;filter=all">Tất cả</a>
                <a class="btn tiny <?= $filter === 'unread' ? 'primary' : 'light' ?>" href="?page=notifications&amp;filter=unread">Chưa đọc (<?= $unreadCount ?>)</a>
                <a class="btn tiny <?= $filter === 'read' ? 'primary' : 'light' ?>" href="?page=notifications&amp;filter=read">Đã đọc</a>
            </div>
        </div>

        <?php if (!$items): ?>
            <div class="empty-state">
                <div class="empty-state-icon">🔔</div>
                <strong>Chưa có thông báo nào</strong>
                <p>Khi đến hạn nhắc của các công việc chưa hoàn thành, thông báo sẽ xuất hiện tại đây.</p>
            </div>
        <?php else: ?>
            <ul class="tf-notif-history">
                <?php foreach ($items as $n): ?>
                    <?php $isUnread = (int)$n['is_read'] === 0; ?>
                    <li class="tf-notif-row <?= $isUnread ? 'is-unread' : '' ?>">
                        <div class="tf-notif-row-body">
                            <strong>
                                <?php if ($isUnread): ?><span class="tf-notif-dot" aria-hidden="true"></span><?php endif; ?>
                                <?= $e($n['title']) ?>
                            </strong>
                            <?php if ($n['body'] !== ''): ?>
                                <p><?= $e($n['body']) ?></p>
                            <?php endif; ?>
                            <small class="muted">
                                <?= $e(date('d/m/Y H:i', strtotime((string)$n['created_at']))) ?>
                                · <?= $isUnread ? 'Chưa đọc' : 'Đã đọc' ?>
                            </small>
                        </div>
                        <div class="actions">
                            <?php if (!empty($n['task_id']) && !empty($n['task_title'])): ?>
                                <a class="btn tiny light" href="?page=edit&amp;id=<?= (int)$n['task_id'] ?>">Mở việc</a>
                            <?php endif; ?>
                            <?php if ($isUnread): ?>
                                <button
                                    type="button"
                                    class="btn tiny primary js-notif-mark-read"
                                    data-id="<?= (int)$n['id'] ?>"
                                >Đã đọc</button>
                            <?php endif; ?>
                            <form method="post" action="?page=notification_delete">
                                <input type="hidden" name="csrf" value="<?= $e($csrf) ?>">
                                <input type="hidden" name="id" value="<?= (int)$n['id'] ?>">
                                <button type="submit" class="btn tiny danger">Xóa</button>
                            </form>
                        </div>
                    </li>
                <?php endforeach; ?>
            </ul>
        <?php endif; ?>
    </section>

    <section class="card">
        <h2>Cài đặt kênh thông báo</h2>
        <p class="muted small">Bạn có thể bật hoặc tắt từng kênh bất cứ lúc nào. TaskFlow không tự ý gửi Email khi bạn chưa đồng ý.</p>

        <form method="post" action="?page=notification_settings" class="tf-notif-settings-form">
            <input type="hidden" name="csrf" value="<?= $e($csrf) ?>">

            <label class="tf-channel-item">
                <input type="checkbox" name="in_app_enabled" value="1" <?= (int)$settings['in_app_enabled'] === 1 ? 'checked' : '' ?>>
                <div>
                    <strong>Thông báo trong ứng dụng </strong>
                    <span>Hiển thị tại biểu tượng chuông và trang lịch sử thông báo.</span>
                </div>
            </label>

            <label class="tf-channel-item">
                <input type="checkbox" name="desktop_enabled" value="1" <?= (int)$settings['desktop_enabled'] === 1 ? 'checked' : '' ?>>
                <div>
                   <strong>Hiển thị thông báo hệ thống trên máy tính khi bật và trình duyệt được cấp quyền.</strong>
                    <span>Hiện thông báo nổi của hệ thống khi đến giờ nhắc (cần mở web bằng HTTPS và cho phép thông báo trong trình duyệt).</span>
                </div>
            </label>

            <label class="tf-channel-item">
                <input type="checkbox" name="email_enabled" value="1" <?= (int)$settings['email_enabled'] === 1 ? 'checked' : '' ?>>
                <div>
                    <strong>Nhận thông báo qua Email </strong>
                    <span>Mặc định tắt — chỉ gửi khi bạn chủ động đồng ý cả tại đây và ở từng công việc.</span>
                </div>
            </label>

            <button type="submit" class="btn primary">Lưu cài đặt</button>
        </form>
    </section>
</div>
