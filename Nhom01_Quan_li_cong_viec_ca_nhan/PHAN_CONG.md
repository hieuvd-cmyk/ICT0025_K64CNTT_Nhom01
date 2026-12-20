# PHÂN CÔNG CÔNG VIỆC – NHÓM 01

**Đề tài:** Quản lý công việc cá nhân (TaskFlow)
**Lớp:** K64 ĐH CNTT A · **Học phần:** Lập trình ứng dụng Web
**Giảng viên hướng dẫn:** Nguyễn Duy Hiếu
**Cập nhật lần cuối:** 20/12/2026

## 1. Thành viên và chức năng phụ trách

| TT | Họ và tên | MSSV | Vai trò | Chức năng phụ trách |
|---|---|---|---|---|
| 1 | Vũ Đình Hiệu | 2023A0874 | Nhóm trưởng | Kiến trúc MVC, kết nối CSDL, định tuyến; đăng xuất, quên mật khẩu, đổi mật khẩu, dashboard người dùng, thông báo qua email; khu Admin (nhật ký hệ thống, dashboard admin); cấu hình bảo mật và triển khai |
| 2 | Quàng Thị Mai Lan | 2023A0892 | Thành viên | Ảnh đại diện, đổi trạng thái công việc bằng AJAX, nhập/xuất CSV, tạo và gán nhãn, thông báo trong ứng dụng và trình duyệt |
| 3 | Khamphavanh Vithakone | 2023AN090 | Thành viên | Thêm, sửa, xóa công việc |
| 4 | Vilasack Sonesavanh | 2023AN102 | Thành viên | Xác thực: đăng nhập, đăng ký tài khoản người dùng |

Các chức năng còn lại (dự án, nhắc nhở và cron gửi email, quản lý tài khoản, REST API, thiết kế CSDL) do cả nhóm cùng thực hiện, xem mục 4.

## 2. Chức năng chính của hệ thống

- **Xác thực:** đăng ký, đăng nhập, đăng xuất, quên mật khẩu bằng OTP, đổi mật khẩu.
- **Hồ sơ cá nhân:** họ tên, mật khẩu, ảnh đại diện.
- **Công việc:** thêm, xem, sửa, xóa, đổi trạng thái bằng AJAX, tìm kiếm và lọc.
- **Dự án và nhãn:** gom công việc theo dự án, nhãn có màu và gán nhãn cho công việc.
- **Nhắc nhở và thông báo:** nhắc nhở theo ngày giờ, thông báo trong ứng dụng, trình duyệt và email, cron gửi email nhắc nhở.
- **Nhập/Xuất CSV:** tệp mẫu, kiểm tra dòng sai và dòng trùng.
- **Dashboard người dùng:** thống kê công việc theo trạng thái, ưu tiên, hạn.
- **Quản trị:** dashboard admin, quản lý tài khoản, nhật ký hệ thống.
- **REST API cho công việc.**

## 3. Phân công theo thành viên

### Vũ Đình Hiệu – Nhóm trưởng
- Kiến trúc MVC, lớp lõi (`app/Core/`), kết nối CSDL bằng PDO, định tuyến.
- Đăng xuất, quên mật khẩu, đổi mật khẩu, dashboard người dùng, thông báo qua email.
- Khu Admin: nhật ký hệ thống, dashboard admin.
- Cấu hình bảo vệ tệp (`.htaccess`, `web.config`), `.env.example`, `setup_admin.php`.
- Triển khai trang demo trên hosting; quản lý kho GitHub.
- Kiểm thử: TC01–TC05, TC08–TC10, TC26–TC27.
- Báo cáo: Mở đầu, mục 3.1, 3.4, 3.5, Phụ lục.

### Quàng Thị Mai Lan
- Ảnh đại diện, đổi trạng thái công việc bằng AJAX.
- Nhập CSV, xuất CSV.
- Tạo nhãn và gán nhãn cho công việc.
- Thông báo trong ứng dụng và thông báo trình duyệt.
- Kiểm thử: TC06–TC07, TC25, TC28–TC29.
- Báo cáo: Chương 1, mục 2.1, 2.4; tổng hợp và định dạng báo cáo.

### Khamphavanh Vithakone
- Thêm, sửa, xóa công việc.
- Kiểm thử: TC11–TC18.
- Báo cáo: mục 3.2, Chương 4.

### Vilasack Sonesavanh
- Xác thực: đăng nhập, đăng ký tài khoản người dùng.
- Kiểm thử: TC19–TC24.
- Báo cáo: mục 2.2, 2.3, 3.3, tài liệu tham khảo và khai báo AI.

## 4. Công việc chung của cả nhóm

- Các chức năng còn lại (dự án, nhắc nhở và cron, quản lý tài khoản, REST API, thiết kế CSDL): nhóm cùng thực hiện, tích hợp và sửa lỗi chéo.
- Chuẩn bị slide `Nhom01_Slide.pptx`.
- Quay video giới thiệu và demo, đăng YouTube chế độ Unlisted.
- Trình bày và vấn đáp: mọi thành viên cùng tham gia.
- Mỗi người nộp một phiếu tự đánh giá và một phiếu đánh giá chéo cho từng thành viên còn lại.

## 5. Quy ước làm việc

- Mã nguồn quản lý trên GitHub; mỗi thay đổi có commit ghi rõ nội dung.
- Mỗi người tự kiểm thử mảng của mình trước khi tích hợp.
- Không đưa tệp cấu hình chứa bí mật (`config/config.php`, `config/mail.local.php`, `.env`) lên kho mã.
- Chỉ dùng dữ liệu giả.

Chi tiết kết quả thực hiện xem [`DONG_GOP.md`](DONG_GOP.md).