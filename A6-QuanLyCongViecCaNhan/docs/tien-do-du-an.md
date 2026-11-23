# Theo dõi tiến độ dự án (`A6-QuanLyCongViecCaNhan`)

* **Học phần:** Phát triển ứng dụng Web (ICT0025) – Lớp K64 ĐH CNTT A
* **Nhóm thực hiện:** Nhóm 01
* **Đề tài:** Hệ thống Quản lý Công việc Cá nhân (Personal Task Management System)
* **Người cập nhật tiến độ:** Thành viên 4 – VILASACK SONESAVANH (Sỏn Sạ Vẳn)
* **Ngày cập nhật:** 23/11/2026

---

## 1. Tiến độ tổng thể theo giai đoạn

| Giai đoạn | Nội dung chính | Phụ trách | Mốc hoàn thành | Trạng thái |
| :--- | :--- | :--- | :---: | :---: |
| Giai đoạn 1 | Phân tích yêu cầu, thiết kế ERD, chuẩn hóa 6 bảng CSDL (`quanLyCongViec.sql`), vẽ Use Case & Activity Diagram (`BTN_04`) | Cả nhóm (chính: Quàng Thị Mai Lan) | Đã hoàn thành | Hoàn thành 100% |
| Giai đoạn 2 | Xây dựng khung MVC, cấu hình ứng dụng, phân hệ Tài khoản (`AuthController`, `User`, `core/`) | TV1 – Vũ Đình Hiệu | Đang triển khai | Đang thực hiện |
| Giai đoạn 3 | Xây dựng kết nối CSDL, định tuyến (`routes/web.php`, `public/index.php`) và phân hệ Công việc (`TaskController`, `Task`) | TV2 – Quàng Thị Mai Lan | Đang triển khai | Đang thực hiện |
| Giai đoạn 4 | Xây dựng Layout chung (`header`, `sidebar`, `footer`, `style.css`) và phân hệ Dự án & Nhãn (`Project`, `Tag`) | TV3 – KHAMPHAVANH VITHAKONE | Đang triển khai | Đang thực hiện |
| Giai đoạn 5 | Xây dựng Dashboard thống kê, phân hệ Nhắc việc, AJAX/JS chung, `seed.sql`, tài liệu `storage/` và bộ kiểm thử | TV4 – VILASACK SONESAVANH | 23/11/2026 | Hoàn thành mã nguồn & tài liệu (14/14 tệp) |
| Giai đoạn 6 | Gộp nhánh GitHub, kiểm thử tích hợp toàn hệ thống trên XAMPP và hoàn thiện báo cáo nộp | Cả nhóm | Trước ngày bảo vệ | Chờ tích hợp |

---

## 2. Chi tiết tiến độ Thành viên 4 (VILASACK SONESAVANH – Sỏn Sạ Vẳn)

| STT | Đường dẫn tệp | Nhiệm vụ | Trạng thái |
| :---: | :--- | :--- | :---: |
| 1 | `app/controllers/DashboardController.php` | Xử lý thống kê công việc (KPI, ưu tiên, dự án, nhãn, API JSON) | Hoàn thành |
| 2 | `app/controllers/ReminderController.php` | Xử lý CRUD nhắc việc, CSRF, PRG và API AJAX | Hoàn thành |
| 3 | `app/models/Reminder.php` | Truy vấn dữ liệu `nhac_nho` bằng MySQLi Prepared Statements | Hoàn thành |
| 4 | `app/views/dashboard/index.php` | Giao diện tổng quan tiến độ và nhắc việc sắp tới | Hoàn thành |
| 5 | `app/views/reminders/index.php` | Giao diện danh sách, bộ lọc, tạo/sửa/xóa nhắc việc | Hoàn thành |
| 6 | `public/assets/css/dashboard.css` | CSS giao diện thống kê & nhắc việc (hỗ trợ responsive) | Hoàn thành |
| 7 | `public/assets/js/main.js` | Tương tác giao diện chung (sidebar, modal, toast, confirm) | Hoàn thành |
| 8 | `public/assets/js/ajax.js` | Tiện ích Fetch API dùng chung và xử lý AJAX Dashboard/Nhắc việc | Hoàn thành |
| 9 | `database/seed.sql` | Dữ liệu mẫu đầy đủ cho cả 6 bảng CSDL `quanly_congviec` | Hoàn thành |
| 10 | `storage/uploads/README.md` | Hướng dẫn thư mục tải tệp và quy tắc bảo mật upload | Hoàn thành |
| 11 | `storage/logs/README.md` | Hướng dẫn thư mục lưu nhật ký lỗi và bảo mật | Hoàn thành |
| 12 | `tests/test-cases.md` | Bộ 23 kịch bản kiểm thử chức năng và bảo mật OWASP | Hoàn thành |
| 13 | `tests/test-results.md` | Bảng ghi nhận kết quả kiểm thử và quy trình kiểm thử tích hợp | Hoàn thành |
| 14 | `docs/tien-do-du-an.md` | Tài liệu theo dõi tiến độ dự án | Hoàn thành |

---

## 3. Các điểm cần đồng bộ khi ghép code (Integration Checklist)

Để phần Dashboard & Nhắc việc chạy mượt ngay khi ghép với code của TV1, TV2 và TV3, nhóm cần thống nhất các điểm sau trong `routes/web.php` và `AuthController.php`:

1. **Session đăng nhập (TV1):** Lưu `$_SESSION['nguoidung_id']` (hoặc `$_SESSION['user_id']`) và `$_SESSION['hoten']` khi đăng nhập thành công.
2. **Định tuyến (`routes/web.php` – TV2):** Khai báo các route trỏ về Controller của TV4:
   * `GET  ?route=dashboard` → `DashboardController::index()`
   * `GET  ?route=dashboard/stats` → `DashboardController::statsApi()`
   * `GET  ?route=reminders` → `ReminderController::index()`
   * `POST ?route=reminders/create` → `ReminderController::create()`
   * `POST ?route=reminders/update` → `ReminderController::update()`
   * `POST ?route=reminders/status` → `ReminderController::updateStatus()`
   * `POST ?route=reminders/delete` → `ReminderController::delete()`
   * `GET  ?route=reminders/due` → `ReminderController::pollDue()`
3. **Layout chung (TV3):** Nếu `app/views/layouts/header.php` đã có thẻ `<head>`, nên thêm `<meta name="csrf-token" content="<?= htmlspecialchars($_SESSION['csrf_token'] ?? '', ENT_QUOTES, 'UTF-8') ?>">` để `ajax.js` tự động đọc token cho mọi phân hệ.
