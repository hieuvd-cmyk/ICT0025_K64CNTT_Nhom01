/**
 * main.js - Tương tác giao diện chung cho toàn ứng dụng
 * Phân hệ theo dõi công việc (Thành viên 4: Sỏn Sạ Vẳn)
 */

(function () {
    'use strict';

    /**
     * Hiển thị thông báo dạng Toast ở góc dưới bên phải màn hình.
     * @param {string} message Nội dung thông báo
     * @param {'success'|'error'|'info'} type Loại thông báo
     * @param {number} duration Thời gian hiển thị (ms)
     */
    function showToast(message, type = 'info', duration = 3500) {
        let container = document.getElementById('toastContainer');
        if (!container) {
            container = document.createElement('div');
            container.id = 'toastContainer';
            container.className = 'toast-container';
            container.setAttribute('aria-live', 'polite');
            document.body.appendChild(container);
        }

        const toast = document.createElement('div');
        toast.className = `toast toast-${type}`;
        toast.textContent = message;
        container.appendChild(toast);

        window.setTimeout(() => {
            toast.style.opacity = '0';
            toast.style.transition = 'opacity 0.25s ease';
            window.setTimeout(() => toast.remove(), 260);
        }, duration);
    }

    /**
     * Đóng / mở modal theo ID.
     */
    function openModal(modalId) {
        const modal = document.getElementById(modalId);
        if (modal) {
            modal.hidden = false;
        }
    }

    function closeModal(modalEl) {
        if (modalEl) {
            modalEl.hidden = true;
        }
    }

    /**
     * Lấy CSRF token từ thẻ meta hoặc thuộc tính data-csrf.
     */
    function getCsrfToken() {
        const meta = document.querySelector('meta[name="csrf-token"]');
        if (meta && meta.content) {
            return meta.content;
        }
        const host = document.querySelector('[data-csrf]');
        return host ? host.getAttribute('data-csrf') || '' : '';
    }

    // Xuất tiện ích dùng chung cho các tệp JS khác (ajax.js, task.js, project.js)
    window.AppUI = {
        showToast,
        openModal,
        closeModal,
        getCsrfToken,
    };

    document.addEventListener('DOMContentLoaded', () => {
        // 1. Bật/tắt thanh điều hướng (sidebar) trên màn hình nhỏ
        const sidebar = document.getElementById('appSidebar');
        const toggleBtn = document.getElementById('sidebarToggle');
        if (sidebar && toggleBtn) {
            toggleBtn.addEventListener('click', () => {
                sidebar.classList.toggle('is-open');
            });

            document.addEventListener('click', (event) => {
                if (
                    sidebar.classList.contains('is-open') &&
                    !sidebar.contains(event.target) &&
                    event.target !== toggleBtn
                ) {
                    sidebar.classList.remove('is-open');
                }
            });
        }

        // 2. Tự động ẩn thông báo flash sau 4.5 giây
        document.querySelectorAll('.js-auto-dismiss').forEach((alertEl) => {
            window.setTimeout(() => {
                alertEl.style.transition = 'opacity 0.3s ease';
                alertEl.style.opacity = '0';
                window.setTimeout(() => alertEl.remove(), 320);
            }, 4500);
        });

        // 3. Mở modal chỉnh sửa nhắc việc và điền sẵn dữ liệu
        document.querySelectorAll('.js-open-edit-reminder').forEach((btn) => {
            btn.addEventListener('click', () => {
                const idInput = document.getElementById('edit_nhacnho_id');
                const taskSelect = document.getElementById('edit_congviec_id');
                const timeInput = document.getElementById('edit_thoigian_nhac');
                const statusSelect = document.getElementById('edit_trangthai');

                if (idInput) idInput.value = btn.dataset.id || '';
                if (taskSelect) taskSelect.value = btn.dataset.taskId || '';
                if (timeInput) timeInput.value = btn.dataset.time || '';
                if (statusSelect) statusSelect.value = btn.dataset.status || 'Chưa nhắc';

                openModal('editReminderModal');
            });
        });

        // 4. Đóng modal khi bấm nút đóng, bấm ra ngoài nền tối hoặc nhấn phím ESC
        document.querySelectorAll('.js-close-modal').forEach((btn) => {
            btn.addEventListener('click', () => {
                closeModal(btn.closest('.modal-backdrop'));
            });
        });

        document.querySelectorAll('.modal-backdrop').forEach((backdrop) => {
            backdrop.addEventListener('click', (event) => {
                if (event.target === backdrop) {
                    closeModal(backdrop);
                }
            });
        });

        document.addEventListener('keydown', (event) => {
            if (event.key === 'Escape') {
                document.querySelectorAll('.modal-backdrop:not([hidden])').forEach((m) => {
                    closeModal(m);
                });
            }
        });

        // 5. Xác nhận trước khi xóa cho các form xóa truyền thống có thuộc tính data-confirm
        document.querySelectorAll('[data-confirm]').forEach((el) => {
            el.addEventListener('click', (event) => {
                const msg = el.getAttribute('data-confirm') || 'Bạn có chắc chắn muốn thực hiện thao tác này?';
                if (!window.confirm(msg)) {
                    event.preventDefault();
                }
            });
        });
    });
})();
