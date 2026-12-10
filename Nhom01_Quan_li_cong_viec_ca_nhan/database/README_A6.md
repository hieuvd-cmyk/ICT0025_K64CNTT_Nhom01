# Tích hợp schema A6 vào database đang dùng

Ứng dụng ở nhánh hiện tại vẫn giữ các bảng cũ `roles`, `users`, `tasks` để không làm hỏng các chức năng hiện có. Các mô-đun mới `duan`, `nhan`, `congviec_nhan` dùng schema A6 trong `a6_schema.sql`.

## Cách import
1. Sao lưu database `quanly_congviec` trước khi thay đổi.
2. Mở phpMyAdmin, chọn database `quanly_congviec`.
3. Import file `a6_schema.sql` một lần. File nguồn của nhóm tạo 6 bảng A6 và chèn dữ liệu giả lập; không import lặp nếu các bảng A6 đã tồn tại.
4. Giữ nguyên các bảng `roles`, `users`, `tasks`; chúng vẫn được dùng bởi các mô-đun hiện tại.
5. Kiểm tra có đủ `nguoidung`, `duan`, `congviec`, `nhan`, `congviec_nhan`, `nhac_nho`.

## Liên kết tài khoản
Trong giai đoạn chuyển tiếp, người dùng đang đăng nhập ở hệ thống cũ được ánh xạ sang `nguoidung` bằng email. Nếu email chưa tồn tại trong bảng `nguoidung`, mô-đun tạo hồ sơ A6 tương ứng với mật khẩu ngẫu nhiênที่ไม่ใช้เข้าสู่ระบบ. Khi nhómปรับระบบ Auth ให้ใช้ `nguoidung` โดยตรง ควรเปลี่ยนตัวเชื่อมนี้ให้รับ `nguoidung_id` จาก session.
