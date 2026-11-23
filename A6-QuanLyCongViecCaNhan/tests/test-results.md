# Báo cáo kết quả kiểm thử (Test Results)

* **Dự án:** `A6-QuanLyCongViecCaNhan` – Hệ thống Quản lý Công việc Cá nhân
* **Người ghi nhận:** Thành viên 4 – VILASACK SONESAVANH (Sỏn Sạ Vẳn)
* **Ngày cập nhật:** 23/11/2026
* **Trạng thái hiện tại:** Đã hoàn thiện mã nguồn và kiểm tra tĩnh phân hệ TV4; đang chờ tích hợp mã nguồn phần khung chung (`public/index.php`, `routes/web.php`, `AuthController.php`) từ TV1 và TV2 để chạy kiểm thử tích hợp trên XAMPP.

---

## 1. Bảng tổng hợp kết quả theo kịch bản (`tests/test-cases.md`)

| Mã TC | Phân hệ | Trạng thái | Ghi chú thực tế |
| :--- | :--- | :---: | :--- |
| TC-AUTH-01 | Tài khoản (TV1) | Chờ tích hợp | Chờ hoàn thiện `AuthController.php` và `User.php` |
| TC-AUTH-02 | Tài khoản (TV1) | Chờ tích hợp | Chờ hoàn thiện `AuthController.php` |
| TC-AUTH-03 | Tài khoản (TV1) | Chờ tích hợp | Chờ hoàn thiện `AuthController.php` |
| TC-AUTH-04 | Tài khoản (TV1) | Chờ tích hợp | Chờ hoàn thiện `AuthController.php` |
| TC-AUTH-05 | Tài khoản (TV1) | Chờ tích hợp | Đã cài đặt kiểm tra session ở `DashboardController` & `ReminderController` |
| TC-TASK-01 | Công việc (TV2) | Chờ tích hợp | Chờ hoàn thiện `TaskController.php` và `Task.php` |
| TC-TASK-02 | Công việc (TV2) | Chờ tích hợp | Chờ hoàn thiện `TaskController.php` |
| TC-TASK-03 | Công việc (TV2) | Chờ tích hợp | Chờ hoàn thiện `TaskController.php` |
| TC-TASK-04 | Công việc (TV2) | Chờ tích hợp | Đã xác nhận ràng buộc `ON DELETE CASCADE` trong `quanLyCongViec.sql` |
| TC-PROJ-01 | Dự án & Nhãn (TV3) | Chờ tích hợp | Chờ hoàn thiện `ProjectController.php` |
| TC-PROJ-02 | Dự án & Nhãn (TV3) | Chờ tích hợp | Đã xác nhận ràng buộc `ON DELETE SET NULL` trong `quanLyCongViec.sql` |
| TC-TAG-01 | Dự án & Nhãn (TV3) | Chờ tích hợp | Đã xác nhận ràng buộc `UNIQUE (nguoidung_id, tennhan)` trong CSDL |
| TC-DASH-01 | Dashboard (TV4) | Đã kiểm tra mã | Đã đối chiếu công thức SQL với dữ liệu `seed.sql` (chờ chạy thực tế trên XAMPP) |
| TC-DASH-02 | Dashboard (TV4) | Đã kiểm tra mã | Đã kiểm tra cú pháp `ajax.js` và endpoint `DashboardController::statsApi()` |
| TC-REM-01 | Nhắc việc (TV4) | Đã kiểm tra mã | Đã kiểm tra validate thời gian và Prepared Statement trong `Reminder::create()` |
| TC-REM-02 | Nhắc việc (TV4) | Đã kiểm tra mã | Đã cài đặt `isTaskOwnedByUser()` kiểm tra quyền sở hữu `congviec.nguoidung_id` |
| TC-REM-03 | Nhắc việc (TV4) | Đã kiểm tra mã | Đã kiểm tra `ReminderController::updateStatus()` và xử lý DOM trong `ajax.js` |
| TC-REM-04 | Nhắc việc (TV4) | Đã kiểm tra mã | Đã kiểm tra Modal chỉnh sửa trong `main.js` và `ReminderController::update()` |
| TC-REM-05 | Nhắc việc (TV4) | Đã kiểm tra mã | Đã kiểm tra xóa qua AJAX và kiểm tra chủ sở hữu bằng `DELETE ... INNER JOIN` |
| TC-REM-06 | Nhắc việc (TV4) | Đã kiểm tra mã | Đã kiểm tra lọc trạng thái allow-list và từ khóa `LIKE ?` |
| TC-SEC-01 | Bảo mật | Đã kiểm tra mã | 100% truy vấn ở TV4 dùng MySQLi Prepared Statements |
| TC-SEC-02 | Bảo mật | Đã kiểm tra mã | 100% dữ liệu hiển thị ở view TV4 dùng `htmlspecialchars(..., ENT_QUOTES, 'UTF-8')` |
| TC-SEC-03 | Bảo mật | Đã kiểm tra mã | Đã kiểm tra CSRF token cho cả form POST và header `X-CSRF-Token` của AJAX |

---

## 2. Hướng dẫn cập nhật kết quả sau khi ghép nhánh trên XAMPP

Sau khi TV1, TV2 và TV3 đẩy mã nguồn lên GitHub:
1. Import `quanLyCongViec.sql` và `database/seed.sql` vào phpMyAdmin.
2. Đăng nhập bằng tài khoản mẫu (`hieu.vd@utb.edu.vn` / `password`) và chạy tuần tự từng mã `TC-*`.
3. Cập nhật cột **Trạng thái** thành `Đạt (Pass)` hoặc `Không đạt (Fail)` kèm mô tả lỗi (nếu có) để nhóm trưởng tổng hợp trước khi nộp bài.
