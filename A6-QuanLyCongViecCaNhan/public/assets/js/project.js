/* project.js - xử lý tương tác trang Dự án và Nhãn */
(function () {
    'use strict';

    /* 1. Lọc danh sách dự án theo tên (không cần tải lại trang) */
    var filter = document.getElementById('project-filter');
    var rows = document.querySelectorAll('#project-list .project-row');
    if (filter && rows.length) {
        var countEl = document.getElementById('project-count');
        var emptyEl = document.getElementById('project-empty');
        filter.addEventListener('input', function () {
            var keyword = filter.value.trim().toLowerCase();
            var shown = 0;
            rows.forEach(function (row) {
                var match = row.getAttribute('data-name').indexOf(keyword) !== -1;
                row.hidden = !match;
                if (match) { shown++; }
            });
            if (countEl) { countEl.textContent = shown + ' dự án'; }
            if (emptyEl) { emptyEl.hidden = shown !== 0; }
        });
    }

    /* 2. Chọn màu nhanh từ các ô màu gợi ý */
    document.querySelectorAll('.color-field').forEach(function (box) {
        var input = box.querySelector('input[type="color"]');
        var swatches = box.querySelectorAll('.swatch');
        function mark() {
            swatches.forEach(function (s) {
                s.classList.toggle('is-selected', s.getAttribute('data-color') === input.value.toLowerCase());
            });
        }
        swatches.forEach(function (s) {
            s.addEventListener('click', function () {
                input.value = s.getAttribute('data-color');
                mark();
            });
        });
        input.addEventListener('input', mark);
        mark();
    });

    /* 3. Đếm ký tự ô mô tả */
    document.querySelectorAll('textarea[data-counter]').forEach(function (area) {
        var out = document.getElementById(area.getAttribute('data-counter'));
        function update() { if (out) { out.textContent = area.value.length; } }
        area.addEventListener('input', update);
        update();
    });

    /* 4. Kiểm tra dữ liệu phía trình duyệt: tên không được để trống */
    document.querySelectorAll('form[data-validate]').forEach(function (form) {
        form.addEventListener('submit', function (event) {
            var name = form.querySelector('input[name="name"]');
            if (!name) { return; }
            var field = name.closest('.field');
            var error = field && field.querySelector('.field-error');
            if (name.value.trim() === '') {
                event.preventDefault();
                if (field) { field.classList.add('has-error'); }
                if (error) { error.textContent = 'Tên không được để trống.'; }
                name.focus();
            }
        });
    });

    /* 5. Hộp thoại xác nhận xóa dùng chung (nút có thuộc tính data-confirm) */
    var confirmDialog = document.getElementById('confirm-dialog');
    if (confirmDialog && typeof confirmDialog.showModal === 'function') {
        var confirmForm = document.getElementById('confirm-form');
        document.querySelectorAll('[data-confirm]').forEach(function (btn) {
            btn.addEventListener('click', function () {
                confirmForm.setAttribute('action', btn.getAttribute('data-action'));
                document.getElementById('confirm-title').textContent = btn.getAttribute('data-title') || 'Xóa mục này?';
                document.getElementById('confirm-text').textContent = btn.getAttribute('data-text') || '';
                confirmDialog.showModal();
            });
        });
    } else {
        /* Trình duyệt cũ không có <dialog>: dùng confirm() mặc định */
        document.querySelectorAll('[data-confirm]').forEach(function (btn) {
            btn.addEventListener('click', function () {
                if (window.confirm(btn.getAttribute('data-text') || 'Bạn chắc chắn muốn xóa?')) {
                    var f = document.createElement('form');
                    f.method = 'post';
                    f.action = btn.getAttribute('data-action');
                    document.body.appendChild(f);
                    f.submit();
                }
            });
        });
    }

    /* 6. Hộp thoại sửa nhãn */
    var tagDialog = document.getElementById('tag-dialog');
    if (tagDialog && typeof tagDialog.showModal === 'function') {
        var tagForm = document.getElementById('tag-edit-form');
        document.querySelectorAll('[data-edit-tag]').forEach(function (btn) {
            btn.addEventListener('click', function () {
                tagForm.setAttribute('action', btn.getAttribute('data-action'));
                document.getElementById('tag-edit-name').value = btn.getAttribute('data-name');
                document.getElementById('tag-edit-color').value = btn.getAttribute('data-color');
                var field = tagForm.querySelector('.field');
                field.classList.remove('has-error');
                field.querySelector('.field-error').textContent = '';
                tagDialog.showModal();
                document.getElementById('tag-edit-name').focus();
            });
        });
    }

    /* Đóng hộp thoại bằng nút "Hủy" / "Giữ lại" hoặc bấm ra ngoài */
    document.querySelectorAll('dialog').forEach(function (dlg) {
        dlg.addEventListener('click', function (event) {
            if (event.target === dlg || event.target.hasAttribute('data-close-dialog')) {
                dlg.close();
            }
        });
    });
})();
