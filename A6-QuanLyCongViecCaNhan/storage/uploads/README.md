# Hướng dẫn thư mục lưu trữ tệp tải lên (`storage/uploads/`)

Thư mục này dùng để lưu các tệp người dùng tải lên hệ thống (ảnh đại diện tài khoản, tệp đính kèm của công việc nếu mở rộng sau này).

## 1. Cấu trúc khuyến nghị

```text
storage/uploads/
├── avatars/        # Ảnh đại diện người dùng (JPG, PNG, WEBP)
├── attachments/    # Tệp đính kèm công việc (PDF, DOCX, ảnh)
├── .htaccess       # Chặn thực thi mã PHP trong thư mục tải lên
└── README.md       # Tài liệu hướng dẫn này
```

## 2. Quy tắc bảo mật bắt buộc khi xử lý Upload (theo Giáo trình Chương 5.4)

Mọi chức năng tải tệp lên thư mục này **bắt buộc** thực hiện đủ 4 lớp kiểm tra phía máy chủ PHP:

1. **Giới hạn dung lượng:** Kiểm tra `$_FILES['file']['size'] <= 2 * 1024 * 1024` (tối đa 2 MB; cấu hình tương ứng `upload_max_filesize` và `post_max_size` trong `php.ini`).
2. **Kiểm tra MIME thực tế:** Không tin vào `$_FILES['file']['type']` hay phần mở rộng tên tệp. Sử dụng `finfo_open(FILEINFO_MIME_TYPE)` và `finfo_file()` để đối chiếu với danh sách cho phép (`image/jpeg`, `image/png`, `image/gif`).
3. **Đổi tên tệp trước khi lưu:** Sinh tên duy nhất bằng `uniqid('file_', true)` kết hợp phần mở rộng hợp lệ, không dùng tên gốc để tránh ghi đè và lỗ hổng *Path Traversal*.
4. **Chặn thực thi mã nguồn:** Đặt tệp `.htaccess` trong `storage/uploads/` với nội dung:
   ```apache
   php_flag engine off
   Options -Indexes
   ```

## 3. Quy tắc Git

* Không đưa các tệp người dùng tải lên vào Git (đã cấu hình bỏ qua trong `.gitignore`), chỉ giữ lại tệp `README.md` và `.htaccess`.
* Trên Linux/macOS, cấp quyền ghi phù hợp cho tiến trình web server (ví dụ `chmod 755 storage/uploads`).
