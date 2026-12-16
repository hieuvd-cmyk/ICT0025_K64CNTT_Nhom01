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

  // Tự động kiểm tra và bật thông báo khi tới giờ nhắc nhở
  function checkDueReminders() {
    const now = Date.now();
    document.querySelectorAll('.reminder-status-btn').forEach((btn) => {
      const id = btn.dataset.id;
      const card = btn.parentElement;
      if (!id || !card || sessionStorage.getItem('notified_rem_' + id)) return;

      const text = card.textContent || '';
      const match = text.match(/(\d{2})\/(\d{2})\/(\d{4})\s+(\d{2}):(\d{2})/);
      if (!match) return;

      const targetTime = new Date(
        Number(match[3]),
        Number(match[2]) - 1,
        Number(match[1]),
        Number(match[4]),
        Number(match[5]),
        0
      ).getTime();

      if (now >= targetTime) {
        sessionStorage.setItem('notified_rem_' + id, '1');
        const titleEl = card.querySelector('strong, b, h3, h4, div');
        const title = titleEl ? titleEl.textContent.trim() : 'Công việc sắp đến hạn';
        showToast('⏰ Đến giờ nhắc nhở: ' + title + ' (' + match[4] + ':' + match[5] + ')', 'warning');

        // Đổi nhãn "Lúc: ..." sang màu đỏ "Đã đến giờ: ..." ngay trên giao diện
        card.querySelectorAll('div, span, small, p').forEach((el) => {
          if (el.children.length === 0 && el.textContent.includes('Lúc:')) {
            el.textContent = el.textContent.replace('Lúc:', 'Đã đến giờ:');
            el.style.color = '#dc2626';
            el.style.fontWeight = '600';
          }
        });
      }
    });
  }

  window.TaskFlowAjax = { postAjax, showToast };
  document.addEventListener('DOMContentLoaded', () => {
    bindReminderButtons();
    checkDueReminders();
    setInterval(checkDueReminders, 10000);
  });
})();