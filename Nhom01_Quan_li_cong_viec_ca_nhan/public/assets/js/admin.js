// Hộp xác nhận cho các biểu mẫu quản trị. Nội dung nằm trong thuộc tính data-confirm
// (đã escape HTML ở phía máy chủ) nên không bao giờ được chèn vào mã JavaScript.
document.addEventListener('submit', function (event) {
    var form = event.target;
    if (form && form.dataset && form.dataset.confirm && !window.confirm(form.dataset.confirm)) {
        event.preventDefault();
    }
}, true);

// Đóng menu "Khác" khi bấm ra ngoài.
document.addEventListener('click', function (event) {
    document.querySelectorAll('details.admin-more[open]').forEach(function (d) {
        if (!d.contains(event.target)) { d.removeAttribute('open'); }
    });
});
