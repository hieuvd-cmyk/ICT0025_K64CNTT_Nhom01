# TÌM HIỂU VÀ THẢO LUẬN VỀ CRUD (BTN_07)

- **Nhóm thực hiện:** Nhóm 01 — Lớp K64 ĐH CNTT A (Học phần `ICT0025`)
- **Đề tài nhóm:** Hệ thống Quản lý Công việc Cá nhân (`A6-QuanLyCongViecCaNhan`)
- **Nội dung:** Tìm hiểu lý thuyết CRUD trong phát triển ứng dụng web PHP – MySQL và thống nhất định hướng áp dụng cho đề tài nhóm.

---

## 1. Khái niệm và vai trò của CRUD
**CRUD** là từ viết tắt của bốn thao tác nền tảng trên dữ liệu lưu trữ trong cơ sở dữ liệu quan hệ (RDBMS):

| Ký tự | Tên đầy đủ | Ý nghĩa nghiệp vụ | Câu lệnh SQL tương ứng | Phương thức HTTP thường dùng (Web Form) |
| :---: | :--- | :--- | :---: | :---: |
| **C** | **Create** (Tạo mới) | Thêm một hoặc nhiều bản ghi dữ liệu mới vào bảng | `INSERT` | `POST` |
| **R** | **Read** (Đọc / Xem) | Truy vấn, hiển thị danh sách, xem chi tiết, tìm kiếm và lọc dữ liệu | `SELECT` | `GET` |
| **U** | **Update** (Cập nhật) | Chỉnh sửa thông tin của bản ghi đã tồn tại theo điều kiện xác định | `UPDATE` | `POST` |
| **D** | **Delete** (Xóa) | Loại bỏ bản ghi không còn sử dụng hoặc đánh dấu ẩn khỏi hệ thống | `DELETE` (hoặc `UPDATE`) | `POST` |

Trong một ứng dụng web động (như quản lý sinh viên, bán hàng, hay quản lý công việc cá nhân), CRUD đóng vai trò là khung xương cốt lõi kết nối giao diện người dùng với cơ sở dữ liệu. Từ nền tảng CRUD vững chắc, hệ thống mới có thể mở rộng lên các tính năng nâng cao hơn như phân quyền, tìm kiếm phức tạp, API hay kiến trúc MVC.

---

## 2. Luồng hoạt động cơ bản của một thao tác CRUD trên Web
Mỗi thao tác CRUD đều vận hành theo mô hình **Client – Server – Database** (ba lớp):

1. **Người dùng thao tác trên trình duyệt (Client):** Mở trang xem danh sách, điền biểu mẫu (Form) thêm/sửa hoặc nhấn nút xác nhận xóa.
2. **Trình duyệt gửi yêu cầu HTTP (Request):** Gửi yêu cầu `GET` (khi đọc/tìm kiếm) hoặc `POST` (khi thêm/sửa/xóa) kèm dữ liệu người dùng nhập tới máy chủ web (Apache).
3. **Máy chủ PHP tiếp nhận và kiểm tra (Server):**
   - Kiểm tra dữ liệu đầu vào hợp lệ (*Validation*): không bỏ trống trường bắt buộc, đúng định dạng, đúng miền giá trị và đúng quy tắc nghiệp vụ.
   - Kiểm tra quyền thao tác (đã đăng nhập hay chưa, bản ghi có thuộc chủ sở hữu hay không).
4. **Thực thi trên MySQL (Database):** PHP gửi câu lệnh SQL tham số hóa sang MySQL để đọc hoặc thay đổi dữ liệu, nhận lại kết quả (tập bản ghi hoặc số dòng bị ảnh hưởng).
5. **Trả phản hồi (Response):** PHP làm sạch dữ liệu đầu ra để hiển thị HTML (với `Read`) hoặc chuyển hướng về trang danh sách kèm thông báo kết quả (với `Create`, `Update`, `Delete`).

---

## 3. So sánh hai thư viện kết nối MySQL trong PHP: MySQLi và PDO
Từ phiên bản PHP 7.0 trở đi, bộ hàm cũ `mysql_*` đã bị loại bỏ hoàn toàn vì thiếu an toàn và lỗi thời. Hiện nay PHP hỗ trợ hai chuẩn kết nối chính để xây dựng CRUD:

