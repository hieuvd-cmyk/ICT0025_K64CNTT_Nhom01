
(function () {
  function showToast(message, type) {
    const container = document.getElementById('toast-container');
    if (!container) return;
    const toast = document.createElement('div');
    toast.className = 'toast ' + (type || 'info');
    toast.textContent = message;
    container.appendChild(toast);
    setTimeout(() => {
      toast.style.opacity = '0';
      setTimeout(() => toast.remove(), 260);
    }, 2800);
  }

  async function postAjax(payload) {
    const body = new URLSearchParams(payload);
    const res = await fetch('index.php', {
      method: 'POST',
      headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
      body,
    });
    const data = await res.json();
    if (!res.ok || !data.ok) {
      throw new Error(data.message || 'Thao tác thất bại');
    }
    return data;
  }

  function updateNavReminderCount(count) {
    const badge = document.querySelector('[data-reminder-count]');
    if (!badge) return;
    const n = Number(count) || 0;
    badge.textContent = String(n);
    badge.classList.toggle('hidden', n <= 0);
  }

  function bindReminderButtons() {
    document.querySelectorAll('.reminder-status-btn').forEach((btn) => {
      btn.addEventListener('click', async () => {
        const id = btn.dataset.id;
        const nextStatus = btn.dataset.status || 'Đã nhắc';
        const csrf = btn.dataset.csrf;
        btn.disabled = true;
        try {
          const data = await postAjax({
            action: 'ajax_reminder_status',
            id,
            status: nextStatus,
            csrf,
          });
          updateNavReminderCount(data.pending_count);
          const row = btn.closest('[data-reminder-row]');
          const badge = row ? row.querySelector('[data-reminder-badge]') : null;
          if (badge) {
            badge.textContent = data.status;
            badge.className = 'pill ' + (data.status === 'Đã nhắc' ? 'low' : (data.status === 'Đã hủy' ? 'muted-pill' : ''));
            showToast('Đã chuyển nhắc nhở sang "' + data.status + '"', 'success');
            setTimeout(() => window.location.reload(), 450);
          } else if (row) {
            row.remove();
            showToast('Đã đánh dấu nhắc nhở: ' + data.status, 'success');
          }
        } catch (err) {
          showToast(err.message || 'Không thể cập nhật nhắc nhở', 'error');
        } finally {
          btn.disabled = false;
        }
      });
    });
  }

  window.TaskFlowAjax = { postAjax, showToast, updateNavReminderCount };
  document.addEventListener('DOMContentLoaded', bindReminderButtons);
})();
