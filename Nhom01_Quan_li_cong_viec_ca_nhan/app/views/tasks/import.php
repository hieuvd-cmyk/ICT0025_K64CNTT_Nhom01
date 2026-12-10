<?php

if ($page === 'import') {
    layout_start('Nhập CSV', $flash); ?>
    <section class="card formcard">
        <h1>Nhập công việc từ CSV</h1>
        <p>CSV UTF-8 có tiêu đề: title, description, priority, status, start_date, due_date. Ngày theo YYYY-MM-DD.</p>
        <a class="btn light" href="../templates/tasks_template.csv" download>Tải tệp mẫu</a>
        <form method="post" enctype="multipart/form-data">
            <input type="hidden" name="csrf" value="<?= e(csrf()) ?>">
            <label>Chọn tệp CSV</label>
            <input type="file" name="csv" accept=".csv,text/csv" required>
            <button class="btn primary" name="action" value="import_csv">Nhập dữ liệu</button>
        </form>
    </section>
    <?php layout_end(); exit;
}

