# TaskFlow – Quản lý công việc cá nhân

Ứng dụng web quản lý công việc cá nhân (PHP, MySQL) của Nhóm 01, lớp K64 ĐH CNTT A. Có hai vai trò: **User** quản lý công việc của riêng mình, **Admin** quản lý tài khoản và theo dõi hệ thống.

## Chức năng

### Khách
- **CN01 – Đăng ký:** tạo tài khoản bằng họ tên, email, mật khẩu (từ 8 ký tự); email không được trùng. Tài khoản mới có vai trò User, mật khẩu lưu dạng băm.
- **CN03 – Khôi phục mật khẩu:** nhập email, nhận mã OTP qua email; OTP có hạn dùng, chỉ dùng một lần, giới hạn số lần nhập sai.

### User và Admin
- **CN02 – Đăng nhập, đăng xuất:** giới hạn số lần đăng nhập sai theo email và địa chỉ IP, có thông báo khi bị tạm khóa. Hệ thống đưa người dùng vào đúng khu vực theo vai trò.

### User
- **CN04 – Hồ sơ cá nhân:** cập nhật họ tên, mật khẩu, ảnh đại diện.
- **CN05 – Công việc:** thêm, xem, sửa, xóa công việc gồm tiêu đề, mô tả, mức ưu tiên (Thấp / Trung bình / Cao), trạng thái (Chưa thực hiện / Đang thực hiện / Hoàn thành), ngày bắt đầu, hạn hoàn thành. Mỗi người chỉ thấy danh sách công việc của riêng mình.
- **CN06 – Tìm kiếm và lọc:** tìm theo từ khóa; lọc theo trạng thái, ưu tiên, dự án. Có thông báo khi không có kết quả.
- **CN07 – Dự án:** quản lý dự án và gán công việc vào dự án để nhóm công việc.
- **CN08 – Nhãn:** tạo nhãn có màu; gán nhiều nhãn cho một công việc; tên nhãn không trùng trong cùng tài khoản.
- **CN09 – Nhắc nhở:** thiết lập nhắc nhở cho công việc gồm thời điểm nhắc (ngày giờ), nhắc trước bao nhiêu phút, kênh nhận. Trạng thái nhắc nhở: Chưa nhắc / Đã nhắc / Đã hủy.
- **CN10 – Thông báo:** thông báo trong ứng dụng, trình duyệt và email; bật/tắt từng kênh; thông báo mới tự cập nhật bằng AJAX (khoảng 20 giây một lần), không trùng lặp.
- **CN11 – Nhập/xuất CSV (UTF-8):** xuất công việc ra CSV; nhập từ CSV có tệp mẫu, báo kết quả nhập và lỗi từng dòng (dòng sai, dòng trùng).
- **CN12 – Bảng điều khiển:** thống kê tổng quan công việc theo trạng thái, ưu tiên, hạn.

### Admin
- **CN13 – Quản lý tài khoản:** thêm tài khoản; tìm kiếm; lọc theo vai trò và trạng thái; phân trang; khóa/mở khóa; đặt lại mật khẩu; đăng xuất mọi thiết bị; cấp/hạ quyền Admin; xóa tài khoản.
- **CN14 – Nhật ký hoạt động:** xem nhật ký, lọc theo sự kiện, ngày, từ khóa; phân trang.
- **CN15 – Dashboard quản trị:** số tài khoản bị khóa, đăng ký mới trong 7 ngày, đăng nhập sai trong 24 giờ, biểu đồ đăng ký theo ngày.