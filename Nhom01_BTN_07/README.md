# BÀI TẬP NHÓM 07 (BTN_07) — TÌM HIỂU VÀ THẢO LUẬN VỀ CRUD, API VÀ MVC

## 1. Thông tin chung
* **Nhóm thực hiện:** Nhóm 01
* **Lớp:** K64 ĐH CNTT A — Học phần Lập trình ứng dụng Web (`ICT0025`)
* **Đề tài nhóm:** Hệ thống Quản lý Công việc Cá nhân (`A6-QuanLyCongViecCaNhan`)
* **Ngày hoàn thành:** 26/11/2026
* **Mục tiêu:** Tìm hiểu nền tảng lý thuyết và thảo luận định hướng áp dụng ba chủ đề cốt lõi trong phát triển ứng dụng web hiện đại theo trình tự **CRUD → API → MVC**, làm cơ sở thống nhất trước khi nhóm tiến hành ghép nối các phân hệ cá nhân thành hệ thống hoàn chỉnh.

## 2. Danh sách thành viên và phân công thảo luận

| STT | Họ và tên | Mã sinh viên | Phân hệ phụ trách (Đề tài A6) | Nhiệm vụ thảo luận BTN_07 |
| :---: | :--- | :---: | :--- | :--- |
| 1 | **Vũ Đình Hiệu** | 2023A0874 | Trưởng nhóm (`nguoidung`) | Tìm hiểu kiến trúc MVC, đề xuất cấu trúc thư mục dự án và quy ước ghép mã nguồn |
| 2 | **Quàng Thị Mai Lan** | 2023A0892 | Thiết kế CSDL lõi (`congviec`, `congviec_nhan`) | Tìm hiểu chuẩn CRUD an toàn (PDO/MySQLi), biên tập và rà soát đồng bộ toàn bộ tài liệu |
| 3 | **KHAMPHAVANH VITHAKONE** | 2023AN090 | Phân hệ `duan`, `nhan` | Tìm hiểu nguyên tắc RESTful API, ánh xạ phương thức HTTP, JSON và danh mục endpoint A6 |
| 4 | **VILASACK SONESAVANH** | 2023AN102 | Phân hệ `nhac_nho` | Tìm hiểu bảng mã trạng thái HTTP, yêu cầu bảo mật/kiểm thử API và kiểm tra đóng gói nộp bài |

*(Ghi chú: Nhóm có thể điền bổ sung mã sinh viên của các thành viên còn trống trước khi chốt bản nộp cuối cùng.)*

## 3. Cấu trúc thư mục sản phẩm (`BTN_07/` và `Nhom01_BTN_07.zip`)

```text
BTN_07/
├── README.md     # Thông tin nhóm, phân công, mục lục và tổng hợp kết quả thảo luận
├── CRUD.md       # Tìm hiểu lý thuyết CRUD (PHP – MySQL) và định hướng áp dụng cho A6
├── API.md        # Tìm hiểu kiến trúc RESTful API, JSON, mã HTTP và thiết kế tài nguyên A6
└── MVC.md        # Tìm hiểu mô hình MVC, liên hệ Framework và phương án tổ chức dự án A6
```

### Liên kết đọc nhanh trên GitHub
1. **[CRUD.md](./CRUD.md)** — Thao tác dữ liệu nền tảng (*Create, Read, Update, Delete*) và các quy chuẩn bảo mật.
2. **[API.md](./API.md)** — Chuẩn hóa giao tiếp dữ liệu giữa máy khách và máy chủ theo kiến trúc RESTful.
3. **[MVC.md](./MVC.md)** — Tổ chức cấu trúc mã nguồn tách lớp (*Model – View – Controller*) cho ứng dụng web.

## 4. Tóm tắt kết quả thảo luận theo mạch CRUD → API → MVC

Sau khi nghiên cứu giáo trình *Lập trình ứng dụng Web* (Chương 3, Chương 4 và Chương 5) và đối chiếu trực tiếp với lược đồ 6 bảng của đề tài A6 (`nguoidung`, `duan`, `congviec`, `nhan`, `congviec_nhan`, `nhac_nho`), Nhóm 01 thống nhất các nội dung trọng tâm sau:

