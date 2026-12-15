<?php
use App\Core\Helpers;
$e = static fn($v) => Helpers::e($v);
?>
<section class="card formcard">
    <h1>Nhập công việc từ CSV</h1>
    <p>CSV UTF-8 có tiêu đề: <code>title, description, priority, status, start_date, due_date</code>. Ngày theo <code>YYYY-MM-DD</code>.</p>
    <a class="btn light" href="../templates/tasks_template.csv" download>Tải tệp mẫu</a>
    <form method="post" enctype="multipart/form-data">
        <input type="hidden" name="csrf" value="<?= $e($csrf) ?>">
        <label>Chọn tệp CSV</label>
        <input type="file" name="csv" accept=".csv,text/csv" required>
        <button class="btn primary" name="action" value="import_csv">Nhập dữ liệu</button>
    </form>
</section>