| Tiêu chí so sánh | MySQLi (*MySQL Improved*) | PDO (*PHP Data Objects*) |
| :--- | :--- | :--- |
| **Phạm vi CSDL hỗ trợ** | Chỉ làm việc với MySQL và MariaDB | Làm việc với nhiều HQTCSDL khác nhau (MySQL, PostgreSQL, SQL Server, SQLite, Oracle...) |
| **Phong cách lập trình** | Hỗ trợ cả thủ tục và hướng đối tượng | Thuần hướng đối tượng |
| **Tham số hóa câu lệnh** | Dùng dấu `?` và phải khai báo chuỗi kiểu dữ liệu (`i`, `s`, `d`, `b`) | Hỗ trợ cả dấu `?` lẫn tham số đặt tên (`:ten`), không cần khai báo chuỗi kiểu thủ công |
| **Xử lý lỗi** | Chủ yếu kiểm tra thủ công qua thuộc tính lỗi của đối tượng kết nối/câu lệnh | Hỗ trợ cơ chế ngoại lệ (*Exception*) rõ ràng, dễ quản lý tập trung |
| **Định hướng lựa chọn của Nhóm 01** | Nắm vững để đọc hiểu giáo trình và đề kiểm tra học phần | **Ưu tiên chọn làm chuẩn chung cho dự án A6** vì cú pháp gọn, đồng nhất với bài tập cá nhân và dễ mở rộng |

---

## 4. Các nguyên tắc kỹ thuật và bảo mật cần lưu ý khi làm CRUD
Qua quá trình tìm hiểu giáo trình (Chương 3 và Chương 4), nhóm rút ra 6 nguyên tắc quan trọng để đảm bảo ứng dụng CRUD hoạt động đúng và an toàn:

### 4.1. Cấu hình CSDL và bảo mật thông tin kết nối
- Tách thông tin kết nối ra một tệp cấu hình riêng để dùng chung; khi chia sẻ hoặc đẩy lên GitHub chỉ đưa tệp cấu hình mẫu (không chứa mật khẩu thật).
- Thiết lập bộ ký tự `utf8mb4` để lưu trữ đầy đủ tiếng Việt có dấu và dùng engine `InnoDB` để hỗ trợ khóa ngoại cùng giao dịch (*Transaction*).
- Khi có lỗi kết nối trên môi trường thực tế, không in trực tiếp chi tiết kỹ thuật ra màn hình người dùng để tránh lộ cấu trúc hệ thống.

### 4.2. Chống SQL Injection bằng câu lệnh tham số hóa (*Prepared Statement*)
- **Nguy cơ:** Nối trực tiếp dữ liệu người dùng nhập vào chuỗi SQL có thể bị kẻ tấn công chèn thêm mệnh đề độc hại (ví dụ `' OR '1'='1`) để vượt qua đăng nhập, đọc trộm hoặc xóa dữ liệu.
- **Giải pháp số 1:** Bắt buộc sử dụng **Prepared Statement** cho mọi truy vấn có tham số từ người dùng. Cơ chế này gửi cấu trúc câu lệnh SQL và giá trị dữ liệu tách biệt nhau, nên mọi dữ liệu đầu vào chỉ được hiểu là giá trị thuần, không thể biến đổi cấu trúc lệnh.

### 4.3. Kiểm tra dữ liệu phía máy chủ (*Validation*) và chống XSS
- Kiểm tra bằng thuộc tính HTML5 ở trình duyệt chỉ hỗ trợ trải nghiệm người dùng, dễ bị vượt qua; tầng PHP **bắt buộc kiểm tra lại toàn bộ** trước khi ghi xuống CSDL.
- Khi hiển thị dữ liệu lấy từ CSDL hoặc từ form ra trang HTML, phải mã hóa các ký tự đặc biệt thành thực thể HTML (hàm `htmlspecialchars`) để ngăn chặn tấn công chèn mã kịch bản **XSS** (*Cross-Site Scripting*).

### 4.4. Dùng đúng phương thức HTTP và mẫu PRG (*Post / Redirect / Get*)
- Chỉ dùng `GET` cho các thao tác đọc, tìm kiếm, lọc (không làm thay đổi dữ liệu).
- Mọi thao tác **Thêm, Sửa, Xóa** đều phải gửi qua `POST`. Đặc biệt không dùng liên kết `GET` để xóa dữ liệu vì dễ bị kích hoạt nhầm qua lịch sử trình duyệt hoặc trình thu thập dữ liệu.
- Sau khi `POST` thành công, cần chuyển hướng (*Redirect*) sang trang danh sách (mẫu **PRG**) để tránh việc người dùng nhấn tải lại trang (F5) làm gửi trùng dữ liệu lần nữa.

