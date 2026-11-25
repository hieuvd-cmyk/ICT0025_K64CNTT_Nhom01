# Kịch bản kiểm thử chức năng (Test Cases)

* **Dự án:** `A6-QuanLyCongViecCaNhan` – Hệ thống Quản lý Công việc Cá nhân
* **Nhóm thực hiện:** Nhóm 01 – Lớp K64 ĐH CNTT A
* **Người xây dựng:** Thành viên 4 – VILASACK SONESAVANH (Sỏn Sạ Vẳn)
* **Môi trường kiểm thử:** XAMPP (Apache + PHP 8.1+ + MySQL/MariaDB), dữ liệu mẫu từ `database/seed.sql`

---

## 1. Phân hệ Tài khoản & Xác thực (TV1: Vũ Đình Hiệu)

| Mã TC | Tên kịch bản | Bước thực hiện | Dữ liệu đầu vào | Kết quả mong đợi |
| :--- | :--- | :--- | :--- | :--- |
| TC-AUTH-01 | Đăng ký tài khoản hợp lệ | Mở trang Đăng ký → nhập thông tin → bấm Đăng ký | Họ tên, email chưa tồn tại, mật khẩu ≥ 6 ký tự | Tạo bản ghi mới trong `nguoidung` với mật khẩu đã `password_hash`, chuyển hướng đăng nhập thành công. |
| TC-AUTH-02 | Đăng ký trùng email | Nhập email đã tồn tại trong `nguoidung` | `hieu.vd@utb.edu.vn` | Hiển thị lỗi "Email đã tồn tại", không tạo bản ghi trùng. |
| TC-AUTH-03 | Đăng nhập thành công | Nhập đúng email và mật khẩu | `hieu.vd@utb.edu.vn` / `password` | Khởi tạo session, gọi `session_regenerate_id(true)`, chuyển tới Dashboard. |
| TC-AUTH-04 | Đăng nhập sai mật khẩu | Nhập đúng email, sai mật khẩu | `hieu.vd@utb.edu.vn` / `sai123` | Báo lỗi chung "Sai email hoặc mật khẩu", không tạo session. |
| TC-AUTH-05 | Bảo vệ trang yêu cầu đăng nhập | Chưa đăng nhập, truy cập trực tiếp `?route=dashboard` | Không có session | Tự động chuyển hướng về trang đăng nhập (`?route=login`). |

## 2. Phân hệ Quản lý Công việc (TV2: Quàng Thị Mai Lan)

| Mã TC | Tên kịch bản | Bước thực hiện | Dữ liệu đầu vào | Kết quả mong đợi |
| :--- | :--- | :--- | :--- | :--- |
| TC-TASK-01 | Thêm công việc mới hợp lệ | Mở form Thêm công việc → nhập đủ thông tin → Lưu | Tiêu đề, dự án, mức ưu tiên `Cao`, trạng thái `Chưa làm`, hạn hoàn thành | Thêm mới vào bảng `congviec`, hiển thị thông báo thành công (PRG). |
| TC-TASK-02 | Thêm công việc không thuộc dự án | Để trống trường Dự án (`duan_id = NULL`) → Lưu | Tiêu đề hợp lệ, `duan_id = NULL` | Lưu thành công vì CSDL cho phép `duan_id NULL`. |
| TC-TASK-03 | Sửa trạng thái công việc | Mở công việc → đổi trạng thái sang `Hoàn thành` → Lưu | `congviec_id = 3`, `trangthai = 'Hoàn thành'` | Cập nhật đúng bản ghi, tỷ lệ hoàn thành trên Dashboard tăng tương ứng. |
| TC-TASK-04 | Xóa công việc có nhắc việc | Xóa công việc đang có bản ghi liên kết trong `nhac_nho` | `congviec_id` hợp lệ | Xóa công việc và tự động xóa bản ghi con ở `nhac_nho`, `congviec_nhan` (`ON DELETE CASCADE`). |

## 3. Phân hệ Quản lý Dự án & Nhãn (TV3: KHAMPHAVANH VITHAKONE)

