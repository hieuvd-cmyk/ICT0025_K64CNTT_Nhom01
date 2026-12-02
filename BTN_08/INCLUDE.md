Tập trung làm rõ cơ chế nhúng file linh hoạt và ứng dụng vào tách giao diện (UI):

Khái niệm & Cú pháp: Cách include nạp nội dung từ file khác vào vị trí gọi lệnh; cơ chế kế thừa phạm vi biến (scope).

Cách xử lý lỗi: Khi thiếu file hoặc sai đường dẫn, PHP báo Warning nhưng chương trình vẫn tiếp tục chạy phần code phía sau.

So sánh include và include_once: Cơ chế kiểm tra tránh nạp trùng lặp của _once.

Ứng dụng & Ví dụ minh họa: Tách giao diện dùng chung thành 3 module Header.php, Sidebar.php, Footer.php và ghép vào trang chính bằng include_once __DIR__ . '/...'.