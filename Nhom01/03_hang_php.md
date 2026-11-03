### Câu hỏi: Trong PHP, biến và hằng khác nhau như thế nào?

Trong PHP, biến và hằng có sự khác nhau như sau:

- **Biến (Variable):** Dùng để lưu trữ dữ liệu có thể thay đổi giá trị trong quá trình thực thi chương trình. Tên biến phải bắt đầu bằng ký tự `$`.

- **Hằng (Constant):** Dùng để lưu trữ giá trị cố định, không thể thay đổi sau khi đã được khai báo. Tên hằng không có ký tự `$` ở đầu và có thể được khai báo bằng `const` hoặc `define()`.

**Ví dụ trong chương trình:**

- `DON_VI_TIEN = "VND"` và `TY_LE_PHI = 0.05` là các hằng số, dùng để xác định đơn vị tiền tệ và tỷ lệ phí.
- `$tenMatHang`, `$soLuong`, `$donGia` là các biến dùng để lưu tên mặt hàng, số lượng và đơn giá.
- Khi thay đổi `$donGia` từ 25.000 thành 30.000, chương trình sẽ tự động tính lại thành tiền, tiền phí và tổng thanh toán.