</main>

<!-- Vùng hiển thị thông báo nhắc nhở nổi góc phải -->
<div id="reminderContainer" class="toast-container position-fixed bottom-0 end-0 p-3" style="z-index: 1080;"></div>

<footer class="bg-white border-top py-3 mt-auto">
    <div class="container text-center text-muted small">
        &copy; <?= date('Y') ?> Quàng Thị Mai Lan (2023A0892) — Hệ thống Quản lý Công việc Cá nhân
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<?php if (!empty($dsNhacNhoJson)): ?>
<script>
(function () {
    const tasks = <?= $dsNhacNhoJson ?>;
    const container = document.getElementById('reminderContainer');
    const shownIds = new Set();

    function formatTimeLabel(minutes) {
        if (minutes === 0) return 'Đúng giờ hạn';
        if (minutes < 60) return `Trước ${minutes} phút`;
        if (minutes === 60) return 'Trước 1 giờ';
        if (minutes === 1440) return 'Trước 1 ngày';
        return `Trước ${Math.round(minutes / 60)} giờ`;
    }

    function escapeHtml(str) {
        const div = document.createElement('div');
        div.textContent = str ?? '';
        return div.innerHTML;
    }

    function getTodayString(dateObj) {
        const y = dateObj.getFullYear();
        const m = String(dateObj.getMonth() + 1).padStart(2, '0');
        const d = String(dateObj.getDate()).padStart(2, '0');
        return `${y}-${m}-${d}`;
    }

    function shouldNotify(task, now) {
        if (Number(task.nhac_nho_bat) !== 1) return false;
        if (!task.hanhoanthanh) return false;

        const leadMs = Number(task.nhac_truoc_phut || 0) * 60 * 1000;
        const todayStr = getTodayString(now);

        if (task.kieu_lap === 'hang_ngay') {
            // Nếu hôm nay đã tích tắt thì thôi, mai mới nhắc lại
            if (task.ngay_tat_cuoi === todayStr) return false;

            // Lấy giờ:phút từ hanhoanthanh áp vào ngày hôm nay
            const timePart = task.hanhoanthanh.split(' ')[1]; // HH:MM:SS
            if (!timePart) return false;
            const [hh, mm, ss] = timePart.split(':').map(Number);
            const targetToday = new Date(now.getFullYear(), now.getMonth(), now.getDate(), hh, mm, ss || 0);
            const triggerTime = new Date(targetToday.getTime() - leadMs);

            return now >= triggerTime;
        } else {
            // Kiểu 1 lần: chỉ nhắc khi chưa hoàn thành và chưa tích tắt
            if (task.trangthai === 'Hoàn thành') return false;
            if (Number(task.da_tat_nhac) === 1) return false;

            const deadline = new Date(task.hanhoanthanh.replace(' ', 'T'));
            if (isNaN(deadline.getTime())) return false;
            const triggerTime = new Date(deadline.getTime() - leadMs);

            return now >= triggerTime;
        }
    }

    function showToast(task) {
        const isDaily = task.kieu_lap === 'hang_ngay';
        const badgeHtml = isDaily
            ? '<span class="badge bg-info text-dark ms-1">Lặp hàng ngày</span>'
            : '<span class="badge bg-warning text-dark ms-1">1 lần</span>';

        const toastEl = document.createElement('div');
        toastEl.className = 'toast show border-0 shadow-lg mb-2';
        toastEl.setAttribute('role', 'alert');
        toastEl.innerHTML = `
            <div class="toast-header bg-danger text-white">
                <i class="fa-solid fa-bell fa-shake me-2"></i>
                <strong class="me-auto">Nhắc nhở công việc</strong>
                <small>${formatTimeLabel(Number(task.nhac_truoc_phut || 0))}</small>
                <button type="button" class="btn-close btn-close-white ms-2" data-bs-dismiss="toast" aria-label="Đóng"></button>
            </div>
            <div class="toast-body bg-white">
                <div class="fw-bold mb-1">${escapeHtml(task.tieude)} ${badgeHtml}</div>
                <div class="text-muted small mb-2">
                    <i class="fa-regular fa-clock me-1"></i>Hạn: ${escapeHtml(task.hanhoanthanh)}
                </div>
                <div class="form-check border-top pt-2 mt-2">
                    <input class="form-check-input js-dismiss-reminder" type="checkbox" id="dismiss_${task.congviec_id}" data-id="${task.congviec_id}">
                    <label class="form-check-label small text-secondary" for="dismiss_${task.congviec_id}">
                        ${isDaily ? 'Tích để tắt nhắc nhở hôm nay (mai sẽ nhắc lại)' : 'Tích để tắt hẳn thông báo này'}
                    </label>
                </div>
            </div>
        `;

        const checkbox = toastEl.querySelector('.js-dismiss-reminder');
        checkbox.addEventListener('change', async function () {
            if (!this.checked) return;
            const formData = new FormData();
            formData.append('congviec_id', task.congviec_id);

            try {
                const res = await fetch('tat_thong_bao.php', { method: 'POST', body: formData });
                const data = await res.json();
                if (data.ok) {
                    if (isDaily) {
                        task.ngay_tat_cuoi = getTodayString(new Date());
                    } else {
                        task.da_tat_nhac = 1;
                    }
                    toastEl.remove();
                }
            } catch (e) {
                console.error('Lỗi tắt thông báo:', e);
            }
        });

        container.appendChild(toastEl);
    }

    function checkReminders() {
        const now = new Date();
        tasks.forEach(task => {
            if (!shownIds.has(task.congviec_id) && shouldNotify(task, now)) {
                shownIds.add(task.congviec_id);
                showToast(task);
            }
        });
    }

    // Kiểm tra ngay khi tải trang và lặp lại mỗi 30 giây
    checkReminders();
    setInterval(checkReminders, 30000);
})();
</script>
<?php endif; ?>
</body>
</html>