<?php
function a6_module_unavailable(string $title, string $flash): void {
    layout_start($title, $flash);
    ?>
    <section class="a6-empty-state card">
        <div class="a6-empty-icon">!</div>
        <p class="a6-eyebrow">A6 · SYSTEM INTEGRATION</p>
        <h1>Chưa sẵn sàng dữ liệu A6</h1>
        <p class="muted">Ứng dụng hiện vẫn giữ hệ thống đăng nhập và công việc cũ. Để sử dụng các mô-đun Dự án/Nhãn, cần import schema A6 vào đúng database <strong>quanly_congviec</strong>.</p>
        <ol class="a6-steps">
            <li>Mở phpMyAdmin và chọn database <code>quanly_congviec</code>.</li>
            <li>Chọn Import và import file <code>database/a6_schema.sql</code> (bản sao schema A6 nhóm đã thống nhất).</li>
            <li>Kiểm tra có các bảng <code>nguoidung</code>, <code>duan</code>, <code>nhan</code>, <code>congviec</code>, <code>congviec_nhan</code>.</li>
        </ol>
        <p class="a6-small-note">Không xóa các bảng cũ <code>roles</code>, <code>users</code>, <code>tasks</code>; các bảng này vẫn đang được dùng bởi những mô-đun hiện tại.</p>
    </section>
    <?php
    layout_end();
}