| Mã TC | Tên kịch bản | Bước thực hiện | Dữ liệu đầu vào | Kết quả mong đợi |
| :--- | :--- | :--- | :--- | :--- |
| TC-PROJ-01 | Tạo dự án mới | Nhập tên dự án và mô tả → Lưu | `tenduan = "Đồ án kỳ II"` | Thêm mới vào bảng `duan` gắn đúng `nguoidung_id`. |
| TC-PROJ-02 | Xóa dự án có công việc | Xóa một dự án đang chứa công việc | `duan_id = 3` | Xóa dự án; các công việc thuộc dự án đó chuyển `duan_id = NULL` (`ON DELETE SET NULL`), không bị mất công việc. |
| TC-TAG-01 | Tạo nhãn trùng tên cùng người dùng | Tạo nhãn có `tennhan` đã tồn tại của chính mình | `tennhan = "Học tập"` | Hệ thống bắt lỗi trùng nhãn (`UNIQUE (nguoidung_id, tennhan)`) và thông báo rõ ràng. |

## 4. Phân hệ Dashboard & Nhắc việc (TV4: VILASACK SONESAVANH)

| Mã TC | Tên kịch bản | Bước thực hiện | Dữ liệu đầu vào | Kết quả mong đợi |
| :--- | :--- | :--- | :--- | :--- |
| TC-DASH-01 | Hiển thị số liệu KPI chính xác | Đăng nhập User 1 → vào `?route=dashboard` | Dữ liệu `seed.sql` của User 1 (8 việc: 3 hoàn thành, 3 đang làm, 2 chưa làm, 1 quá hạn) | KPI hiển thị đúng: Tổng = 8, Hoàn thành = 3 (37.5%), Đang làm = 3, Quá hạn = 1. |
| TC-DASH-02 | Làm mới thống kê bằng AJAX | Bấm nút **Làm mới thống kê** trên Dashboard | `GET ?route=dashboard/stats` | Trả về HTTP 200 JSON hợp lệ, cập nhật số liệu KPI và hiện Toast thành công mà không tải lại trang. |
| TC-REM-01 | Tạo nhắc việc mới hợp lệ | Vào `?route=reminders` → chọn công việc & thời gian → Lưu | `congviec_id = 3`, `thoigian_nhac` hợp lệ | Bản ghi mới lưu vào `nhac_nho` với trạng thái `Chưa nhắc`, hiển thị ngay trong danh sách. |
| TC-REM-02 | Tạo nhắc việc với công việc của người khác | Giả mạo `congviec_id` thuộc User 2 khi đang đăng nhập User 1 | `congviec_id = 9` | Máy chủ từ chối (HTTP 403 / flash error), không lưu vào CSDL. |
| TC-REM-03 | Đổi trạng thái nhắc việc qua AJAX | Bấm nút **Đã nhắc** hoặc **Hủy** trên một dòng nhắc việc | `POST ?route=reminders/status` | Cập nhật `nhac_nho.trangthai` trong CSDL, đổi nhãn trạng thái và bộ đếm ngay trên giao diện. |
| TC-REM-04 | Sửa nhắc việc qua Modal | Bấm **Sửa** → đổi thời gian/trạng thái → Lưu | `nhacnho_id` hợp lệ, thời gian mới | Cập nhật thành công vào CSDL, hiển thị thông báo thành công. |
| TC-REM-05 | Xóa nhắc việc qua AJAX | Bấm **Xóa** → xác nhận hộp thoại | `POST ?route=reminders/delete` | Xóa bản ghi khỏi `nhac_nho`, dòng biến mất khỏi bảng và bộ đếm giảm đi 1. |
| TC-REM-06 | Lọc & tìm kiếm nhắc việc | Chọn lọc `Chưa nhắc` và nhập từ khóa tìm kiếm | `trangthai = 'Chưa nhắc'`, `q = 'SQL'` | Chỉ hiển thị các nhắc việc khớp đồng thời trạng thái và từ khóa. |

## 5. Kiểm thử Bảo mật (OWASP cơ bản)

| Mã TC | Tên kịch bản | Bước thực hiện | Dữ liệu đầu vào | Kết quả mong đợi |
| :--- | :--- | :--- | :--- | :--- |
| TC-SEC-01 | Chống SQL Injection | Nhập chuỗi SQLi vào ô tìm kiếm nhắc việc / đăng nhập | `' OR '1'='1` | Không lỗi SQL, không lộ dữ liệu người khác nhờ Prepared Statements. |
| TC-SEC-02 | Chống XSS | Tạo công việc có tiêu đề chứa thẻ script và xem trên Dashboard/Nhắc việc | `<script>alert(1)</script>` | Hiển thị nguyên văn chuỗi văn bản, trình duyệt không thực thi script nhờ `htmlspecialchars()`. |
| TC-SEC-03 | Chống CSRF | Gửi POST tạo/xóa nhắc việc thiếu hoặc sai `csrf_token` | `csrf_token = "invalid"` | Máy chủ từ chối với mã HTTP 403 hoặc thông báo lỗi CSRF. |
