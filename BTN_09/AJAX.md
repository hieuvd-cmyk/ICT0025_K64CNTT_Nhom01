# Thảo luận chuyên đề: Kỹ thuật AJAX trong phát triển Web PHP/MySQL

- **Nhóm thực hiện:** Nhóm 01 — Lớp K64 ĐH CNTT A (ICT0025)
- **Đề tài áp dụng:** A6 — Quản lý Công việc Cá nhân (TaskFlow)
- **Ngày thảo luận:** 08/12/2026

---

## 1. Khái niệm và luồng hoạt động của AJAX

**AJAX** (*Asynchronous JavaScript and XML*) là kỹ thuật cho phép trình duyệt trao đổi dữ liệu bất đồng bộ với máy chủ ở chế độ nền và cập nhật một phần giao diện **mà không cần tải lại toàn bộ trang**[cite: 21].

### Quy trình 4 bước
1. **Client (JavaScript):** Bắt sự kiện thao tác của người dùng (`click`, `change`, `input`) và dùng `fetch()` gửi yêu cầu HTTP ngầm sang máy chủ.
2. **Server (PHP):** Nhận yêu cầu, kiểm tra phiên đăng nhập (`session`), xác thực bảo mật và thao tác dữ liệu trên MySQL qua PDO.
3. **Phản hồi (JSON):** Máy chủ trả về chuỗi dữ liệu JSON gọn nhẹ (`Content-Type: application/json`) thay vì toàn bộ mã HTML.
4. **Cập nhật DOM:** JavaScript đọc dữ liệu JSON và cập nhật trực tiếp phần tử giao diện bị thay đổi.

---

## 2. So sánh gửi Form truyền thống và AJAX

| Tiêu chí | Form truyền thống (Synchronous) | AJAX (`fetch` + JSON) |
| :--- | :--- | :--- |
| **Tải lại trang** | Tải lại toàn bộ HTML, CSS, JS | Không tải lại trang |
| **Dữ liệu phản hồi** | Toàn bộ mã HTML của trang mới | Dữ liệu JSON gọn nhẹ |
| **Trải nghiệm người dùng** | Bị chớp trang, gián đoạn thao tác | Phản hồi tức thì, mượt mà |
| **Tải máy chủ & băng thông** | Lớn (render lại cả giao diện) | Thấp (chỉ truyền phần dữ liệu cần thiết) |

---

## 3. Các nguyên tắc bảo mật khi triển khai AJAX

1. **Kiểm tra phiên đăng nhập:** Xác minh `$_SESSION['user']` trước khi xử lý; từ chối truy cập nếu chưa đăng nhập (`403 Forbidden`).
2. **Chống tấn công CSRF:** Truyền `csrf_token` kèm theo request và đối chiếu trên máy chủ bằng `hash_equals()`.
3. **Kiểm tra phân quyền sở hữu:** Đảm bảo người dùng chỉ được thao tác AJAX trên dữ liệu của chính mình (trừ vai trò `admin`).
4. **Chống SQL Injection & XSS:** Sử dụng PDO Prepared Statement khi truy vấn CSDL và thoát ký tự HTML (`htmlspecialchars`) trước khi hiển thị.

---

## 4. Ví dụ minh họa từ dự án TaskFlow (Nhóm 01)

Nhóm áp dụng AJAX cho chức năng **Đổi nhanh trạng thái công việc** (*Chưa thực hiện* $\leftrightarrow$ *Hoàn thành*) ngay trên bảng danh sách:

### Bước 1: Gắn dữ liệu lên nút bấm (`app/views.php`)
```html
<button class="status-btn"
        data-id="<?= e($t['id']) ?>"
        data-csrf="<?= e(csrf()) ?>">
    <?= e($t['status']) ?>
</button>