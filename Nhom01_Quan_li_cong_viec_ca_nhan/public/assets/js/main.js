
document.addEventListener('DOMContentLoaded', () => {
  // 1. Đóng thông báo flash thủ công hoặc tự ẩn sau 4.5 giây
  const notice = document.querySelector('.notice');
  if (notice) {
    const closeBtn = notice.querySelector('.notice-close');
    const dismiss = () => {
      notice.style.transition = 'opacity 0.25s ease';
      notice.style.opacity = '0';
      setTimeout(() => notice.remove(), 260);
    };
    if (closeBtn) closeBtn.addEventListener('click', dismiss);
    setTimeout(dismiss, 4500);
  }

  // 2. Kiểm tra ngày bắt đầu <= ngày kết thúc trên form công việc
  document.querySelectorAll('form[data-validate-dates]').forEach((form) => {
    form.addEventListener('submit', (e) => {
      const startInput = form.querySelector('input[name="start_date"]');
      const dueInput = form.querySelector('input[name="due_date"]');
      if (startInput && dueInput && startInput.value && dueInput.value && startInput.value > dueInput.value) {
        e.preventDefault();
        if (window.TaskFlowAjax && window.TaskFlowAjax.showToast) {
          window.TaskFlowAjax.showToast('Ngày kết thúc không được nhỏ hơn ngày bắt đầu.', 'error');
        } else {
          alert('Ngày kết thúc không được nhỏ hơn ngày bắt đầu.');
        }
        dueInput.focus();
      }
    });
  });
});
