# TÌM HIỂU VỀ `require` VÀ `require_once` TRONG PHP

**Môn học:** Lập trình ứng dụng Web (261_ICT0025_01)

**Nhóm thực hiện:** Nhóm 01 – K64 ĐH CNTT A

**Bài tập:** BTN_08 

## 1. Khái niệm & Cú pháp

`require` là câu lệnh trong PHP dùng để nhúng toàn bộ nội dung của một tệp khác vào vị trí gọi lệnh tại thời điểm chạy (tương tự `include`). Tuy nhiên, `require` mang tính **bắt buộc**, thường dùng cho các thành phần lõi mà nếu thiếu chúng, ứng dụng không thể hoạt động đúng.

```php
<?php
require 'db.php';

// Khuyến nghị dùng kèm __DIR__ để đường dẫn luôn chính xác
require __DIR__ . '/db.php';
?>
```

## 2. Cách xử lý lỗi

Khi không tìm thấy tệp hoặc sai đường dẫn, PHP sẽ phát ra lỗi nghiêm trọng **`Fatal Error`** (`Fatal error: Uncaught Error: Failed opening required ...`) và **dừng ngay lập tức** toàn bộ chương trình.

Cơ chế này giúp bảo vệ hệ thống: tránh việc trang web vẫn cố chạy tiếp các truy vấn SQL hoặc xử lý logic khi kết nối CSDL hay tệp cấu hình lõi đang bị lỗi.

## 3. So sánh `require` và `require_once`

| Tiêu chí | `require` | `require_once` |
| :--- | :--- | :--- |
| **Số lần nạp tệp** | Nạp lại mỗi lần câu lệnh được gọi. | Chỉ nạp **duy nhất 1 lần** (tự bỏ qua nếu đã nạp). |
| **Lỗi thiếu tệp** | Báo `Fatal Error`, dừng chương trình ngay. | Báo `Fatal Error`, dừng chương trình ngay. |
| **Khi nào dùng?** | Dùng khi cần nạp tệp bắt buộc và chắc chắn không bị gọi lặp lại. | Dùng cho tệp kết nối CSDL (`db.php`), tệp cấu hình, hoặc tệp chứa hàm/lớp để tránh lỗi `Cannot redeclare...` khi nhiều tệp gọi chéo nhau. |

## 4. Ví dụ minh họa: Tách tệp kết nối CSDL (`db.php`)

Thay vì viết lại đoạn mã kết nối MySQL ở mọi trang chức năng, ta tách riêng ra tệp `db.php` rồi nạp vào bằng `require_once`:

**`db.php`**
```php
<?php
$conn = new mysqli("localhost", "root", "", "quan_ly_db");

if ($conn->connect_error) {
    die("Kết nối CSDL thất bại: " . $conn->connect_error);
}
$conn->set_charset("utf8mb4");
?>
```

**`index.php`**
```php
<?php
// Nạp kết nối CSDL (bắt buộc phải có -> dùng require_once)
require_once __DIR__ . '/db.php';

// Biến $conn từ db.php có thể dùng trực tiếp ở đây
$result = $conn->query("SELECT * FROM sinhvien");
echo "Kết nối và truy vấn thành công!";
?>
```