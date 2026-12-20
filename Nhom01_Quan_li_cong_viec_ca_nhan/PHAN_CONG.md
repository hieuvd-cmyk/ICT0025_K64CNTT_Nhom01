# PHÂN CÔNG CÔNG VIỆC – NHÓM 01

**Đề tài:** Quản lý công việc cá nhân (TaskFlow)
**Lớp:** K64 ĐH CNTT A · **Học phần:** Lập trình ứng dụng Web
**Giảng viên hướng dẫn:** Nguyễn Duy Hiếu
**Cập nhật lần cuối:** 20/12/2026

## 1. Thành viên và chức năng phụ trách

| TT | Họ và tên | MSSV | Vai trò | Chức năng phụ trách |
|---|---|---|---|---|
| 1 | Vũ Đình Hiệu | 2023A0874 | Nhóm trưởng | Quản trị (quản lý tài khoản, nhật ký, dashboard admin), REST API cho công việc |
| 2 | Quàng Thị Mai Lan | 2023A0892 | Thành viên | Nhãn và gán nhãn cho công việc, Thông báo, Nhắc nhở (kèm cron gửi email) |
| 3 | Khamphavanh Vithakone | 2023AN090 | Thành viên | Công việc (thêm, sửa, xóa, đổi trạng thái AJAX), Nhập/Xuất CSV, Dự án |
| 4 | Vilasack Sonesavanh | 2023AN102 | Thành viên | Xác thực (đăng ký, đăng nhập, đăng xuất, quên mật khẩu OTP), Hồ sơ cá nhân (ảnh đại diện, đổi mật khẩu), Dashboard người dùng |


## 2. Chức năng chính của hệ thống

- **Xác thực:** đăng ký, đăng nhập, đăng xuất, quên mật khẩu bằng OTP, đổi mật khẩu.
- **Hồ sơ cá nhân:** họ tên, mật khẩu, ảnh đại diện.
- **Dashboard người dùng:** thống kê công việc theo trạng thái, ưu tiên, hạn.
- **Công việc:** thêm, xem, sửa, xóa, đổi trạng thái bằng AJAX, tìm kiếm và lọc.
- **Dự án và nhãn:** gom công việc theo dự án; nhãn có màu và gán nhãn cho công việc.
- **Nhập/Xuất CSV:** tệp mẫu, kiểm tra dòng sai và dòng trùng.
- **Nhắc nhở và thông báo:** nhắc nhở theo ngày giờ; thông báo trong ứng dụng, trình duyệt và email; cron gửi email nhắc nhở.
- **Quản trị:** dashboard admin, quản lý tài khoản, nhật ký hệ thống.
- **REST API cho công việc.**

## 3. Phân công theo thành viên

### Vũ Đình Hiệu – Nhóm trưởng
- Quản trị: quản lý tài khoản, nhật ký hệ thống, dashboard admin.
- REST API cho công việc.
- Quản lý kho GitHub và triển khai trang demo.
- Kiểm thử: TC06 (khóa tài khoản), TC08–TC10 (phân quyền, cô lập dữ liệu), TC25–TC28 (quản lý tài khoản, Admin cuối cùng, XSS, nhật ký).
- Báo cáo: Mở đầu, mục 3.1, 3.4, 3.5, Phụ lục.

### Quàng Thị Mai Lan
- Nhãn và gán nhãn cho công việc.
- Thông báo (trong ứng dụng, trình duyệt, email).
- Nhắc nhở, kèm cron gửi email.
- Kiểm thử: TC16, TC18 (lọc, nhãn), TC19–TC21 (nhắc nhở, thông báo, cài đặt thông báo).
- Báo cáo: Chương 1, mục 2.1, 2.4; tổng hợp và định dạng báo cáo.

### Khamphavanh Vithakone
- Công việc: thêm, sửa, xóa, đổi trạng thái bằng AJAX.
- Nhập/Xuất CSV.
- Dự án.
- Kiểm thử: TC11–TC15, TC17 (công việc, tìm kiếm, dự án), TC22–TC24 (CSV).
- Báo cáo: mục 3.2, Chương 4.

### Vilasack Sonesavanh
- Xác thực: đăng ký, đăng nhập, đăng xuất, quên mật khẩu bằng OTP.
- Hồ sơ cá nhân: ảnh đại diện, đổi mật khẩu.
- Dashboard người dùng.
- Kiểm thử: TC01–TC05 (đăng ký, đăng nhập), TC07 (khôi phục mật khẩu).
- Báo cáo: mục 2.2, 2.3, 3.3, tài liệu tham khảo và khai báo AI.

## 4. Công việc chung của cả nhóm

- Thiết kế cơ sở dữ liệu, kiến trúc MVC, cấu hình bảo mật; tích hợp và sửa lỗi chéo giữa các phần.
- Kiểm thử giao diện di động (TC29).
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
