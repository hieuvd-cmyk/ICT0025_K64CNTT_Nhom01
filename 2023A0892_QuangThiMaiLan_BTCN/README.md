# BÀI TẬP CÁ NHÂN — QUẢN LÝ CÔNG VIỆC (`congviec`)

## 1. Thông tin sinh viên
- **Họ và tên:** Quàng Thị Mai Lan
- **Mã sinh viên:** 2023A0892
- **Lớp:** K64 ĐH CNTT A — Học phần Lập trình ứng dụng Web (ICT0025)
- **Nhóm:** Nhóm 01
- **Đề tài nhóm:** Hệ thống Quản lý Công việc Cá nhân (`A6-QuanLyCongViecCaNhan`)
- **Phần việc được phân công:** Quản lý phân hệ công việc (triển khai CRUD độc lập trên bảng `congviec`).

## 2. Cấu trúc thư mục (`2023A0892_QuangThiMaiLan_BTCN/`)

```text
2023A0892_QuangThiMaiLan_BTCN/
├── database.sql          # Lệnh tạo CSDL btcn_congviec, bảng congviec và 4 bản ghi mẫu
├── config.example.php    # Tệp cấu hình kết nối CSDL mẫu (không chứa mật khẩu thật)
├── index.php             # Xem danh sách công việc, thông báo khi rỗng, nút Sửa & form Xóa
├── them.php              # Thêm công việc mới, kiểm tra dữ liệu đầu vào bằng PHP
├── sua.php               # Sửa thông tin 1 công việc theo congviec_id
├── xoa.php               # Xóa 1 công việc qua phương thức POST theo congviec_id
├── README.md             # Thông tin sinh viên, hướng dẫn cài đặt và kết quả kiểm thử
└── BAOCAO_CA_NHAN.md     # Báo cáo phần việc cá nhân và kê khai sử dụng AI
```

## 3. Hướng dẫn tạo CSDL, cấu hình và chạy trên `localhost`

### Bước 1: Khởi động môi trường
1. Mở **XAMPP Control Panel**, nhấn **Start** cho hai dịch vụ **Apache** và **MySQL**.
2. Đặt thư mục `2023A0892_QuangThiMaiLan_BTCN` vào đường dẫn `C:\xampp\htdocs\`.

### Bước 2: Tạo CSDL và import dữ liệu mẫu
1. Truy cập `http://localhost/phpmyadmin`.
2. Chọn tab **Import** (Nhập), nhấn **Choose File**, chọn tệp `database.sql` trong thư mục dự án và nhấn **Import**.
3. Tệp sẽ tự tạo CSDL `btcn_congviec` (bộ ký tự `utf8mb4`), bảng `congviec` và chèn sẵn 4 bản ghi giả để kiểm thử (tệp không chứa lệnh `DROP DATABASE`).

### Bước 3: Cấu hình kết nối
1. Sao chép tệp `config.example.php` thành `config.php` trong cùng thư mục.
2. Kiểm tra thông số kết nối trong `config.php` (mặc định trên XAMPP):
   - `$host = 'localhost';` - `$dbname = 'btcn_congviec';`
   - `$username = 'root';` - `$password = '';`

### Bước 4: Chạy ứng dụng
- Mở trình duyệt và truy cập địa chỉ: `http://localhost/2023A0892_QuangThiMaiLan_BTCN/`

## 4. Kết quả tự chạy thử và kiểm tra

| STT | Kịch bản kiểm thử | Dữ liệu nhập / Thao tác | Kết quả mong đợi | Kết quả thực tế | Đánh giá |
| :---: | :--- | :--- | :--- | :--- | :---: |
| 1 | Import `database.sql` vào MySQL trống | Chọn tệp `database.sql` và nhấn Import trên phpMyAdmin | Tạo thành công CSDL `btcn_congviec`, bảng `congviec` và 4 bản ghi mẫu | Tạo đủ bảng và 4 bản ghi tiếng Việt đúng định dạng, không báo lỗi | Đạt |
| 2 | Xem danh sách khi có dữ liệu (`index.php`) | Truy cập trang chủ `index.php` | Hiển thị bảng đầy đủ 4 công việc theo thứ tự `congviec_id` tăng dần (`ASC`) | Hiển thị đủ 4 dòng dữ liệu theo thứ tự ID từ nhỏ đến lớn cùng các nút Sửa / Xóa | Đạt |
| 3 | Thêm công việc mới hợp lệ (`them.php`) | Tiêu đề: `"Nhớ ăn cơm"`, Mô tả: `"Phấn đấu mỗi ngày cố gắng ăn đủ 3 bữa đủ dinh dưỡng"`, Ưu tiên: `Thấp`, Trạng thái: `Đang làm`, để trống ngày bắt đầu và hạn | Lưu bản ghi mới vào MySQL, chuyển về `index.php` và báo thành công | Lưu thành công vào CSDL, hiển thị thông báo `"Thêm công việc mới thành công!"` | Đạt |
| 4 | Thêm công việc thiếu thông tin bắt buộc (`them.php`) | Bỏ trống ô `Tiêu đề (*)`, nhập mô tả và nhấn Lưu | Từ chối lưu, báo lỗi yêu cầu nhập tiêu đề | Hiển thị thông báo `"Tiêu đề công việc không được để trống."`, không lưu bản ghi rỗng | Đạt |
| 5 | Nhập dữ liệu ngày tháng sai logic (`them.php` / `sua.php`) | Ngày bắt đầu: `28/11/2026 10:00`, Hạn hoàn thành: `25/11/2026 10:00` (hạn sớm hơn ngày bắt đầu) | Từ chối lưu và thông báo lỗi kiểm tra ngày tháng | Hiển thị thông báo `"Hạn hoàn thành không được sớm hơn ngày bắt đầu."`, không ghi vào CSDL | Đạt |
| 6 | Sửa thông tin một bản ghi (`sua.php?id=4`) | Chọn bản ghi ID 4, sửa tiêu đề thành `"Dọn dẹp bàn học"`, mức ưu tiên `Trung bình`, trạng thái `Đang làm` | Chỉ cập nhật duy nhất bản ghi ID 4, các bản ghi khác giữ nguyên | Bản ghi ID 4 được cập nhật đúng thông tin mới, các dòng khác không đổi | Đạt |
| 7 | Xóa một bản ghi (`xoa.php`) | Nhấn nút `Xóa` ở bản ghi ID 3 và xác nhận trên hộp thoại | Gửi `POST` kèm `congviec_id = 3`, chỉ xóa đúng bản ghi ID 3 | Bản ghi ID 3 bị xóa khỏi bảng, các bản ghi còn lại giữ nguyên | Đạt |
| 8 | Xem danh sách khi bảng rỗng (`index.php`) | Xóa toàn bộ bản ghi trong bảng và tải lại trang `index.php` | Không phát sinh lỗi PHP/SQL, hiển thị thông báo danh sách trống | Hiển thị khung thông báo `"Danh sách công việc hiện đang trống..."` (sau đó đã import lại `database.sql`) | Đạt |