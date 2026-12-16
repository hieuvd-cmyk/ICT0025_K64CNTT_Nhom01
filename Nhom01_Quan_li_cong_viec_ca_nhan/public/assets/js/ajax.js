(function () {
  function getToastContainer() {
    let container = document.getElementById('toast-container');
    if (!container) {
      container = document.createElement('div');
      container.id = 'toast-container';
      document.body.appendChild(container);
    }
    return container;
  }

  function showToast(message, type) {
    const container = getToastContainer();
    const toast = document.createElement('div');
    toast.className = 'toast ' + (type || 'info');
    toast.textContent = message;
    container.appendChild(toast);
    setTimeout(() => {
      toast.style.opacity = '0';
      setTimeout(() => toast.remove(), 300);
    }, 4500);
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
          const row = btn.closest('[data-reminder-row]');
          const badge = row ? row.querySelector('[data-reminder-badge]') : null;
          if (badge) {
            badge.textContent = data.status;
            badge.className = 'pill ' + (data.status === 'Đã nhắc' ? 'low' : (data.status === 'Đã hủy' ? 'muted-pill' : ''));
            showToast('Đã chuyển nhắc nhở sang "' + data.status + '"', 'success');
            row.querySelectorAll('.reminder-status-btn').forEach((b) => b.remove());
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

  async function checkDueReminders() {
    const meta = document.querySelector('meta[name="csrf-token"]');
    const fallback = document.querySelector('[data-csrf], input[name="csrf"]');
    const csrf = meta ? meta.content : (fallback ? (fallback.dataset.csrf || fallback.value) : '');
    if (!csrf) return;

    try {
      const data = await postAjax({
        action: 'ajax_due_notify',
        csrf,
      });
      if (Array.isArray(data.sent)) {
        data.sent.forEach((item) => {
          showToast('📧 Đã gửi nhắc nhở "' + item.title + '" về ' + item.email, 'success');
          const btn = document.querySelector('.reminder-status-btn[data-id="' + item.id + '"]');
          if (btn) {
            const row = btn.closest('[data-reminder-row]');
            const badge = row ? row.querySelector('[data-reminder-badge]') : null;
            if (badge) {
              badge.textContent = 'Đã nhắc';
              badge.className = 'pill low';
              row.querySelectorAll('.reminder-status-btn').forEach((b) => b.remove());
            } else if (row) {
              row.remove();
            }
          }
        });
      }
    } catch (_) {
      // Bỏ qua khi đang ở trang đăng nhập/đăng ký
    }
  }

  window.TaskFlowAjax = { postAjax, showToast };
  document.addEventListener('DOMContentLoaded', () => {
    bindReminderButtons();
    checkDueReminders();
    setInterval(checkDueReminders, 20000);
  });
})();
