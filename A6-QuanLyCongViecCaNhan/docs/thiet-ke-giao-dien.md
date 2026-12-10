# Thiết kế giao diện - Phân hệ Phân loại (Dự án & Nhãn)

**Người phụ trách:** Thành viên 3 - Vị Tha Kon
**Đề tài:** Quản lý công việc cá nhân (ứng dụng "Sổ việc")

## 1. Mục tiêu thiết kế
- Người dùng nhận ra dự án và nhãn của mình ngay khi nhìn qua, nhờ màu sắc.
- Thao tác thêm, sửa, xóa ít bước nhất có thể, có xác nhận trước khi xóa.
- Giao diện sáng, gọn, dễ đọc tiếng Việt; dùng được trên điện thoại và máy tính.

## 2. Ý tưởng chủ đạo
Giao diện lấy hình ảnh **cuốn sổ tay có tab màu** làm gốc: mỗi dự án là một dòng có "gáy" màu bên trái, mỗi nhãn là một thẻ màu hình viên thuốc. Màu do người dùng chọn là điểm nhấn duy nhất của trang, các thành phần còn lại giữ trung tính.

## 3. Bảng màu
| Tên | Mã màu | Dùng cho |
|---|---|---|
| Mực (ink) | `#14212B` | Chữ chính, nền thanh bên |
| Mực nhạt | `#3C4A55` | Chữ phụ, nút viền |
| Xám phụ | `#66757F` | Mô tả, chú thích |
| Giấy (paper) | `#F2F5F3` | Nền trang |
| Mặt phẳng | `#FFFFFF` | Dòng dự án, ô nhập, hộp thoại |
| Đường kẻ | `#DCE3DF` | Viền, đường phân cách |
| Xanh chính | `#0E7C66` | Nút chính, liên kết, trạng thái đang chọn |
| Đỏ cảnh báo | `#B3261E` | Nút xóa, thông báo lỗi |

## 4. Kiểu chữ
- Font **Be Vietnam Pro** (Google Fonts), thiết kế riêng để hiển thị tiếng Việt có dấu rõ ràng.
- Cỡ chữ nội dung 15px, tiêu đề trang 28px, tiêu đề mục 17.6px; dòng cao 1.6.
- Font dự phòng: `system-ui`, `Segoe UI`, `Roboto`.

## 5. Bố cục chung (layout)
```
+-----------+----------------------------------------+
| Thanh bên | Tiêu đề trang          [Nút hành động] |
| (232px)   |----------------------------------------|
|  Sổ việc  | Thông báo (nếu có)                     |
|  Tổng quan| Nội dung trang                         |
|  Công việc|                                        |
|  Dự án    |                                        |
|  Nhãn     |                                        |
+-----------+----------------------------------------+
```
- `header.php`: mở HTML, nạp font, `style.css` và CSS riêng của trang, hiển thị thông báo flash.
- `sidebar.php`: thanh điều hướng, tự đánh dấu mục đang mở theo URL.
- `footer.php`: đóng khung, hộp thoại xác nhận xóa dùng chung, nạp JavaScript.
- Dưới 820px, thanh bên chuyển thành thanh ngang ở đầu trang.

## 6. Các trang của phân hệ
| Trang | File | Nội dung chính |
|---|---|---|
| Danh sách dự án | `projects/index.php` | Ô tìm theo tên, danh sách dòng dự án (tên, mô tả, số công việc), nút Sửa/Xóa |
| Thêm dự án | `projects/create.php` | Tên, mô tả (đếm ký tự, tối đa 500), chọn màu |
| Sửa dự án | `projects/edit.php` | Giống trang thêm, điền sẵn dữ liệu cũ |
| Quản lý nhãn | `tags/index.php` | Form thêm nhãn nhanh, danh sách nhãn, hộp thoại sửa nhãn |

## 7. Thành phần giao diện
- **Nút:** chính (xanh), phụ (viền), nguy hiểm (đỏ). Tên nút nói rõ việc sẽ xảy ra: "Lưu dự án", "Thêm nhãn", "Xóa".
- **Ô nhập:** nhãn nằm phía trên ô; lỗi hiện ngay dưới ô bằng chữ đỏ và viền đỏ.
- **Thông báo flash:** xanh khi thành công, đỏ khi thất bại, hiện đầu trang sau khi chuyển trang.
- **Trạng thái trống:** có tiêu đề, một câu hướng dẫn và nút hành động.
- **Hộp thoại xác nhận xóa:** dùng thẻ `<dialog>`, nút "Giữ lại" ở bên trái để tránh xóa nhầm.

## 8. Hành vi tương tác (project.js)
1. Lọc dự án theo tên ngay khi gõ, cập nhật số lượng hiển thị.
2. Chọn màu nhanh từ 6 ô màu gợi ý hoặc bảng chọn màu của trình duyệt.
3. Đếm ký tự ô mô tả.
4. Kiểm tra tên không để trống trước khi gửi form (máy chủ vẫn kiểm tra lại).
5. Xác nhận trước khi xóa dự án hoặc nhãn.
6. Sửa nhãn trong hộp thoại, không cần chuyển trang.

## 9. Khả năng truy cập và tương thích
- Có liên kết "Bỏ qua điều hướng", viền focus rõ khi dùng bàn phím.
- Ô nhập đều có `label`; thông báo lỗi gắn với ô qua `aria-describedby`.
- Mục điều hướng hiện tại có `aria-current="page"`.
- Tôn trọng `prefers-reduced-motion`.
- Responsive: bố cục đổi sang một cột dưới 820px.

## 10. Quy ước đặt tên class CSS
- Thành phần chung nằm trong `style.css`: `.btn`, `.input`, `.field`, `.flash`, `.empty`, `.dialog`.
- Thành phần riêng của phân hệ nằm trong `projects.css`: `.project-*`, `.tag-*`, `.swatch`.
- Màu của từng dự án/nhãn truyền qua biến CSS `--c` đặt ngay trên phần tử.

## 11. Giả định cần thống nhất với nhóm
- Máy chủ trỏ thư mục gốc vào `public/`, nên đường dẫn tài nguyên là `/assets/...` (hoặc thêm `BASE_URL` nếu chạy trong thư mục con).
- Controller cha có hàm `view()` truyền dữ liệu vào view.
- Session lưu `user_id` và (tùy chọn) `user_name` để hiển thị trên thanh bên.
- Đường dẫn cần khai báo trong `routes/web.php`:

| Phương thức | Đường dẫn | Hành động |
|---|---|---|
| GET | `/projects` | `ProjectController@index` |
| GET | `/projects/create` | `ProjectController@create` |
| POST | `/projects/store` | `ProjectController@store` |
| GET | `/projects/edit/{id}` | `ProjectController@edit` |
| POST | `/projects/update/{id}` | `ProjectController@update` |
| POST | `/projects/delete/{id}` | `ProjectController@delete` |
| GET | `/tags` | `TagController@index` |
| POST | `/tags/store` | `TagController@store` |
| POST | `/tags/update/{id}` | `TagController@update` |
| POST | `/tags/delete/{id}` | `TagController@delete` |
