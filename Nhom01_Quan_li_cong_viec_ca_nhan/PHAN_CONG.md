# PHÂN CÔNG CÔNG VIỆC – NHÓM 01

**Đề tài:** Quản lý công việc cá nhân 
**Lớp:** K64 ĐH CNTT A · **Học phần:** Lập trình ứng dụng Web
**Giảng viên hướng dẫn:** Nguyễn Duy Hiếu
**Cập nhật lần cuối:** 20/12/2026

## 1. Thành viên

| TT | Họ và tên | MSSV | Vai trò |
|---|---|---|---|
| 1 | Vũ Đình Hiệu | 2023A0874 | Nhóm trưởng |
| 2 | Quàng Thị Mai Lan | 2023A0892 | Thành viên |
| 3 | Khamphavanh Vithakone | 2023AN090 | Thành viên |
| 4 | Vilasack Sonesavanh | 2023AN102 | Thành viên |

## 2. Phân công theo mảng

Công việc chia thành bốn mảng có khối lượng tương đương. Mỗi người phụ trách chức năng, kiểm thử và phần báo cáo của mảng mình.

### Vũ Đình Hiệu – Nền tảng và bảo mật
- Kiến trúc MVC, lớp lõi, kết nối CSDL (PDO), định tuyến.
- Đăng ký, đăng nhập, đăng xuất, quản lý phiên, CSRF, giới hạn đăng nhập sai.
- Cấu hình bảo mật: `.htaccess`, `web.config`, tệp cấu hình mẫu, `setup_admin.php`.
- Triển khai hosting, HTTPS, quản lý kho GitHub.
- Kiểm thử bảo mật và phân quyền: TC01–TC05, TC08–TC10, TC26–TC27.
- Báo cáo: Mở đầu, mục 3.1, 3.4, 3.5, Phụ lục.

### Quàng Thị Mai Lan – Khu quản trị và giao diện
- Quản lý tài khoản: thêm, tìm, lọc, khóa/mở khóa, đặt lại mật khẩu, đổi vai trò, xóa.
- Nhật ký hoạt động và dashboard quản trị.
- Hồ sơ cá nhân, khôi phục mật khẩu bằng OTP qua email.
- Giao diện responsive, thông báo thành công/lỗi, hộp xác nhận xóa.
- Kiểm thử: TC06–TC07, TC25, TC28–TC29.
- Báo cáo: Chương 1, mục 2.1, 2.4; tổng hợp và định dạng báo cáo.

### Khamphavanh Vithakone – Quản lý công việc và thống kê
- Thêm, xem, sửa, xóa công việc; ưu tiên, trạng thái, ngày bắt đầu, hạn.
- Tìm kiếm và lọc công việc.
- Quản lý dự án và nhãn, gán nhãn cho công việc.
- Bảng điều khiển và thống kê cá nhân.
- Kiểm thử: TC11–TC18.
- Báo cáo: mục 3.2, Chương 4 (tổng hợp kết quả kiểm thử, lỗi còn tồn tại).

### Vilasack Sonesavanh – Cơ sở dữ liệu, nhắc nhở và CSV
- Thiết kế CSDL, ràng buộc, `database.sql` và dữ liệu mẫu giả; vẽ ERD và các sơ đồ UML.
- Nhắc nhở, thông báo đa kênh, cài đặt thông báo, AJAX cập nhật thông báo, gửi email.
- Nhập/xuất CSV: tệp mẫu, kiểm tra dòng sai/trùng.
- Kiểm thử: TC19–TC24.
- Báo cáo: mục 2.2, 2.3, 3.3, tài liệu tham khảo và khai báo AI.

## 3. Công việc chung của cả nhóm
- Chuẩn bị slide `Nhom01_Slide.pptx`.
- Quay video giới thiệu và demo, đăng YouTube chế độ Unlisted.
- Trình bày và vấn đáp: mọi thành viên cùng tham gia.
- Mỗi người nộp một phiếu tự đánh giá và một phiếu đánh giá chéo cho từng thành viên còn lại.

## 4. Quy ước làm việc
- Mã nguồn quản lý trên GitHub; mỗi thay đổi có commit ghi rõ nội dung.
- Mỗi người tự kiểm thử mảng của mình trước khi tích hợp.
- Không đưa tệp cấu hình chứa bí mật (`config/config.php`, `config/mail.local.php`, `.env`) lên kho mã.
- Chỉ dùng dữ liệu giả.

Chi tiết kết quả thực hiện xem `DONG_GOP.md`.
