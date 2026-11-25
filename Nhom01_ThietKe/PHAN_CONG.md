# BẢNG PHÂN CÔNG THIẾT KẾ VÀ LÀM BÀI CÁ NHÂN
**Đề tài:** Quản lý công việc cá nhân  
**Cơ sở dữ liệu:** `quanly_congviec` (MySQL 8.0+, `utf8mb4`, `InnoDB`)  
**Thành viên nhóm:** Vũ Đình Hiệu, Quàng Thị Mai Lan, VILASACK SONESAVANH, KHAMPHAVANH VITHAKONE

| Thành viên | Việc thiết kế nhóm | Phần dữ liệu làm bài cá nhân | Sản phẩm; người phối hợp |
| :--- | :--- | :--- | :--- |
| Vũ Đình Hiệu | Thống nhất khung thiết kế hệ thống chung, thiết kế bảng `nguoidung`, rà soát tính thống nhất tài liệu và đóng gói nộp bài | Quản lý người dùng (`nguoidung`) | Sơ đồ liên quan tài khoản, phần SQL bảng `nguoidung` và bài CRUD người dùng; phối hợp với Quàng Thị Mai Lan |
| Quàng Thị Mai Lan | Thiết kế bảng `congviec` và bảng liên kết `congviec_nhan`, soạn tệp `database.sql` và dữ liệu giả lập, vẽ các sơ đồ UML và mô tả chức năng cốt lõi | Quản lý công việc (`congviec`) và liên kết nhãn (`congviec_nhan`) | Sơ đồ UML, `database.sql` và bài CRUD công việc; phối hợp với Vũ Đình Hiệu và KHAMPHAVANH VITHAKONE |
| KHAMPHAVANH VITHAKONE | Thiết kế bảng `duan` và `nhan`, đối chiếu quan hệ phân loại công việc theo dự án và nhãn | Quản lý dự án (`duan`) và nhãn (`nhan`) | Sơ đồ, phần SQL bảng `duan`, `nhan`, `congviec_nhan` và bài CRUD dự án/nhãn; phối hợp với Quàng Thị Mai Lan và VILASACK SONESAVANH |
| VILASACK SONESAVANH | Thiết kế bảng `nhac_nho`, sơ đồ triển khai/tuần tự liên quan nhắc việc và kiểm tra import tệp `database.sql` vào CSDL trống | Quản lý nhắc nhở (`nhac_nho`) | Sơ đồ, phần SQL bảng `nhac_nho` và bài CRUD nhắc nhở; phối hợp kiểm thử chéo với cả nhóm |