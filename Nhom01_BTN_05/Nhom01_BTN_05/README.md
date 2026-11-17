# BÀI TẬP NHÓM 05 – THỰC HÀNH PHP & MYSQL (INSERT, SELECT, PREPARE)

## 1. Thông tin chung
* **Môn học:** Lập trình ứng dụng Web (`ICT0025`)
* **Lớp:** K64 ĐH CNTT A – Trường Đại học Tây Bắc
* **Nhóm:** Nhóm 01
* **Đề tài nhóm (A6):** Hệ thống quản lý công việc cá nhân
* **Bảng:** `congviec`

---

## 2. Phân công nhiệm vụ thành viên

| STT | Họ và tên | Vai trò / Phụ trách chính | Tệp thực hiện | Người kiểm tra chéo (Review & Test) |
| :---: | :--- | :--- | :--- | :--- |
| 1 | **Vũ Đình Hiệu** | Nhóm trưởng, điều hướng gốc, giao diện & xử lý thêm dữ liệu (`POST`, Validation, `PREPARE INSERT`) | `index.php`, `add.php`, `Style.css` | Quàng Thị Mai Lan |
| 2 | **Quàng Thị Mai Lan** | Thiết lập kết nối CSDL MySQL (`mysqli`), tổng hợp tài liệu `README.md` | `DB.php`, `README.md` | Vũ Đình Hiệu |
| 3 | **Vilasack Sonesavanh** | Xây dựng trang chủ và điều hướng chức năng hệ thống | `Home.php` | Khamphavanh Vithakone |
| 4 | **Khamphavanh Vithakone** | Truy vấn hiển thị danh sách (`SELECT`, vòng lặp `foreach`, `htmlspecialchars`) | `List.php` | Vilasack Sonesavanh |

*(Ghi chú: Các thành viên thực hiện đổi chéo người viết và người kiểm tra ở Tiết 2, đồng thời mỗi người chịu trách nhiệm giải thích một phần trong luồng: **Form $\rightarrow$ PHP $\rightarrow$ MySQL $\rightarrow$ Trang kết quả** ở Tiết 3).*

---

## 3. Cấu trúc thư mục (`BTN_05`)

```text
BTN_05/
├── index.php       # Điểm truy cập mặc định / điều hướng vào hệ thống
├── DB.php          # Cấu hình và khởi tạo kết nối CSDL quanly_congviec
├── Home.php        # Trang chủ điều hướng chức năng
├── add.php         # Biểu mẫu nhập liệu, kiểm tra dữ liệu và thêm bằng PREPARE
├── List.php        # Truy vấn SELECT và hiển thị danh sách (có escape HTML)
├── Style.css       # Định dạng giao diện cho các trang
└── README.md       # Tài liệu mô tả, phân công và kết quả kiểm thử