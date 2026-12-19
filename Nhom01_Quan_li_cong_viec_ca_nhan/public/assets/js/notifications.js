(function () {
    'use strict';

    const csrfMeta = document.querySelector('meta[name="csrf-token"]');
    const csrfToken = csrfMeta ? csrfMeta.content : '';
    if (!csrfToken) return;

    const badges = document.querySelectorAll('.js-notif-badge');
    const bellBtn = document.getElementById('tf-bell-toggle');
    const popover = document.getElementById('tf-notif-popover');
    const listEl = document.getElementById('tf-notif-list');
    const desktopCheckbox = document.querySelector('input[name="desktop_enabled"]');

    let desktopAllowed = false;

    function canUseDesktopApi() {
        return typeof window.Notification === 'function';
    }

    function requestDesktopPermissionIfNeeded(forceAsk) {
        if (!canUseDesktopApi()) return;
        if (window.Notification.permission === 'granted') {
            desktopAllowed = true;
            return;
        }
        if (window.Notification.permission === 'denied') {
            desktopAllowed = false;
            return;
        }
        if (forceAsk || (desktopCheckbox && desktopCheckbox.checked)) {
            window.Notification.requestPermission().then((perm) => {
                desktopAllowed = perm === 'granted';
            }).catch(() => {});
        }
    }

    function showDesktopNotification(item) {
        if (item && item.desktop === false) return;
        if (!canUseDesktopApi() || !desktopAllowed || window.Notification.permission !== 'granted') {
            return;
        }
        try {
            const n = new window.Notification(item.title || 'Nhắc việc mới', {
                body: item.body || '',
                tag: item.id ? `taskflow-notif-${item.id}` : undefined,
            });
            n.onclick = function () {
                window.focus();
                if (item.task_id) {
                    window.location.href = `?page=edit&id=${item.task_id}`;
                } else {
                    window.location.href = '?page=notifications';
                }
                n.close();
            };
        } catch (_) {}
    }

    function setBadge(count) {
        const n = Math.max(0, Number(count) || 0);
        badges.forEach((b) => {
            b.textContent = n > 99 ? '99+' : String(n);
            b.hidden = n === 0;
        });
    }

    function showToast(item) {
        const toast = document.createElement('div');
        toast.className = 'toast tf-notif-toast';
        const title = document.createElement('strong');
        title.textContent = item.title || 'Nhắc việc mới';
        const body = document.createElement('div');
        body.textContent = item.body || '';
        toast.appendChild(title);
        if (item.body) toast.appendChild(body);
        (document.getElementById('toast-container') || document.body).appendChild(toast);
        setTimeout(() => toast.remove(), 5500);
    }

    function markRead(id) {
        const fd = new URLSearchParams();
        fd.set('csrf', csrfToken);
        fd.set('id', String(id));
        return fetch('?page=ajax_notification_read', {
            method: 'POST',
            headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
            body: fd.toString(),
        }).then((r) => r.json());
    }

    function renderPopoverItems(items) {
        if (!listEl) return;
        listEl.textContent = '';

        if (!items || items.length === 0) {
            const empty = document.createElement('li');
            empty.className = 'tf-popover-empty';
            empty.textContent = 'Chưa có thông báo nào.';
            listEl.appendChild(empty);
            return;
        }

        items.forEach((item) => {
            const li = document.createElement('li');
            li.className = item.is_read === 0 ? 'is-unread' : '';

            const link = document.createElement('a');
            link.href = item.task_id ? `?page=edit&id=${item.task_id}` : '?page=notifications';
            link.addEventListener('click', (e) => {
                if (item.is_read === 0) {
                    e.preventDefault();
                    markRead(item.id)
                        .catch(() => {})
                        .finally(() => {
                            window.location.href = link.href;
                        });
                }
            });

            const strong = document.createElement('strong');
            strong.textContent = item.title;
            const p = document.createElement('span');
            p.textContent = item.body;
            const small = document.createElement('small');
            small.textContent = item.created_at;

            link.appendChild(strong);
            if (item.body) link.appendChild(p);
            link.appendChild(small);
            li.appendChild(link);
            listEl.appendChild(li);
        });
    }

    function poll(showNewToasts) {
        const fd = new URLSearchParams();
        fd.set('csrf', csrfToken);

        fetch('?page=ajax_notifications_poll', {
            method: 'POST',
            headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
            body: fd.toString(),
        })
            .then((r) => (r.ok ? r.json() : null))
            .then((data) => {
                if (!data || !data.ok) return;
                desktopAllowed = Boolean(data.desktop_enabled) && canUseDesktopApi() && window.Notification.permission === 'granted';
                setBadge(data.unread);
                renderPopoverItems(data.items);
                if (showNewToasts && Array.isArray(data.new_items) && data.new_items.length > 0) {
                    refreshDesktopHint();
                    data.new_items.forEach((n) => {
                        showToast(n);
                        showDesktopNotification(n);
                    });
                }
            })
            .catch(() => {});
    }

    // ---- Gợi ý & nút cấp quyền thông báo máy tính (trang Thông báo) ----
    let hintEl = null;
    function refreshDesktopHint() {
        if (!hintEl) return;
        hintEl.textContent = '';
        const msg = document.createElement('span');
        let btn = null;
        if (!canUseDesktopApi()) {
            msg.textContent = 'Trình duyệt này không hỗ trợ thông báo máy tính.';
        } else if (!window.isSecureContext) {
            msg.textContent = 'Trang đang chạy bằng HTTP nên trình duyệt chặn thông báo máy tính. Hãy mở web bằng địa chỉ https:// (bật SSL trên hosting) rồi thử lại.';
        } else if (window.Notification.permission === 'denied') {
            msg.textContent = 'Trình duyệt đang chặn thông báo của trang này. Bấm biểu tượng ổ khóa cạnh thanh địa chỉ > Thông báo > Cho phép, rồi tải lại trang.';
        } else if (window.Notification.permission === 'default') {
            msg.textContent = 'Chưa cấp quyền thông báo cho trình duyệt. ';
            btn = document.createElement('button');
            btn.type = 'button';
            btn.className = 'btn tiny primary';
            btn.textContent = 'Cho phép thông báo';
            btn.addEventListener('click', () => {
                window.Notification.requestPermission().then(() => {
                    desktopAllowed = window.Notification.permission === 'granted';
                    refreshDesktopHint();
                });
            });
        } else {
            msg.textContent = 'Đã được cấp quyền. ';
            btn = document.createElement('button');
            btn.type = 'button';
            btn.className = 'btn tiny light';
            btn.textContent = 'Gửi thử thông báo';
            btn.addEventListener('click', () => {
                desktopAllowed = true;
                showDesktopNotification({ title: 'TaskFlow', body: 'Thông báo máy tính đang hoạt động.' });
                showToast({ title: 'TaskFlow', body: 'Đã gửi thử thông báo máy tính.' });
            });
        }
        hintEl.appendChild(msg);
        if (btn) hintEl.appendChild(btn);
    }

    if (desktopCheckbox) {
        const holder = desktopCheckbox.closest('label');
        if (holder) {
            hintEl = document.createElement('div');
            hintEl.className = 'tf-desktop-hint muted small';
            holder.insertAdjacentElement('afterend', hintEl);
            refreshDesktopHint();
        }
        desktopCheckbox.addEventListener('change', () => {
            if (desktopCheckbox.checked) {
                requestDesktopPermissionIfNeeded(true);
                setTimeout(refreshDesktopHint, 600);
            }
        });
    }

    if (bellBtn && popover) {
        bellBtn.addEventListener('click', (e) => {
            e.stopPropagation();
            const isHidden = popover.hidden;
            popover.hidden = !isHidden;
            bellBtn.setAttribute('aria-expanded', isHidden ? 'true' : 'false');
            if (isHidden) {
                poll(true);
            }
        });

        document.addEventListener('click', (e) => {
            if (!popover.hidden && !popover.contains(e.target) && !bellBtn.contains(e.target)) {
                popover.hidden = true;
                bellBtn.setAttribute('aria-expanded', 'false');
            }
        });
    }

    document.querySelectorAll('.js-notif-mark-read').forEach((btn) => {
        btn.addEventListener('click', () => {
            const id = btn.getAttribute('data-id');
            if (!id) return;
            markRead(id).then((data) => {
                if (!data || !data.ok) return;
                setBadge(data.unread);
                const row = btn.closest('.tf-notif-row');
                if (row) row.classList.remove('is-unread');
                const dot = row ? row.querySelector('.tf-notif-dot') : null;
                if (dot) dot.remove();
                btn.remove();
            });
        });
    });

    poll(true);
    setInterval(() => poll(true), 20000);
})();
