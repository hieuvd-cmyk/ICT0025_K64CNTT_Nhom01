# Tài liệu yêu cầu chức năng — Hệ thống Quản lý Công việc Cá nhân (`A6-QuanLyCongViecCaNhan`)

## 1. Giới thiệu và phạm vi phân hệ
Tài liệu này mô tả các yêu cầu chức năng và phi chức năng của phân hệ Quản lý Công việc Cá nhân (được phát triển bởi Thành viên 2: Quàng Thị Mai Lan) trong ứng dụng web quản lý công việc cá nhân xây dựng bằng PHP (PDO) và MySQL trên môi trường XAMPP.

Mục tiêu chính của phân hệ là cho phép người dùng đã xác thực tạo lập, theo dõi, lọc, tìm kiếm, cập nhật tiến độ và xóa các công việc cá nhân, gắn công việc với dự án và nhãn phân loại, đồng thời đảm bảo tính toàn vẹn dữ liệu và quyền sở hữu theo từng tài khoản người dùng.

## 2. Tác nhân hệ thống
* **Người dùng đã đăng nhập (Authenticated User):** Người sở hữu tài khoản có thể thao tác trên dữ liệu công việc thuộc tài khoản của mình.
* **Khách chưa đăng nhập (Guest):** Chỉ có thể truy cập các trang xác thực (`login`, `register`); khi truy cập các đường dẫn quản lý công việc sẽ được điều hướng về trang đăng nhập hoặc nhận mã trạng thái `401` (nếu là yêu cầu AJAX).

## 3. Các chức năng cốt lõi của phân hệ Quản lý công việc

### 3.1. Xem danh sách và thống kê nhanh công việc (`tasks/index`)
* Hiển thị danh sách các công việc thuộc `user_id` hiện tại.
* Hiển thị bộ đếm số lượng công việc theo từng trạng thái: Tất cả (`all`), Chờ xử lý (`pending`), Đang làm (`in_progress`), Hoàn thành (`completed`), Đã hủy (`cancelled`).
* Hỗ trợ lọc đa tiêu chí qua tham số `GET`:
  * Tìm kiếm theo từ khóa trong `title` hoặc `description` (`search`).
  * Lọc theo trạng thái (`status`), mức độ ưu tiên (`priority`: `low`, `medium`, `high`, `urgent`), dự án (`project_id`), nhãn (`tag_id`).
  * Sắp xếp theo thứ tự: mới nhất (`created_desc`), hạn chót gần nhất (`due_asc`), hạn chót xa nhất (`due_desc`), ưu tiên cao nhất (`priority_desc`).

### 3.2. Tạo mới công việc (`tasks/create` và `tasks/store`)
* Hiển thị biểu mẫu nhập thông tin công việc mới gồm tiêu đề (`title`), mô tả (`description`), trạng thái (`status`), mức độ ưu tiên (`priority`), dự án (`project_id`), hạn chót (`due_date`) và danh sách nhãn (`tag_ids[]`).
* Kiểm tra dữ liệu đầu vào phía máy chủ:
  * `title` bắt buộc, không rỗng sau khi cắt khoảng trắng, độ dài tối đa 255 ký tự.
  * `status` phải nằm trong tập giá trị hợp lệ (`pending`, `in_progress`, `completed`, `cancelled`).
  * `priority` phải nằm trong tập giá trị hợp lệ (`low`, `medium`, `high`, `urgent`).
  * `due_date` (nếu có) phải đúng định dạng ngày/giờ hợp lệ.
* Lưu bản ghi vào bảng `tasks` và đồng bộ các liên kết nhãn vào bảng trung gian `task_tags` trong một giao dịch (transaction) CSDL.
* Trả về thông báo thành công và chuyển hướng về danh sách công việc (hoặc phản hồi JSON khi gọi qua AJAX).

### 3.3. Xem chi tiết công việc (`tasks/detail`)
* Kiểm tra `id` công việc hợp lệ và kiểm tra quyền sở hữu (`t.id = :id AND t.user_id = :user_id`).
* Hiển thị đầy đủ thông tin: tiêu đề, mô tả chi tiết, trạng thái, mức độ ưu tiên, tên dự án, hạn chót, danh sách nhãn kèm màu hiển thị, thời điểm tạo (`created_at`) và cập nhật gần nhất (`updated_at`).
* Cung cấp thao tác chuyển nhanh trạng thái hoặc chuyển sang chỉnh sửa/xóa.

### 3.4. Chỉnh sửa công việc (`tasks/edit` và `tasks/update`)
* Nạp dữ liệu hiện tại của công việc theo `id` và `user_id`, đồng thời nạp danh sách dự án và nhãn để người dùng cập nhật.
* Kiểm tra CSRF token trước khi xử lý `POST`.
* Xác thực dữ liệu tương tự chức năng tạo mới; nếu có lỗi thì giữ lại dữ liệu cũ trong session và hiển thị thông báo lỗi cụ thể.
* Cập nhật bản ghi `tasks` và đồng bộ lại bảng `task_tags`.

### 3.5. Cập nhật nhanh trạng thái (`tasks/status`)
* Cho phép đổi nhanh trạng thái công việc ngay trên danh sách hoặc trang chi tiết.
* Hỗ trợ xử lý cả `POST` truyền thống lẫn yêu cầu AJAX/JSON (`Content-Type: application/json` hoặc `X-Requested-With: XMLHttpRequest`), trả về bộ đếm trạng thái mới (`counts`) để cập nhật giao diện ngay lập tức.

### 3.6. Xóa công việc (`tasks/delete`)
* Yêu cầu xác nhận trước khi gửi yêu cầu xóa.
* Xác thực CSRF token và quyền sở hữu công việc của `user_id` hiện tại.
* Xóa các liên kết trong `task_tags` và xóa bản ghi trong `tasks` trong phạm vi transaction.

## 4. Yêu cầu phi chức năng và tích hợp hệ thống
* **Bảo mật:** Sử dụng Prepared Statements (PDO) để chống SQL Injection; escape đầu ra bằng `htmlspecialchars` để chống XSS; kiểm tra CSRF token bằng `hash_equals` cho các thao tác làm thay đổi dữ liệu.
* **Tích hợp Front Controller & Router:** Khai báo đường dẫn tại `routes/web.php` và tiếp nhận qua `public/index.php` (hỗ trợ cả `?route=tasks/...` và tham số `?controller=...&action=...`).
* **Tương thích phân hệ khác:** Dữ liệu dự án lấy từ bảng `projects`, nhãn lấy từ bảng `tags` và `task_tags`, đảm bảo đồng nhất khóa ngoại khi chạy cùng dữ liệu mẫu (`database/seed.sql`) và thống kê (`DashboardController`).