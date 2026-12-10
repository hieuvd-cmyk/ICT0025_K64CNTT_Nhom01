<?php
declare(strict_types=1);

if (user() && $action === 'import_csv') {
    check_csrf();
    if (empty($_FILES['csv']['tmp_name'])) {
        flash('Hãy chọn tệp CSV.');
        go('?page=import');
    }
    $f = fopen($_FILES['csv']['tmp_name'], 'r');
    $header = fgetcsv($f);
    $expected = ['title', 'description', 'priority', 'status', 'start_date', 'due_date'];

    if ($header && isset($header[0])) {
        $header[0] = preg_replace('/^\xEF\xBB\xBF/', '', $header[0]);
        $header = array_map(fn($col) => strtolower(trim((string)$col)), $header);
    }

    if (!$header || $header !== $expected) {
        fclose($f);
        flash('CSV sai tiêu đề. Hãy tải tệp mẫu.');
        go('?page=import');
    }

    $count = 0;
    $errors = 0;
    $duplicates = 0;

    $checkDup = $pdo->prepare("SELECT id FROM tasks WHERE user_id = ? AND title = ? AND ((due_date IS NULL AND ? IS NULL) OR due_date = ?) LIMIT 1");
    $ins = $pdo->prepare("INSERT INTO tasks(user_id,title,description,priority,status,start_date,due_date) VALUES(?,?,?,?,?,?,?)");

    while (($row = fgetcsv($f)) !== false) {
        if (count($row) !== 6) { $errors++; continue; }
        [$title, $desc, $priority, $status, $start, $due] = array_map('trim', $row);
        $startVal = $start !== '' ? $start : null;
        $dueVal = $due !== '' ? $due : null;

        if ($title === '' || !in_array($priority, ['Thấp', 'Trung bình', 'Cao'], true) || !in_array($status, ['Chưa thực hiện', 'Đang thực hiện', 'Hoàn thành'], true) || ($startVal && $dueVal && $startVal > $dueVal)) {
            $errors++;
            continue;
        }

        $checkDup->execute([user()['id'], $title, $dueVal, $dueVal]);
        if ($checkDup->fetch()) {
            $duplicates++;
            continue;
        }

        try {
            $ins->execute([user()['id'], $title, $desc, $priority, $status, $startVal, $dueVal]);
            $count++;
        } catch (Throwable $ex) {
            $errors++;
        }
    }
    fclose($f);
    write_log('IMPORT_CSV', "Thành công: $count, Trùng: $duplicates, Lỗi: $errors");
    flash("Nhập CSV xong: $count dòng thành công, $duplicates dòng trùng bị bỏ qua, $errors dòng lỗi.");
    go('?page=tasks');
}

if (user() && $page === 'export') {
    $sql = "SELECT title,description,priority,status,start_date,due_date FROM tasks" . (is_admin() ? '' : ' WHERE user_id=?') . " ORDER BY id DESC";
    $st = $pdo->prepare($sql);
    $st->execute(is_admin() ? [] : [user()['id']]);
    $rows = $st->fetchAll();
    write_log('EXPORT_CSV', count($rows) . ' dòng');
    header('Content-Type: text/csv; charset=UTF-8');
    header('Content-Disposition: attachment; filename="cong_viec.csv"');
    $out = fopen('php://output', 'w');
    fwrite($out, "\xEF\xBB\xBF");
    fputcsv($out, ['title', 'description', 'priority', 'status', 'start_date', 'due_date']);
    foreach ($rows as $r) fputcsv($out, array_values($r));
    fclose($out);
    exit;
}

