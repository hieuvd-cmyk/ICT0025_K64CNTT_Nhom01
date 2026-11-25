# THIẾT KẾ HỆ THỐNG — QUẢN LÝ CÔNG VIỆC CÁ NHÂN (ĐỀ TÀI A6)

## 1. Thông tin chung
- **Tên nhóm:** Nhóm 01 (Lớp K64 ĐH CNTT A — Học phần ICT0025)
- **Đề tài:** Hệ thống Quản lý Công việc Cá nhân (`A6-QuanLyCongViecCaNhan`)
- **Mục tiêu tài liệu:** Bản thiết kế hệ thống chung (mô tả chức năng, cơ sở dữ liệu và các sơ đồ UML) làm cơ sở để các thành viên thực hiện bài CRUD cá nhân và phát triển ứng dụng web hoàn chỉnh bằng PHP (PDO) + MySQL.

## 2. Danh sách thành viên

| STT | Họ và tên | Vai trò / Phụ trách chính |
| :---: | :--- | :--- |
| 1 | **Vũ Đình Hiệu** | Trưởng nhóm — Hệ thống chung & quản lý người dùng (`nguoidung`) |
| 2 | **Quàng Thị Mai Lan** | Phân hệ quản lý công việc (`congviec`, `congviec_nhan`) & thiết kế CSDL lõi |
| 3 | **KHAMPHAVANH VITHAKONE** | Phân hệ phân loại dự án (`duan`) và nhãn (`nhan`) |
| 4 | **VILASACK SONESAVANH** | Phân hệ nhắc nhở (`nhac_nho`), kiểm thử import SQL & theo dõi tiến độ |

*(Chi tiết phân công và ghi nhận đóng góp xem thêm tại `PHAN_CONG.md` và `DONG_GOP.md`.)*

## 3. Cấu trúc thư mục nộp bài (`Nhom01_ThietKe/`)

```text
Nhom01_ThietKe/
├── ThietKe.pdf         # Tài liệu thiết kế tổng hợp (mô tả, CSDL, các sơ đồ UML)
├── database.sql        # Kịch bản tạo CSDL, 6 bảng, ràng buộc và dữ liệu giả lập
├── README.md           # Giới thiệu nhóm, hướng dẫn cài đặt CSDL và xem sơ đồ
├── PHAN_CONG.md        # Bảng phân công thiết kế và bài CRUD cá nhân
├── DONG_GOP.md         # Ghi nhận đóng góp thực tế, kiểm tra chéo và sử dụng AI
└── diagrams/           # Mã nguồn PlantUML (.puml) và ảnh xuất (.png) của 6 sơ đồ UML
```

## 4. Phạm vi và chức năng chính
- **Đối tượng sử dụng:** Người dùng cá nhân đã đăng ký/đăng nhập, quản lý dữ liệu thuộc tài khoản của mình.
- **Chức năng thiết kế:**
  - Đăng ký, đăng nhập tài khoản.
  - Tạo, xem, sửa, xóa dự án cá nhân (`duan`).
  - Thêm, xem, sửa, xóa công việc (`congviec`), theo dõi trạng thái và mức độ ưu tiên.
  - Phân loại công việc bằng nhãn (`nhan`, `congviec_nhan`).
  - Thiết lập, xem và hủy nhắc nhở (`nhac_nho`).
  - Xem, tìm kiếm và lọc danh sách công việc.

## 5. Hướng dẫn cài đặt và kiểm thử CSDL (`database.sql`)
- **Hệ quản trị CSDL:** MySQL 8.0+ (bộ ký tự `utf8mb4`, engine `InnoDB`).
- **Tên cơ sở dữ liệu:** `quanly_congviec` (gồm 6 bảng: `nguoidung`, `duan`, `nhan`, `congviec`, `congviec_nhan`, `nhac_nho`).
- **Cách import trên phpMyAdmin (XAMPP):**
  1. Khởi động **Apache** và **MySQL** trong XAMPP Control Panel.
  2. Truy cập `http://localhost/phpmyadmin`, chọn tab **Import** (Nhập).
  3. Chọn tệp `database.sql` trong thư mục `Nhom01_ThietKe/` và nhấn **Import** (tệp đã có sẵn lệnh `CREATE DATABASE IF NOT EXISTS` và dữ liệu mẫu, không chứa `DROP DATABASE`).
  4. Kiểm tra đủ 6 bảng, khóa chính/khóa ngoại và dữ liệu giả lập sau khi chạy thành công.

## 6. Các sơ đồ UML (Tệp nguồn có thể chỉnh sửa)

Toàn bộ mã nguồn PlantUML (`.puml`) và ảnh xuất (`.png`) được lưu trong thư mục `diagrams/` theo đúng thứ tự của tài liệu `ThietKe.pdf` (có thể mở trực tiếp các tệp `.puml` bằng PlantUML trên VS Code hoặc trình biên tập PlantUML trực tuyến để chỉnh sửa).

### 1. Use Case
Người dùng tương tác với các chức năng chính trong ranh giới hệ thống. *(Nguồn: `diagrams/01_Use_Case.puml`)*
![Use Case](diagrams/01_Use_Case.png)

### 2. Activity - Thêm công việc
Luồng từ mở biểu mẫu, nhập dữ liệu, kiểm tra hợp lệ đến lưu và thông báo kết quả. *(Nguồn: `diagrams/02_Activity_AddTask.puml`)*
![Activity - Thêm công việc](diagrams/02_Activity_AddTask.png)

### 3. Sequence - Thêm công việc
Trao đổi giữa người dùng, trình duyệt, xử lý PHP, mô hình dữ liệu và MySQL; có kết quả trả về. *(Nguồn: `diagrams/03_Sequence_AddTask.puml`)*
![Sequence - Thêm công việc](diagrams/03_Sequence_AddTask.png)

### 4. Class
Các lớp nghiệp vụ tương ứng với sáu bảng; thể hiện thuộc tính, phương thức và quan hệ. *(Nguồn: `diagrams/04_Class_Diagram.puml`)*
![Class](diagrams/04_Class_Diagram.png)

### 5. State - Công việc
Đối tượng Công việc có các trạng thái Chưa làm, Đang làm, Hoàn thành; sự kiện bắt đầu, hoàn tất, làm lại làm thay đổi trạng thái. *(Nguồn: `diagrams/05_State_Task.puml`)*
![State - Công việc](diagrams/05_State_Task.png)

### 6. Deployment
Trình duyệt gửi HTTP/HTTPS tới Apache/PHP; ứng dụng PHP kết nối MySQL. *(Nguồn: `diagrams/06_Deployment.puml`)*
![Deployment](diagrams/06_Deployment.png)