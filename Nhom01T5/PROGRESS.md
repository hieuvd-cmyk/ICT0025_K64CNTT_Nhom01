# Báo cáo kết quả thực hành - Nhóm 01 (Lớp K64 CNTT A)
**Ngày thực hành:** 05/11/2026

## 1. Thành viên nhóm và phân công
- **Vũ Đình Hiệu** (Nhóm trưởng): Tích hợp hệ thống vào project V0, quản lý Git/GitHub repo.
- **KHAMPHAVANH VITHAKONE & 
VILASACK SONESAVANH**: Thực hiện Nhiệm vụ 2 (if/else và switch) và viết kiểm thử.
- **Quàng Thị Mai Lan & Vũ Đình Hiệu**: Thực hiện Nhiệm vụ 3 (for và while) và tổng hợp tài liệu.

## 2. Kết quả thảo luận nhiệm vụ 1 (Ôn tập ví dụ A - D)
- **Ví dụ A (if/else):** Điểm 5 (Đạt), 6.5 (Khá/Giỏi tùy thang điểm, thuộc nhánh điều kiện tương ứng), 8 (Giỏi). Các nhánh phân rã chính xác theo biểu thức điều kiện logic.
- **Ví dụ B (switch):** Trạng thái 1, 2 khớp các case tường minh; trạng thái 9 rơi vào `default`. Nếu bỏ `break` sau `case 2`, kết quả in ra sẽ bị dồn chuỗi của các case phía sau.
- **Ví dụ C & D (Vòng lặp):** Phân tích rõ số lần lặp, biến đếm. Đổi phép trừ thành phép cộng trong điều kiện bước tiến khiến biến đếm xa dần giá trị dừng, gây ra vòng lặp vô hạn.

## 3. Ghi chép Nhiệm vụ 2 & 3
- Đã hoàn thành các tệp PHP riêng biệt cho `if/else`, `switch`, `for`, và `while`.
- Đã kiểm tra các giá trị biến ($trangThai = 1, 2, 9$ và $soLuong = 0, 1, 5$).

## 4. Bảng kiểm thử tích hợp (Nhiệm vụ 4)
| Đầu vào (Input) | Kết quả mong đợi | Kết quả thực tế | Trạng thái |
| :--- | :--- | :--- | :--- |
| `$trangThai = 1`, `$soLuong = 0` | Hiển thị nhãn "Mới tạo", không in công việc | Khớp mong đợi | Đạt |
| `$trangThai = 2`, `$soLuong = 1` | Hiển thị nhãn "Đang xử lý", in 1 công việc | Khớp mong đợi | Đạt |
| `$trangThai = 9`, `$soLuong = 5` | Hiển thị nhãn "Không xác định", in 5 công việc | Khớp mong đợi | Đạt |
## 5. Hướng dẫn cấu hình và chạy dự án
1. Yêu cầu môi trường: Cài đặt sẵn ứng dụng XAMPP (hỗ trợ Apache và PHP).
2. Cài đặt thư mục:
- Di chuyển toàn bộ thư mục dự án vào thư mục gốc của XAMPP: (hoặc thư mục cài đặt tương ứng trên máy của bạn).\xampp\htdocs\Nhom01T5
3. Chạy ứng dụng:
- Khởi động dịch vụ Apache trong bảng điều khiển XAMPP Control Panel.
- Mở trình duyệt web và truy cập đường dẫn:
http://localhost/Nhom01T5
- Nhấn vào tên các file bài tập tương ứng để xem kết quả trực tiếp trên trình duyệt.