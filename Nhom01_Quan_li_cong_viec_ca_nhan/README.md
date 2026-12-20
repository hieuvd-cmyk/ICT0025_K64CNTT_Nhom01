# TaskFlow – Quản lý công việc cá nhân

Ứng dụng web quản lý công việc cá nhân viết bằng **PHP (MVC, PDO)** và **MySQL**, do **Nhóm 01** lớp K64 ĐH CNTT A thực hiện cho học phần *Lập trình ứng dụng Web*. Hệ thống có hai vai trò: **Người dùng (User)** quản lý công việc của riêng mình và **Quản trị viên (Admin)** quản lý tài khoản và theo dõi hệ thống.

Toàn bộ dữ liệu trong kho mã là **dữ liệu giả**.

## 1. Công nghệ

| Thành phần | Sử dụng |
|---|---|
| Ngôn ngữ, máy chủ | PHP 8.3, kiến trúc MVC tự xây dựng, truy cập CSDL bằng PDO |
| Cơ sở dữ liệu | MySQL 8.0 (utf8mb4), 11 bảng có khóa ngoại |
| Giao diện | HTML, CSS thuần (responsive), JavaScript và AJAX |
| Gửi email | SMTP (Gmail, mật khẩu ứng dụng) qua TLS |
| Triển khai | Apache (`.htaccess`) hoặc IIS (`web.config`) |

## 2. Vai trò và quyền

| Vai trò | Phạm vi |
|---|---|
| **Khách** | Đăng ký, đăng nhập, quên mật khẩu |
| **User** | Quản lý công việc, dự án, nhãn, nhắc nhở, thông báo, nhập/xuất CSV, hồ sơ cá nhân |
| **Admin** | Khu quản trị (dashboard, quản lý tài khoản, nhật ký) và hồ sơ cá nhân. Các trang công việc cá nhân bị chặn với Admin, kể cả khi nhập trực tiếp địa chỉ |

Dữ liệu được cô lập theo tài khoản: mọi truy vấn gắn với người đăng nhập, người dùng không xem hay sửa được dữ liệu của người khác.

## 3. Chức năng

### 3.1. Tài khoản và xác thực
- **Đăng ký** bằng họ tên, email, mật khẩu (từ 8 ký tự); email không trùng; mật khẩu lưu dạng băm bcrypt.
- **Đăng nhập, đăng xuất**; giới hạn số lần đăng nhập sai theo email và địa chỉ IP, có thông báo khi bị tạm khóa.
- **Quên mật khẩu bằng OTP** gửi qua email: OTP có hạn dùng, dùng một lần, giới hạn số lần nhập sai.
- **Hồ sơ cá nhân:** đổi họ tên, đổi mật khẩu, ảnh đại diện.

### 3.2. Người dùng

**Tổng quan công việc (dashboard)**
- Thống kê công việc theo trạng thái, mức ưu tiên và hạn; tiến độ hoàn thành.
- Việc cần làm hôm nay, việc sắp đến hạn hoặc quá hạn, nhắc nhở sắp tới.

**Công việc**
- Thêm, xem, sửa, xóa công việc: tiêu đề, mô tả, mức ưu tiên (Thấp / Trung bình / Cao), trạng thái (Chưa thực hiện / Đang thực hiện / Hoàn thành), ngày bắt đầu, hạn hoàn thành.
- Đổi trạng thái nhanh bằng AJAX.
- Tìm kiếm theo từ khóa; lọc theo trạng thái, ưu tiên, dự án.
- Xác nhận trước khi xóa; thông báo kết quả hoặc lỗi sau mỗi thao tác; thông báo rõ khi không có kết quả.

**Dự án và nhãn**
- Dự án gom nhóm công việc; xóa dự án không làm mất công việc.
- Nhãn có màu, gán nhiều nhãn cho một công việc; tên nhãn không trùng trong cùng tài khoản.

**Nhắc nhở và thông báo**
- Đặt nhắc nhở cho công việc: thời điểm nhắc, nhắc trước bao nhiêu phút, chọn kênh. Trạng thái: Chưa nhắc / Đã nhắc / Đã hủy.
- Ba kênh thông báo: trong ứng dụng, trình duyệt, email; bật tắt từng kênh trong cài đặt thông báo.
- Thông báo mới tự cập nhật bằng AJAX khoảng 20 giây một lần, không tải lại trang; một sự kiện không tạo hai thông báo.
- Tác vụ định kỳ (`cron/`) gửi nhắc nhở qua email đúng giờ.

