document.querySelectorAll('.status-btn').forEach(btn => btn.addEventListener('click', async () => {
    const old = btn.textContent;
    btn.disabled = true;
    try {
        const body = new URLSearchParams({
            action: 'ajax_status',
            id: btn.dataset.id,
            csrf: btn.dataset.csrf
        });
        const res = await fetch('index.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
            body
        });
        const data = await res.json();
        if (!data.ok) throw new Error(data.message || 'Cập nhật thất bại');
        btn.textContent = data.status;
    } catch (err) {
        alert(err.message || 'Không thể cập nhật trạng thái');
        btn.textContent = old;
    } finally {
        btn.disabled = false;
    }
}));