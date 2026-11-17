# BÀI TẬP NHÓM 04 (BTN_04) - PHÂN TÍCH & THIẾT KẾ CSDL, PHÁC THẢO UML

## 1. Thông tin chung
* **Học phần:** Phát triển ứng dụng Web (ICT0025) - Lớp K64 ĐH CNTT A
* **Nhóm thực hiện:** Nhóm 01
* **Đề tài:** Hệ thống Quản lý Công việc Cá nhân (Personal Task Management System)

---

## 2. Danh sách thành viên và đóng góp

| STT | Họ và tên | Vai trò | Nhiệm vụ & Đóng góp | Mức độ hoàn thành |
| :---: | :--- | :---: | :--- | :---: |
| 1 | **Vũ Đình Hiệu** | Nhóm trưởng | Quản lý repository GitHub, tổng hợp sản phẩm, rà soát cấu trúc bài nộp và nộp bài trên LMS. | 100% |
| 2 | **Quàng Thị Mai Lan** | Thành viên | Thiết kế CSDL chi tiết (ERD, chuẩn hóa), viết mã nguồn `quanLyCongViec.sql`, kiểm thử import CSDL và vẽ sơ đồ UML. | 100% |
| 3 | **VILASACK SONESAVANH** | Thành viên | Tham gia thảo luận yêu cầu bài toán, phân tích chức năng và hỗ trợ rà soát dữ liệu mẫu. | 100% |
| 4 | **KHAMPHAVANH VITHAKONE** | Thành viên | Tham gia thảo luận luồng nghiệp vụ, đối chiếu các ràng buộc dữ liệu và kiểm tra tài liệu thiết kế. | 100% |

---

## 3. Cấu trúc thư mục nộp bài (`BTN_04`)

```text
BTN_04/
├── Thiet_ke_CSDL/
│   └── Thiet_ke_CSDL.pdf       # Tài liệu phân tích bài toán, mô tả chi tiết 6 bảng dữ liệu và sơ đồ ERD
├── SQL/
│   └── quanLyCongViec.sql      # Mã nguồn tạo CSDL, bảng, ràng buộc khóa và dữ liệu mẫu kiểm thử (MySQL)
├── UML/
│   ├── Use_Case.png            # Sơ đồ Use Case tổng quát của hệ thống
│   └── Activity_Diagram.png    # Sơ đồ hoạt động luồng thêm và quản lý công việc
└── README.md                   # Thông tin nhóm, đề tài và bảng phân công đóng góp