# TÌM HIỂU VỀ `include` VÀ `include_once` TRONG PHP

**Môn học:** Lập trình ứng dụng Web (261_ICT0025_01)  
**Nhóm thực hiện:** Nhóm 01 – K64 ĐH CNTT A  
**Bài tập:** BTN_08 

---

## 1. Khái niệm & Cú pháp

`include` là câu lệnh trong PHP dùng để chèn toàn bộ nội dung của một tệp khác vào đúng vị trí gọi lệnh tại thời điểm chạy (tương tự cơ chế "copy-paste" tự động).

* **Kế thừa phạm vi biến (Scope):** Tệp được nhúng dùng chung phạm vi biến tại dòng gọi lệnh. Các biến khai báo phía trên lệnh `include` có thể dùng trực tiếp bên trong tệp con và ngược lại.

```php
<?php
include 'Header.php';

// Khuyến nghị dùng kèm __DIR__ để đường dẫn luôn chính xác
include __DIR__ . '/Header.php';
?>
```

---

## 2. Cách xử lý lỗi

Khi không tìm thấy tệp hoặc sai đường dẫn, PHP chỉ phát ra cảnh báo **`Warning`** và **vẫn tiếp tục chạy** các đoạn mã phía sau.

Nhờ tính linh hoạt này, `include` phù hợp với các thành phần tùy chọn hoặc giao diện phụ (banner, sidebar, footer) — nếu thiếu tệp phụ, nội dung chính của trang vẫn hiển thị bình thường.

---

## 3. So sánh `include` và `include_once`

| Tiêu chí | `include` | `include_once` |
| :--- | :--- | :--- |
| **Số lần nạp tệp** | Nạp lại mỗi lần gọi lệnh. | Chỉ nạp **duy nhất 1 lần** (tự bỏ qua nếu đã nạp). |
| **Lỗi thiếu tệp** | Báo `Warning`, chạy tiếp. | Báo `Warning`, chạy tiếp. |
| **Khi nào dùng?** | Khối HTML cần lặp nhiều lần (ví dụ: thẻ sản phẩm trong vòng lặp). | Thành phần chỉ xuất hiện 1 lần (`Header`, `Sidebar`, `Footer`) hoặc tệp chứa hàm/lớp để tránh lỗi nạp trùng. |

---

## 4. Ví dụ minh họa: Tách giao diện (UI) dùng chung

Tách khung giao diện thành 3 module độc lập (`Header.php`, `Sidebar.php`, `Footer.php`) rồi ghép vào `index.php` bằng `include_once`:

**`Header.php`**
```php
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title><?= htmlspecialchars($page_title ?? 'Trang chủ') ?></title>
</head>
<body>
    <header><h2>Website Demo</h2></header>
    <div style="display: flex;">
```

**`Sidebar.php`**
```php
<aside style="width: 200px;">
    <ul>
        <li><a href="index.php">Trang chủ</a></li>
        <li><a href="gioi_thieu.php">Giới thiệu</a></li>
    </ul>
</aside>
```

**`Footer.php`**
```php
    </div>
    <footer><p>&copy; 2026 - Nhóm 01</p></footer>
</body>
</html>
```

**`index.php`**
```php
<?php
$page_title = "Trang chủ"; // Biến được Header.php kế thừa
include_once __DIR__ . '/Header.php';
?>

<main style="flex: 1; padding: 20px;">
    <h3>Nội dung chính của trang</h3>
</main>

<?php
include_once __DIR__ . '/Sidebar.php';
include_once __DIR__ . '/Footer.php';
?>
```