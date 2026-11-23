/**
 * ajax.js - Lớp tiện ích gửi yêu cầu AJAX (Fetch API) và xử lý tương tác
 * cho phân hệ Dashboard & Nhắc việc.
 * Phân hệ theo dõi công việc (Thành viên 4: Sỏn Sạ Vẳn)
 */

(function () {
    'use strict';

    /**
     * Gửi yêu cầu HTTP bất đồng bộ bằng fetch(), tự động đính kèm CSRF token và header JSON.
     * @param {string} url Đường dẫn endpoint PHP
     * @param {object} options Tùy chọn method, body, headers
     * @returns {Promise<object>} Dữ liệu JSON máy chủ trả về
     */
    async function request(url, options = {}) {
        const method = (options.method || 'GET').toUpperCase();
        const csrfToken = window.AppUI ? window.AppUI.getCsrfToken() : '';

        const headers = Object.assign(
            {
                Accept: 'application/json',
                'X-Requested-With': 'XMLHttpRequest',
            },
            options.headers || {}
        );

        if (csrfToken && method !== 'GET') {
            headers['X-CSRF-Token'] = csrfToken;
        }

        const fetchOptions = {
            method,
            headers,
            credentials: 'same-origin',
        };

        if (options.body !== undefined && method !== 'GET') {
            if (options.body instanceof FormData) {
                fetchOptions.body = options.body;
            } else {
                headers['Content-Type'] = 'application/json; charset=utf-8';
                fetchOptions.body = JSON.stringify(options.body);
            }
        }

        const response = await fetch(url, fetchOptions);
        const contentType = response.headers.get('Content-Type') || '';
        const payload = contentType.includes('application/json')
            ? await response.json()
            : { success: response.ok, message: await response.text() };

        if (!response.ok || payload.success === false) {
            const err = new Error(payload.message || `Lỗi máy chủ (HTTP ${response.status})`);
            err.status = response.status;
            err.payload = payload;
            throw err;
        }

        return payload;
    }

    const AppAjax = {
        get: (url) => request(url, { method: 'GET' }),
        post: (url, body) => request(url, { method: 'POST', body }),
        put: (url, body) => request(url, { method: 'PUT', body }),
        del: (url, body) => request(url, { method: 'DELETE', body }),
    };

    window.AppAjax = AppAjax;

    /**
     * Cập nhật các thẻ đếm trạng thái trên trang Nhắc việc.
     */
    function updateReminderCounters(counts) {
        if (!counts) return;
        const map = {
            rmCountTotal: counts.total,
            rmCountPending: counts.chua_nhac,
            rmCountSent: counts.da_nhac,
            rmCountCancelled: counts.da_huy,
            kpiPendingReminders: counts.chua_nhac,
        };
        Object.entries(map).forEach(([id, val]) => {
            const el = document.getElementById(id);
            if (el && val !== undefined) {
                el.textContent = String(val);
            }
        });
    }

    /**
     * Làm mới các số liệu KPI trên Dashboard bằng AJAX.
     */
    async function refreshDashboardStats(btn) {
        const url = btn.dataset.url || 'index.php?route=dashboard/stats';
        btn.disabled = true;
        const originalText = btn.textContent;
        btn.textContent = 'Đang tải...';

        try {
            const res = await AppAjax.get(url);
            const s = res.data?.summary;
            if (s) {
                const map = {
                    kpiTotal: s.tong_congviec,
                    kpiDone: s.hoan_thanh,
                    kpiInProgress: s.dang_lam,
                    kpiTodo: s.chua_lam,
                    kpiOverdue: s.qua_han,
                    kpiDueSoon: s.sap_den_han,
                    kpiRate: `${s.ty_le_hoan_thanh}%`,
                };
                Object.entries(map).forEach(([id, val]) => {
                    const el = document.getElementById(id);
                    if (el && val !== undefined) {
                        el.textContent = String(val);
                    }
                });
            }
            updateReminderCounters(res.data?.reminder_counts);

            const badge = document.getElementById('lastUpdatedBadge');
            if (badge && res.data?.updated_at) {
                badge.textContent = `Cập nhật: ${res.data.updated_at}`;
            }

            window.AppUI?.showToast('Đã cập nhật số liệu thống kê mới nhất.', 'success');
        } catch (err) {
            window.AppUI?.showToast(err.message || 'Không thể tải thống kê.', 'error');
        } finally {
            btn.disabled = false;
            btn.textContent = originalText;
        }
    }

    /**
     * Kiểm tra định kỳ nhắc việc sắp đến giờ (poll mỗi 60 giây trên trang Dashboard).
     */
    async function pollDueReminders() {
        const banner = document.getElementById('dueReminderBanner');
        if (!banner) return;

        try {
            const res = await AppAjax.get('index.php?route=reminders/due&minutes=30');
            if (res.count > 0 && Array.isArray(res.items)) {
                const titles = res.items.slice(0, 3).map((item) => item.congviec_tieude).join(', ');
                banner.textContent = `🔔 Bạn có ${res.count} nhắc việc sắp đến hạn hoặc quá giờ: ${titles}`;
                banner.hidden = false;
            } else {
                banner.hidden = true;
            }
        } catch (_ignored) {
            // Không làm gián đoạn trải nghiệm người dùng nếu poll nền tạm lỗi
        }
    }

    document.addEventListener('DOMContentLoaded', () => {
        // 1. Nút làm mới thống kê Dashboard
        const refreshBtn = document.getElementById('btnRefreshDashboard');
        if (refreshBtn) {
            refreshBtn.addEventListener('click', () => refreshDashboardStats(refreshBtn));
            pollDueReminders();
            window.setInterval(pollDueReminders, 60000);
        }

        // 2. Cập nhật nhanh trạng thái nhắc việc qua AJAX
        document.addEventListener('click', async (event) => {
            const statusBtn = event.target.closest('.js-reminder-status');
            if (statusBtn) {
                const id = Number(statusBtn.dataset.id);
                const status = statusBtn.dataset.status;
                const url = statusBtn.dataset.url || 'index.php?route=reminders/status';

                statusBtn.disabled = true;
                try {
                    const res = await AppAjax.post(url, {
                        nhacnho_id: id,
                        trangthai: status,
                    });

                    // Cập nhật giao diện dòng bảng (trang reminders) hoặc danh sách mini (trang dashboard)
                    const row = document.querySelector(`tr[data-reminder-row="${id}"]`);
                    if (row) {
                        const badge = row.querySelector('.js-status-badge');
                        if (badge) {
                            badge.textContent = status;
                            badge.className = 'badge js-status-badge ' + (
                                status === 'Đã nhắc'
                                    ? 'badge-success'
                                    : status === 'Đã hủy'
                                        ? 'badge-muted'
                                        : 'badge-warning'
                            );
                        }
                        if (status !== 'Chưa nhắc') {
                            row.classList.remove('row-overdue');
                        }
                    }

                    const miniItem = document.querySelector(`li[data-reminder-id="${id}"]`);
                    if (miniItem && status !== 'Chưa nhắc') {
                        miniItem.remove();
                    }

                    updateReminderCounters(res.counts);
                    window.AppUI?.showToast(res.message || 'Đã cập nhật trạng thái.', 'success');
                } catch (err) {
                    window.AppUI?.showToast(err.message || 'Cập nhật thất bại.', 'error');
                } finally {
                    statusBtn.disabled = false;
                }
                return;
            }

            // 3. Xóa nhắc việc qua AJAX
            const deleteBtn = event.target.closest('.js-reminder-delete');
            if (deleteBtn) {
                if (!window.confirm('Bạn có chắc muốn xóa nhắc việc này không?')) {
                    return;
                }

                const id = Number(deleteBtn.dataset.id);
                const url = deleteBtn.dataset.url || 'index.php?route=reminders/delete';

                deleteBtn.disabled = true;
                try {
                    const res = await AppAjax.post(url, { nhacnho_id: id });
                    const row = document.querySelector(`tr[data-reminder-row="${id}"]`);
                    if (row) {
                        row.remove();
                    }
                    updateReminderCounters(res.counts);
                    window.AppUI?.showToast(res.message || 'Đã xóa nhắc việc.', 'success');
                } catch (err) {
                    window.AppUI?.showToast(err.message || 'Xóa nhắc việc thất bại.', 'error');
                    deleteBtn.disabled = false;
                }
            }
        });
    });
})();