**Nhập/Xuất CSV (UTF-8)**
- Xuất công việc của chính mình ra CSV, mở bằng Excel vẫn đúng tiếng Việt (có BOM).
- Nhập từ CSV, có **tệp mẫu** để tải về. Hệ thống kiểm tra từng dòng, bỏ qua dòng sai hoặc trùng và báo số dòng đã thêm, dòng trùng, dòng lỗi.

| Mục | Quy định |
|---|---|
| Cột (theo thứ tự) | `title, description, priority, status, start_date, due_date` |
| Dấu phân cách | Dấu phẩy |
| Ngày | `YYYY-MM-DD` |
| `priority` | `Thấp`, `Trung bình`, `Cao` |
| `status` | `Chưa thực hiện`, `Đang thực hiện`, `Hoàn thành` |
| Dòng trùng | Cùng `title` và cùng `due_date` trong một tài khoản |

### 3.3. Quản trị viên
- **Tổng quan quản trị:** số tài khoản, tài khoản bị khóa, đăng ký mới trong 7 ngày, số lần đăng nhập sai trong 24 giờ, biểu đồ đăng ký theo ngày.
- **Quản lý tài khoản:** tìm theo tên hoặc email, lọc theo vai trò và trạng thái, phân trang 15 dòng; thêm tài khoản; khóa và mở khóa (thu hồi phiên ngay); đặt lại mật khẩu; đăng xuất mọi thiết bị; cấp hoặc hạ quyền Admin có xác nhận; xóa tài khoản (kèm ảnh đại diện).
- **Nhật ký hệ thống:** lọc theo sự kiện, ngày, từ khóa; phân trang 50 dòng; hiển thị tên người thực hiện. Nhật ký chỉ ghi ID, không lưu tiêu đề công việc hay email; tự xoay vòng khi tệp lớn hơn 2 MB.
- **Hồ sơ cá nhân** như người dùng.
- Không thể khóa, xóa hoặc hạ quyền **Admin cuối cùng**.

### 3.4. Bảo mật
- Truy vấn có tham số (prepared statement); thoát dữ liệu hiển thị chống XSS.
- Token CSRF cho mọi yêu cầu ghi, kể cả AJAX.
- Phiên làm việc an toàn; kiểm tra quyền ở máy chủ cho từng thao tác.
- Chặn truy cập trực tiếp tới `app`, `config`, `database`, `logs`, tệp `.sql`, `.log`, `.zip`; không lưu bí mật trong kho mã.
- Giao diện dùng được trên máy tính và điện thoại (responsive).

## 4. Cấu trúc thư mục

```
public/      Điểm vào của ứng dụng (public/?page=login), CSS, JavaScript
app/         Mã nguồn MVC: Core (lõi), Controllers, Models, views
config/      Cấu hình mẫu (không chứa bí mật)
database/    database.sql (cấu trúc và dữ liệu mẫu giả), các script cập nhật
templates/   Tệp CSV mẫu
cron/        Tác vụ định kỳ gửi nhắc nhở
logs/        Nhật ký hoạt động (không đưa lên kho mã)
```

## 5. Cài đặt

1. Tạo cơ sở dữ liệu MySQL (utf8mb4) và nhập `database/database.sql`.
2. Sao chép `.env.example` và `config/mail.local.example.php`, điền thông số MySQL, `APP_KEY` và tài khoản SMTP riêng. **Không đưa tệp chứa bí mật lên GitHub.**
3. Tạo Admin đầu tiên bằng dòng lệnh (xóa tệp sau khi dùng): `php setup_admin.php`
4. (Tùy chọn) Tạo tác vụ định kỳ cho thư mục `cron/` để gửi nhắc nhở email đúng giờ.
5. Mở `http://localhost/<thư-mục>/public/?page=login`. Xóa các tệp tạm như `db_check.php` sau khi kiểm tra kết nối.

## 6. Tài khoản thử

Dữ liệu mẫu có ba tài khoản giả: một Admin (`admin@example.com`) và hai User (`user1@example.com`, `user2@example.com`). Mật khẩu **không ghi trong kho mã**, được gửi riêng cho giảng viên.

## 7. Hồ sơ dự án

| Nội dung | Tệp |
|---|---|
| Phân công công việc | [`PHAN_CONG.md`](PHAN_CONG.md) |
| Đóng góp từng thành viên, khai báo AI | [`DONG_GOP.md`](DONG_GOP.md) |
| Báo cáo, kết quả kiểm thử | `Nhom01_BaoCao.docx` / `.pdf` |

**Thành viên:** Vũ Đình Hiệu (nhóm trưởng), Quàng Thị Mai Lan, Khamphavanh Vithakone, Vilasack Sonesavanh.

**Giảng viên hướng dẫn:** Nguyễn Duy Hiếu.