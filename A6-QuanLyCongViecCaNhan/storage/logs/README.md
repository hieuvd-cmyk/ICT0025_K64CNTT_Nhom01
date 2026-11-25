# Hướng dẫn thư mục lưu nhật ký hệ thống (`storage/logs/`)

Thư mục này dùng để ghi lại nhật ký lỗi ứng dụng, lỗi kết nối cơ sở dữ liệu và các sự kiện bảo mật (đăng nhập thất bại, lỗi CSRF) nhằm phục vụ gỡ lỗi mà **không** hiển thị thông tin nhạy cảm trực tiếp ra trình duyệt người dùng.

## 1. Quy ước tên tệp nhật ký

| Tên tệp | Mục đích |
| :--- | :--- |
| `app.log` | Nhật ký lỗi chung của ứng dụng PHP (Exception, RuntimeError) |
| `db-error.log` | Nhật ký lỗi kết nối hoặc thực thi truy vấn MySQLi |
| `security.log` | Ghi nhận đăng nhập sai nhiều lần, token CSRF không hợp lệ, truy cập trái phép |

## 2. Định dạng dòng nhật ký chuẩn

```text
[YYYY-MM-DD HH:MM:SS] [LEVEL] [MODULE] Nội dung thông báo | user_id=<id> | ip=<ip>
```

Ví dụ:
```text
[2026-11-23 15:30:12] [ERROR] [ReminderController] Khong the ket noi CSDL | user_id=3 | ip=127.0.0.1
```

## 3. Cách ghi log trong PHP

```php
$logFile = dirname(__DIR__, 2) . '/storage/logs/app.log';
$line = sprintf("[%s] [ERROR] %s\n", date('Y-m-d H:i:s'), $message);
file_put_contents($logFile, $line, FILE_APPEND | LOCK_EX);
```

## 4. Lưu ý bảo mật & Git

* **Không bao giờ ghi mật khẩu, session ID, hoặc thông tin nhạy cảm** vào tệp nhật ký.
* Không đưa các tệp `*.log` lên repository GitHub (chỉ giữ lại tệp `README.md`).
* Định kỳ dọn dẹp hoặc xoay vòng log khi kích thước tệp vượt quá 10 MB.
