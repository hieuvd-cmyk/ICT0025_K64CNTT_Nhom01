document.addEventListener('DOMContentLoaded', () => {
  if (window.__taskStatusBound) return;
  window.__taskStatusBound = true;

  const ajax = window.TaskFlowAjax;
  if (!ajax) return;

  document.querySelectorAll('.status-btn').forEach((btn) => {
    btn.addEventListener('click', async () => {
      if (btn.disabled) return;
      const old = btn.textContent;
      btn.disabled = true;
      try {
        const data = await ajax.postAjax({
          action: 'ajax_status',
          id: btn.dataset.id,
          csrf: btn.dataset.csrf,
        });
        btn.textContent = data.status;

        if (data.stats) {
          const totalEl = document.querySelector('[data-stat-total]');
          const doingEl = document.querySelector('[data-stat-doing]');
          const doneEl = document.querySelector('[data-stat-done]');
          if (totalEl) totalEl.textContent = data.stats.total;
          if (doingEl) doingEl.textContent = data.stats.doing;
          if (doneEl) doneEl.textContent = data.stats.done;
        }

        ajax.showToast('Đã chuyển trạng thái sang "' + data.status + '"', 'success');
      } catch (err) {
        btn.textContent = old;
        ajax.showToast(err.message || 'Không thể cập nhật trạng thái', 'error');
      } finally {
        btn.disabled = false;
      }
    });
  });
});
