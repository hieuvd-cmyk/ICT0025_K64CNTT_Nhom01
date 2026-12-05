# BÁO CÁO BÀI TẬP CÁ NHÂN — LẬP TRÌNH ỨNG DỤNG WEB

- **Họ và tên:** Quàng Thị Mai Lan
- **Mã sinh viên:** 2023A0892
- **Lớp:** K64 ĐH CNTT A — Học phần Lập trình ứng dụng Web (ICT0025)
- **Nhóm:** Nhóm 01 — Đề tài A6: Hệ thống Quản lý Công việc Cá nhân (`A6-QuanLyCongViecCaNhan`)

## 1. Phần việc được phân công và dữ liệu quản lý
- Theo phân công của Nhóm 01 (`PHAN_CONG.md`), sinh viên phụ trách phân hệ quản lý công việc (`congviec`, `congviec_nhan`) và thiết kế cơ sở dữ liệu lõi.
- Trong bài tập cá nhân (xây dựng ứng dụng CRUD độc lập cho một loại dữ liệu), sinh viên quản lý bảng **`congviec`** gồm các trường:
  - `congviec_id` (`INT`, khóa chính tự tăng `AUTO_INCREMENT`)
  - `tieude` (`VARCHAR(200)`, tiêu đề công việc, bắt buộc nhập)
  - `mota` (`TEXT`, mô tả chi tiết công việc, cho phép `NULL`)
  - `mucuutien` (`ENUM('Thấp', 'Trung bình', 'Cao')`, mặc định `'Trung bình'`)
  - `trangthai` (`ENUM('Chưa làm', 'Đang làm', 'Hoàn thành')`, mặc định `'Chưa làm'`)
  - `ngaybatdau` (`DATETIME`, thời điểm bắt đầu, cho phép `NULL`)
  - `hanhoanthanh` (`DATETIME`, hạn hoàn thành, cho phép `NULL`)

## 2. Các tệp, chức năng tự thực hiện và quá trình kiểm tra, sửa lỗi
- **Khởi tạo cơ sở dữ liệu (`database.sql`):** Tách riêng bảng `congviec` từ thiết kế CSDL chung 6 bảng của nhóm sang cơ sở dữ liệu độc lập `btcn_congviec` (lược bỏ 2 khóa ngoại `nguoidung_id` và `duan_id` để chạy độc lập 1 bảng không lỗi tham chiếu), thêm sẵn 4 bản ghi giả mẫu và import kiểm tra thành công trên phpMyAdmin.
- **Kết nối CSDL và xây dựng 4 chức năng CRUD bằng PHP (PDO):**
  - `config.php` và `config.example.php`: Cấu hình kết nối trực tiếp tới MySQL qua `PDO` (bật `ERRMODE_EXCEPTION`, tắt `EMULATE_PREPARES`, không chứa mật khẩu thật).
  - `index.php`: Truy vấn danh sách công việc theo thứ tự `congviec_id` tăng dần (`ASC`), lọc dữ liệu đầu ra bằng `htmlspecialchars()` và hiển thị thông báo rõ ràng khi danh sách trống.
  - `them.php` và `sua.php`: Xây dựng biểu mẫu thêm mới và cập nhật 1 bản ghi theo `congviec_id`; kiểm tra hợp lệ phía PHP (tiêu đề không rỗng và tối đa 200 ký tự, giá trị `ENUM` hợp lệ, hạn hoàn thành không sớm hơn ngày bắt đầu) và lưu bằng Prepared Statement.
  - `xoa.php`: Kiểm tra phương thức `POST` và tham số `congviec_id` trước khi xóa duy nhất 1 bản ghi bằng câu lệnh có điều kiện `WHERE congviec_id = ?`.
- **Các vấn đề đã phát hiện và tự xử lý khi chạy thử:**
  1. *Tạo nhầm bảng trong CSDL chung của nhóm (`quanly_congviec`):* Đã tách sang CSDL riêng `btcn_congviec` để đảm bảo mỗi sinh viên dùng CSDL độc lập.
  2. *Danh sách hiển thị ngược từ dưới lên trên:* Sửa câu truy vấn trong `index.php` từ `ORDER BY congviec_id DESC` thành `ORDER BY congviec_id ASC` để thứ tự ID hiển thị xuôi từ trên xuống.
  3. *Kiểm tra hiện tượng nhảy số ID sau khi xóa và thêm mới:* Kiểm tra lại cấu trúc bảng trong phpMyAdmin và xác nhận đây là cơ chế `AUTO_INCREMENT` mặc định của MySQL sau khi xóa bản ghi cũ, không phải lỗi xử lý dữ liệu.

## 3. Khai báo sử dụng AI
- **Công cụ AI đã sử dụng:** Google Gemini.
- **Các câu hỏi chính đã hỏi AI:**
  1. Cách tách riêng 1 bảng `congviec` từ thiết kế CSDL 6 bảng của nhóm để import vào CSDL trống mà không gặp lỗi khóa ngoại.
  2. Cách tổ chức các tệp PHP CRUD sử dụng `PDO`, Prepared Statement, `htmlspecialchars()` và xóa dữ liệu an toàn qua phương thức `POST`.
  3. Cách sửa thứ tự sắp xếp danh sách công việc từ giảm dần (`DESC`) sang tăng dần (`ASC`) trong `index.php`.
- **Phần đã dùng / giữ nguyên:** Cấu trúc kết nối `PDO` trong `config.php`, cú pháp Prepared Statement và hàm kiểm tra điều kiện hợp lệ giữa `ngaybatdau` và `hanhoanthanh`.
- **Phần sinh viên tự chỉnh sửa và kiểm tra:** Tự tạo thư mục dự án, biên tập nội dung và dữ liệu mẫu tiếng Việt trong `database.sql`, import kiểm tra trên phpMyAdmin, chỉnh sửa sắp xếp `ASC` trong `index.php`, trực tiếp chạy thử 8 kịch bản trên trình duyệt Cốc Cốc (danh sách có dữ liệu/rỗng, thêm hợp lệ/bỏ trống tiêu đề/sai ngày hạn, sửa 1 dòng, xóa 1 dòng) và đối chiếu lại từng bản ghi trong MySQL.