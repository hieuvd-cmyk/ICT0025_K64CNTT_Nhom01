PHÂN CÔNG CÔNG VIỆC LÀM VIỆC NHÓM 
Dự án được phân chia rõ ràng và khoa học cho từng thành viên trong nhóm như sau:

1. Progess Vị tha
Nhiệm vụ chính: Xây dựng chức năng Đăng nhập (dang_nhap.php)

Nội dung công việc:

Thiết kế giao diện form đăng nhập trực quan, hiện đại, bắt lỗi dữ liệu đầu vào.

Xử lý logic xác thực thông tin tài khoản, kiểm tra trạng thái hoạt động hay bị khóa của tài khoản.

Thiết lập phiên làm việc (Session) và phân quyền điều hướng người dùng (chuyển hướng sang trang chủ hoặc trang admin tùy theo vai trò).

2. Sỏn Sạ Văn
Nhiệm vụ chính: Xây dựng chức năng Đăng ký (dang_ky.php)

Nội dung công việc:

Thiết kế giao diện form đăng ký thành viên mới đồng bộ với hệ thống.

Xử lý logic kiểm tra trùng lặp email đăng ký.

Thực hiện mã hóa mật khẩu bảo mật bằng hàm chuẩn password_hash() trước khi lưu trữ.

Xử lý thông báo thành công hoặc lỗi cho người dùng.

3. Quàng Thị Mai Lam
Nhiệm vụ chính: Xây dựng Trang chủ (index.php phần Trang chủ)

Nội dung công việc:

Xây dựng giao diện trang chào mừng (Home) sau khi người dùng đăng nhập thành công.

Hiển thị tên người dùng linh hoạt ($_SESSION), thông báo trạng thái hoạt động.

Cung cấp các nút điều hướng nhanh tới trang cập nhật thông tin cá nhân, trang quản trị (nếu là admin) và nút đăng xuất.

4. Vũ Đình Hiệu
Nhiệm vụ chính: Đảm nhận Phần còn lại (Giao diện chung, Khởi tạo và Quản trị hệ thống)

Nội dung công việc:

Viết toàn bộ file định dạng kiểu dáng giao diện chung style.css.

Xây dựng file khởi tạo cấu trúc và dữ liệu phiên làm việc chung khoi_tao.php.

Xây dựng trang Cập nhật thông tin cá nhân profile.php (cho phép người dùng sửa họ tên, số điện thoại, đổi mật khẩu).

Xây dựng trang Quản trị viên admin.php với các tính năng: thống kê tổng quan thành viên, tìm kiếm tài khoản theo tên/email, khóa/mở khóa tài khoản và xóa thành viên.