// Xu ly tuong tac phia client cho phan he Quan ly cong viec

document.addEventListener('DOMContentLoaded', () => {
    const taskPage = document.querySelector('.task-page');
    const csrfToken = taskPage?.dataset?.csrfToken
        || document.querySelector('input[name="csrf_token"]')?.value
        || '';

    // 1. Kiem tra du lieu co ban truoc khi submit form tao/sua cong viec
    const taskForms = document.querySelectorAll('#taskCreateForm, #taskEditForm');
    taskForms.forEach((form) => {
        form.addEventListener('submit', (event) => {
            const titleInput = form.querySelector('input[name="title"]');
            if (!titleInput) {
                return;
            }

            const titleVal = titleInput.value.trim();
            if (titleVal === '') {
                event.preventDefault();
                showTaskToast('Tieu de cong viec khong duoc de trong.', 'error');
                titleInput.focus();
                return;
            }

            if (titleVal.length > 255) {
                event.preventDefault();
                showTaskToast('Tieu de cong viec toi da 255 ky tu.', 'error');
                titleInput.focus();
            }
        });
    });

    // 2. Xac nhan truoc khi xoa cong viec (ho tro ca AJAX neu co ajax.js)
    const deleteForms = document.querySelectorAll('.delete-task-form');
    deleteForms.forEach((form) => {
        form.addEventListener('submit', async (event) => {
            const taskTitle = form.dataset.taskTitle || 'cong viec nay';
            const confirmed = window.confirm(`Ban co chac chan muon xoa "${taskTitle}"?`);
            if (!confirmed) {
                event.preventDefault();
                return;
            }

            // Neu co ham ajaxRequest tu ajax.js thi xu ly xoa khong tai lai trang
            if (typeof window.ajaxRequest === 'function') {
                event.preventDefault();
                const idVal = form.querySelector('input[name="id"]')?.value || '';
                const tokenVal = form.querySelector('input[name="csrf_token"]')?.value || csrfToken;
                const submitBtn = form.querySelector('button[type="submit"]');
                if (submitBtn) {
                    submitBtn.disabled = true;
                }

                try {
                    const res = await window.ajaxRequest(form.getAttribute('action'), {
                        method: 'POST',
                        headers: {
                            'X-CSRF-Token': tokenVal,
                            'X-Requested-With': 'XMLHttpRequest',
                        },
                        body: {
                            id: idVal,
                            csrf_token: tokenVal,
                        },
                    });

                    if (res && res.success) {
                        const row = form.closest('tr');
                        if (row) {
                            row.remove();
                        }
                        showTaskToast(res.message || 'Da xoa cong viec.', 'success');
                    } else {
                        showTaskToast((res && res.message) || 'Khong xoa duoc cong viec.', 'error');
                        if (submitBtn) {
                            submitBtn.disabled = false;
                        }
                    }
                } catch (err) {
                    form.submit();
                }
            }
        });
    });

    // 3. Cap nhat nhanh trang thai cong viec ngay tai danh sach
    const statusForms = document.querySelectorAll('.inline-status-form');
    statusForms.forEach((form) => {
        const selectEl = form.querySelector('select[name="status"]');
        if (!selectEl) {
            return;
        }

        selectEl.addEventListener('change', async () => {
            const newStatus = selectEl.value;
            const idVal = form.querySelector('input[name="id"]')?.value || '';
            const tokenVal = form.querySelector('input[name="csrf_token"]')?.value || csrfToken;

            // Cap nhat mau badge select ngay lap tuc
            syncStatusSelectClass(selectEl, newStatus);

            try {
                const response = await fetch(form.getAttribute('action'), {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest',
                        'X-CSRF-Token': tokenVal,
                    },
                    body: JSON.stringify({
                        id: Number(idVal),
                        status: newStatus,
                        csrf_token: tokenVal,
                    }),
                });

                const data = await response.json();
                if (response.ok && data.success) {
                    if (data.counts) {
                        updateStatusCounts(data.counts);
                    }
                    showTaskToast(data.message || 'Da cap nhat trang thai.', 'success');
                } else {
                    showTaskToast((data && data.message) || 'Cap nhat trang thai that bai.', 'error');
                }
            } catch (error) {
                // Neu fetch JSON gap su co mang thi submit form truyen thong
                form.submit();
            }
        });
    });

    // 4. Tu dong loc khi doi bo loc select (giu lai tim kiem de go het chu)
    const filterForm = document.getElementById('taskFilterForm');
    if (filterForm) {
        const autoSelects = filterForm.querySelectorAll('select');
        autoSelects.forEach((sel) => {
            sel.addEventListener('change', () => {
                filterForm.submit();
            });
        });
    }
});

function syncStatusSelectClass(selectEl, status) {
    const statusClasses = ['status-pending', 'status-in_progress', 'status-completed', 'status-cancelled'];
    selectEl.classList.remove(...statusClasses);
    if (status) {
        selectEl.classList.add(`status-${status}`);
    }
}

function updateStatusCounts(counts) {
    Object.entries(counts).forEach(([key, val]) => {
        const el = document.querySelector(`[data-count-status="${key}"]`);
        if (el) {
            el.textContent = String(val);
        }
    });
}

function showTaskToast(message, type = 'info') {
    let container = document.getElementById('taskToastContainer');
    if (!container) {
        container = document.createElement('div');
        container.id = 'taskToastContainer';
        container.style.position = 'fixed';
        container.style.top = '18px';
        container.style.right = '18px';
        container.style.zIndex = '9999';
        container.style.display = 'flex';
        container.style.flexDirection = 'column';
        container.style.gap = '8px';
        document.body.appendChild(container);
    }

    const toast = document.createElement('div');
    toast.textContent = message;
    toast.style.padding = '10px 14px';
    toast.style.borderRadius = '6px';
    toast.style.fontSize = '13.5px';
    toast.style.fontWeight = '600';
    toast.style.boxShadow = '0 4px 12px rgba(0, 0, 0, 0.12)';
    toast.style.color = type === 'error' ? '#991b1b' : '#065f46';
    toast.style.backgroundColor = type === 'error' ? '#fef2f2' : '#ecfdf5';
    toast.style.border = type === 'error' ? '1px solid #fecaca' : '1px solid #a7f3d0';

    container.appendChild(toast);

    setTimeout(() => {
        toast.remove();
        if (container.childElementCount === 0) {
            container.remove();
        }
    }, 3000);
}