### 4.5. Đảm bảo an toàn cho thao tác Sửa (`UPDATE`) và Xóa (`DELETE`)
- Mọi câu lệnh `UPDATE` và `DELETE` **tuyệt đối phải có mệnh đề `WHERE`** theo khóa chính (và kiểm tra đúng chủ sở hữu khi có đăng nhập) để tránh ghi đè hoặc xóa nhầm toàn bộ bảng.
- Chức năng xóa phải có bước xác nhận từ người dùng trước khi thực thi.
- Lưu ý ý nghĩa của số dòng bị ảnh hưởng (`affected_rows` / `rowCount`): kết quả bằng `0` khi `UPDATE` có thể do không tìm thấy bản ghi khớp `WHERE`, hoặc do người dùng nhấn lưu mà không thay đổi giá trị nào so với dữ liệu cũ.

### 4.6. Phân biệt Xóa vật lý (*Hard Delete*) và Xóa mềm (*Soft Delete*)
- **Xóa vật lý (`DELETE`):** Xóa trực tiếp bản ghi khỏi bảng. Ưu điểm là gọn dữ liệu, đúng ràng buộc khóa ngoại (`ON DELETE CASCADE`, `ON DELETE SET NULL`, `ON DELETE RESTRICT`), nhưng không thể khôi phục sau khi xóa.
- **Xóa mềm (`UPDATE`):** Thêm cột đánh dấu (như `deleted_at` hoặc `is_deleted`) thay vì xóa hẳn dòng. Ưu điểm là phục hồi được và giữ được lịch sử thống kê, nhưng mọi câu `SELECT` sau đó đều phải thêm điều kiện lọc bỏ các bản ghi đã đánh dấu.

---

## 5. Thảo luận phương án áp dụng CRUD cho Đề tài A6
Đối chiếu với bản thiết kế CSDL gồm 6 bảng của hệ thống **Quản lý Công việc Cá nhân** (`nguoidung`, `duan`, `congviec`, `nhan`, `congviec_nhan`, `nhac_nho`), nhóm thống nhất phạm vi CRUD dự kiến cho từng phân hệ như sau:

| Phân hệ / Bảng | Thành viên phụ trách | Các thao tác CRUD dự kiến | Quy tắc nghiệp vụ cần kiểm soát |
| :--- | :--- | :--- | :--- |
| **Người dùng** (`nguoidung`) | Vũ Đình Hiệu | Đăng ký tài khoản (C), xem hồ sơ (R), cập nhật thông tin (U) | Email đúng định dạng và duy nhất; mật khẩu phải được băm một chiều (không lưu văn bản thuần) |
| **Công việc** (`congviec`, `congviec_nhan`) | Quàng Thị Mai Lan | Xem danh sách/lọc (R), thêm mới (C), sửa nội dung & đổi trạng thái (U), xóa công việc (D); gắn/gỡ nhãn | Tiêu đề không để trống (tối đa 200 ký tự); mức ưu tiên và trạng thái thuộc đúng danh sách quy định; hạn hoàn thành không sớm hơn ngày bắt đầu; cho phép công việc không thuộc dự án (`duan_id` nhận `NULL`) |
| **Dự án & Nhãn** (`duan`, `nhan`) | KHAMPHAVANH VITHAKONE | Thêm (C), xem danh sách (R), sửa tên/mô tả/màu (U), xóa (D) | Tên dự án và tên nhãn không rỗng; tên nhãn không trùng lặp trong cùng một tài khoản; khi xóa dự án phải giữ lại công việc liên quan (`ON DELETE SET NULL`) |
| **Nhắc nhở** (`nhac_nho`) | VILASACK SONESAVANH | Tạo lịch nhắc (C), xem danh sách nhắc (R), đổi trạng thái/hủy nhắc (U), xóa nhắc nhở (D) | Thời điểm nhắc bắt buộc nhập và đúng định dạng ngày giờ; công việc được nhắc phải tồn tại và thuộc người dùng hiện tại |

---

## 6. Kết luận phần thảo luận CRUD
Nhóm 01 thống nhất rằng CRUD không chỉ dừng lại ở việc chạy được bốn câu lệnh SQL cơ bản, mà cần đi kèm kỷ luật chặt chẽ về **Prepared Statement**, **Validation phía máy chủ**, **chống XSS**, **gửi thay đổi qua `POST`** và **kiểm soát khóa ngoại / quyền sở hữu**. Đây là tiền đề để nhóm tiếp tục tìm hiểu sang chủ đề tiếp theo là **API** (cách đưa các thao tác CRUD thành dịch vụ trao đổi dữ liệu JSON chuẩn hóa) và **MVC** (cách tổ chức mã nguồn bài bản khi ghép bài của cả 4 thành viên).