### 4.1. Giai đoạn 1 — CRUD (`CRUD.md`)
* **Vai trò:** Giải quyết bài toán nền tảng *"Làm gì với dữ liệu?"* thông qua bốn thao tác Thêm (`INSERT`), Đọc (`SELECT`), Sửa (`UPDATE`) và Xóa (`DELETE`).
* **Thống nhất kỹ thuật:** Ưu tiên dùng **PDO** (hướng đối tượng, hỗ trợ ngoại lệ rõ ràng, đồng bộ với bài tập cá nhân) trên nền bảng mã `utf8mb4` và engine `InnoDB`.
* **Nguyên tắc an toàn bắt buộc:** Dùng *Prepared Statement* chống SQL Injection, kiểm tra dữ liệu phía máy chủ (*server-side validation*), lọc đầu ra HTML chống XSS, gửi mọi thao tác thay đổi dữ liệu qua `POST` kết hợp mẫu chuyển hướng PRG, luôn đặt điều kiện `WHERE` theo khóa chính cùng chủ sở hữu (`nguoidung_id`), và phân biệt rõ xóa vật lý với xóa mềm.

### 4.2. Giai đoạn 2 — RESTful API (`API.md`)
* **Vai trò:** Giải quyết bài toán *"Các hệ thống trao đổi dữ liệu với nhau như thế nào?"* bằng cách tách biệt dữ liệu thô (JSON) khỏi giao diện HTML.
* **Thống nhất thiết kế:** Áp dụng bốn nguyên tắc REST (*Resources*, *Stateless*, *Uniform Interface*, *Representations*); đặt URL theo danh từ số nhiều (`/api/v1/congviec`, `/api/v1/duan`, `/api/v1/nhan`, `/api/v1/nhac-nho`), ánh xạ đúng phương thức HTTP (`GET`, `POST`, `PUT`, `PATCH`, `DELETE`) và phản hồi chuẩn theo mã trạng thái HTTP (`200`, `201`, `204`, `400`, `401`, `403`, `404`, `409`, `422`, `500`).
* **Bảo mật & mở rộng:** Đảm bảo phản hồi JSON thuần, kiểm thử độc lập từng endpoint trước khi nối giao diện (AJAX/`fetch`), và định hướng dùng token xác thực (JWT/OAuth2) qua HTTPS khi mở rộng thực tế.

### 4.3. Giai đoạn 3 — Mô hình MVC (`MVC.md`)
* **Vai trò:** Giải quyết bài toán *"Tổ chức mã nguồn như thế nào cho khoa học và dễ làm việc nhóm?"* bằng nguyên tắc tách biệt mối quan tâm (*Separation of Concerns*).
* **Thống nhất cấu trúc:** Tổ chức dự án A6 theo ba lớp rõ ràng bằng PHP thuần — **Model** (chỉ xử lý dữ liệu và truy vấn CSDL), **View** (chỉ hiển thị HTML hoặc JSON, không chứa SQL) và **Controller** (nhận yêu cầu, kiểm tra đăng nhập/quyền sở hữu, validate dữ liệu và điều phối).
* **Lợi ích dài hạn:** Giúp cả 4 thành viên làm việc song song trên 4 phân hệ riêng biệt mà hạn chế xung đột mã trên GitHub, đồng thời tạo nền tảng trực tiếp để tiếp cận các PHP Framework phổ biến như **Laravel**, **Symfony** hay **CodeIgniter 4**.

## 5. Danh mục kiểm tra trước khi nộp sản phẩm trên LMS
* [x] Thư mục `BTN_07/` trên repo GitHub chứa đầy đủ 4 tệp `.md`: `README.md`, `CRUD.md`, `API.md`, `MVC.md`.
* [x] Tệp nén `Nhom01_BTN_07.zip` có cấu trúc và nội dung đồng bộ hoàn toàn với thư mục `BTN_07/` trên GitHub.
* [x] Đã kiểm tra liên kết repo GitHub ở chế độ công khai (*Public*) hoặc đã chia sẻ quyền truy cập cho giảng viên.