# Cấu trúc mã nguồn sau khi tách chức năng

Dự án vẫn chạy qua `public/index.php`; các chức năng hiện có được giữ nguyên và chỉ tổ chức lại thành các module nhỏ.

## Cấu trúc chính

- `app/init.php`: khởi tạo session, kết nối CSDL và các hàm dùng chung.
- `app/actions.php`: bộ nạp các xử lý chức năng.
- `app/actions/`: mỗi nhóm nghiệp vụ xử lý POST/AJAX riêng.
  - `auth.php`: đăng ký, đăng nhập, đăng xuất.
  - `profile.php`: tải ảnh đại diện.
  - `tasks.php`: thêm, sửa, xóa và đổi trạng thái công việc.
  - `data.php`: nhập CSV, xuất CSV.
  - `admin.php`: kiểm tra quyền truy cập quản trị.
- `app/views.php`: điều phối trang giao diện.
- `app/views/`: giao diện chia theo nhóm.
  - `auth/`: đăng nhập, đăng ký.
  - `tasks/`: danh sách, biểu mẫu công việc, nhập CSV.
  - `admin/`: nhật ký, quản lý tài khoản.
  - `profile.php`: hồ sơ cá nhân.
- `app/layout.php`: khung giao diện chung.
- `config/`: cấu hình kết nối.
- `database/`: câu lệnh tạo CSDL.
- `public/assets/`: CSS, JavaScript và tài nguyên tĩnh.

## Cách thêm chức năng mới

1. Thêm xử lý POST/AJAX vào file nghiệp vụ phù hợp trong `app/actions/` (hoặc tạo file mới và đăng ký trong `app/actions.php`).
2. Tạo giao diện trong `app/views/`.
3. Khai báo đường dẫn trang trong `$viewMap` ở `app/views.php`.
4. Nếu cần CSS/JavaScript riêng, đặt trong `public/assets/css/` hoặc `public/assets/js/`.

## Chạy dự án

Giữ nguyên cấu hình CSDL trong `config/config.php`, import `database/quanly_congviec.sql`, sau đó cấu hình web server trỏ document root vào thư mục `public`.

## Mô-đun A6 được bổ sung

- `app/actions/projects.php`: CRUD dự án (`duan`).
- `app/actions/labels.php`: CRUD nhãn (`nhan`).
- `app/actions/task_labels.php`: gắn/bỏ nhãn cho công việc qua `congviec_nhan`, có transaction và kiểm tra quyền sở hữu.
- `app/views/projects/`, `app/views/labels/`, `app/views/task_labels/`: giao diện các mô-đun A6.
- `database/a6_schema.sql`: bản schema nhóm cung cấp; import một lần vào `quanly_congviec` sau khi sao lưu.
- Tài khoản đăng nhập hiện tại được ánh xạ sang `nguoidung` theo email trong giai đoạn chuyển tiếp.
