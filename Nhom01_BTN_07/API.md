# TÌM HIỂU VÀ THẢO LUẬN VỀ RESTFUL API (BTN_07)

* **Nhóm thực hiện:** Nhóm 01 — Lớp K64 ĐH CNTT A (Học phần `ICT0025`)
* **Đề tài nhóm:** Hệ thống Quản lý Công việc Cá nhân (`A6-QuanLyCongViecCaNhan`)
* **Nội dung:** Tìm hiểu lý thuyết về API, kiến trúc RESTful, định dạng dữ liệu JSON, mã trạng thái HTTP và định hướng thiết kế tài nguyên API cho đề tài nhóm.

## 1. Khái niệm API và kiến trúc RESTful

### 1.1. API và Web API là gì?
* **API (*Application Programming Interface*):** Giao diện lập trình ứng dụng, định nghĩa một bộ quy ước chuẩn cho phép hai phần mềm hoặc hai thành phần hệ thống giao tiếp và trao đổi dữ liệu với nhau.
* **Web API:** Là các điểm truy cập (*endpoint*) trên máy chủ web. Khác với trang web PHP truyền thống (máy chủ sinh ra cả trang HTML hoàn chỉnh để trình duyệt hiển thị), Web API chỉ trả về **dữ liệu thô** (thường ở định dạng JSON). Nhờ tách biệt dữ liệu khỏi giao diện, một hệ thống máy chủ duy nhất có thể phục vụ đồng thời nhiều loại máy khách khác nhau: trang web tương tác không tải lại trang (dùng AJAX/`fetch`), ứng dụng di động (Android/iOS) hoặc các hệ thống đối tác khác.

### 1.2. Bốn nguyên tắc cốt lõi của kiến trúc RESTful
**REST (*Representational State Transfer*)** là phong cách kiến trúc thiết kế Web API do Roy Fielding đề xuất năm 2000. Một Web API tuân thủ các nguyên tắc của REST được gọi là **RESTful API**, bao gồm bốn trụ cột chính:

1. **Tài nguyên là trung tâm (*Resources*):** Mọi đối tượng dữ liệu trong hệ thống (công việc, dự án, nhãn, nhắc nhở) đều được coi là tài nguyên và định danh duy nhất thông qua địa chỉ URL.
2. **Không lưu trạng thái (*Stateless*):** Máy chủ không lưu trạng thái phiên làm việc của máy khách giữa các yêu cầu liên tiếp. Mỗi yêu cầu HTTP gửi lên phải tự mang đầy đủ thông tin cần thiết để máy chủ hiểu và xử lý (bao gồm cả thông tin xác thực nếu có).
3. **Giao diện thống nhất (*Uniform Interface*):** Các thao tác trên tài nguyên được chuẩn hóa bằng đúng ngữ nghĩa của các phương thức HTTP (`GET`, `POST`, `PUT`, `PATCH`, `DELETE`) trên cùng một quy tắc đặt URL.
4. **Biểu diễn dữ liệu (*Representations*):** Tài nguyên được trao đổi giữa máy khách và máy chủ dưới một định dạng biểu diễn chuẩn, phổ biến nhất hiện nay là JSON thay cho XML.

## 2. Cầu nối từ CRUD sang RESTful API: Quy tắc URL và Phương thức HTTP

Trong ứng dụng web truyền thống (dùng Form HTML), các thao tác CRUD thường chỉ dựa vào hai phương thức `GET` và `POST`, kèm nhiều đường dẫn mang tên hành động riêng lẻ (như trang thêm, trang sửa, trang xóa). Khi chuyển sang tư duy **RESTful API**, URL chỉ biểu diễn **tài nguyên (danh từ số nhiều)**, còn hành động CRUD được thể hiện trực tiếp qua **phương thức HTTP**:

| Thao tác CRUD | Phương thức HTTP | Quy tắc URL mẫu | Bản chất & Lưu ý kỹ thuật |
| :--- | :---: | :--- | :--- |
| **Read (Danh sách)** | `GET` | `/api/tai-nguyen` | Lấy tập hợp tài nguyên; hỗ trợ lọc, tìm kiếm, sắp xếp qua tham số truy vấn (*query string*). Không làm thay đổi dữ liệu. |
| **Read (Chi tiết)** | `GET` | `/api/tai-nguyen/{id}` | Lấy thông tin chi tiết của đúng một bản ghi theo mã định danh `{id}`. |
| **Create (Tạo mới)** | `POST` | `/api/tai-nguyen` | Tạo mới một tài nguyên; dữ liệu gửi trong phần thân yêu cầu (*request body*). |
| **Update (Toàn bộ)** | `PUT` | `/api/tai-nguyen/{id}` | Cập nhật/thay thế **toàn bộ** thông tin của tài nguyên `{id}`. Có tính *idempotent* (gọi nhiều lần với cùng dữ liệu cho kết quả trạng thái như một lần). |
| **Update (Một phần)** | `PATCH` | `/api/tai-nguyen/{id}` | Cập nhật **từng phần** (chỉ gửi những trường cần thay đổi, ví dụ chỉ đổi trạng thái công việc). |
| **Delete (Xóa)** | `DELETE` | `/api/tai-nguyen/{id}` | Yêu cầu xóa tài nguyên có mã `{id}`. |

## 3. Mã trạng thái HTTP (*HTTP Status Codes*) trong API

RESTful API tận dụng trực tiếp hệ thống mã trạng thái 3 chữ số chuẩn của giao thức HTTP để thông báo kết quả xử lý cho máy khách thay vì tự đặt các quy ước mã lỗi rời rạc:

| Nhóm mã | Mã tiêu biểu | Ý nghĩa và tình huống áp dụng |
| :--- | :---: | :--- |
| **2xx (Thành công)** | `200 OK` | Yêu cầu thành công và có dữ liệu trả về (thường dùng cho `GET`, `PUT`, `PATCH`). |
| **2xx (Thành công)** | `201 Created` | Tạo mới tài nguyên thành công (thường trả về sau `POST`). |
| **2xx (Thành công)** | `204 No Content` | Thực hiện thành công nhưng không có nội dung trả về trong phần thân (thường dùng sau `DELETE`). |
| **4xx (Lỗi phía Client)** | `400 Bad Request` | Yêu cầu sai cú pháp, dữ liệu JSON bị lỗi định dạng hoặc thiếu tham số cơ bản. |
| **4xx (Lỗi phía Client)** | `401 Unauthorized` | Chưa xác thực danh tính (chưa đăng nhập hoặc thiếu/hết hạn token). |
| **4xx (Lỗi phía Client)** | `403 Forbidden` | Đã xác thực nhưng không có quyền truy cập hoặc cố thao tác lên dữ liệu của người dùng khác. |
| **4xx (Lỗi phía Client)** | `404 Not Found` | Không tìm thấy tài nguyên ứng với URL hoặc mã `{id}` yêu cầu. |
| **4xx (Lỗi phía Client)** | `405 Method Not Allowed` | Gửi phương thức HTTP không được endpoint đó hỗ trợ. |
| **4xx (Lỗi phía Client)** | `409 Conflict` | Xung đột với trạng thái hiện tại của dữ liệu (ví dụ đăng ký trùng email hoặc tạo trùng tên nhãn trong cùng tài khoản). |
| **4xx (Lỗi phía Client)** | `422 Unprocessable Entity` | Đúng cú pháp JSON nhưng vi phạm quy tắc nghiệp vụ (ví dụ bỏ trống tiêu đề hoặc hạn hoàn thành sớm hơn ngày bắt đầu). |
| **5xx (Lỗi phía Server)** | `500 Internal Server Error` | Lỗi không lường trước xảy ra ở phía máy chủ hoặc sự cố kết nối cơ sở dữ liệu. |

## 4. Trao đổi dữ liệu bằng JSON và nguyên tắc kiểm thử API

### 4.1. Tại sao JSON được ưu tiên?
* **JSON (*JavaScript Object Notation*)** là định dạng văn bản nhẹ, biểu diễn dữ liệu theo cặp khóa – giá trị và danh sách mảng, dễ đọc với con người và dễ phân tích ở hầu hết mọi ngôn ngữ lập trình (JavaScript, PHP, Java, Python, Swift...).
* So với XML trước đây, JSON ngắn gọn hơn, tiết kiệm băng thông truyền tải và khớp tự nhiên với JavaScript trên trình duyệt khi kết hợp kỹ thuật **AJAX** (gửi yêu cầu bất đồng bộ bằng `fetch()` để cập nhật một phần giao diện mà không cần tải lại cả trang).

### 4.2. Các quy tắc khi trao đổi dữ liệu JSON
* **Khai báo đúng Header:** Máy khách gửi dữ liệu kèm `Content-Type: application/json`, và máy chủ cũng phải khai báo header phản hồi tương ứng (kèm `charset=utf-8` để hiển thị chuẩn tiếng Việt).
* **Phản hồi JSON thuần:** Endpoint API tuyệt đối không được in lẫn thẻ HTML, khoảng trắng thừa hay thông báo lỗi PHP dạng văn bản thuần vào luồng phản hồi vì sẽ làm máy khách không thể giải mã JSON.
* **Kiểm thử độc lập trước khi nối giao diện:** Trước khi viết giao diện gọi API, lập trình viên thường kiểm thử riêng từng endpoint bằng công cụ dòng lệnh (`curl`) hoặc các công cụ có giao diện trực quan (`Postman`, `Insomnia`, `Bruno`) để kiểm tra phương thức HTTP, header, mã trạng thái và cấu trúc JSON trả về.

## 5. Các yêu cầu bảo mật và mở rộng cho API thực tế

Theo khuyến nghị trong giáo trình (Chương 5), một API hoạt động trong môi trường thực tế cần được trang bị đầy đủ các lớp bảo vệ và chuẩn vận hành sau:

* **Kiểm tra dữ liệu và chống SQL Injection:** Dữ liệu gửi lên API vẫn xuất phát từ phía client nên không thể tin cậy mặc định; bắt buộc phải kiểm tra hợp lệ ở phía máy chủ (*server-side validation*) và sử dụng *Prepared Statement* giống như ở tầng CRUD.
* **Xác thực và phân quyền:** Vì kiến trúc REST hướng tới *stateless*, hệ thống thường dùng cơ chế token (như **JWT — JSON Web Token** hoặc **OAuth2**) truyền qua header `Authorization` và luôn đối chiếu quyền sở hữu tài nguyên trước khi cho phép đọc, sửa hay xóa.
* **Giao tiếp an toàn (HTTPS):** Bắt buộc truyền tải qua HTTPS (TLS) để mã hóa token và dữ liệu nhạy cảm trên đường truyền mạng.
* **Khả năng mở rộng và vận hành:** Áp dụng giới hạn tần suất gọi (*rate limiting*) chống quá tải, đặt tiền tố phiên bản đường dẫn (`/api/v1/`) để nâng cấp mà không làm hỏng ứng dụng cũ, cấu hình **CORS** khi giao diện và máy chủ khác tên miền, ghi nhật ký (*logging*) và tài liệu hóa API theo chuẩn **OpenAPI/Swagger**.

## 6. Thảo luận định hướng thiết kế API cho Đề tài A6

Nếu mở rộng hệ thống **Quản lý Công việc Cá nhân (`A6-QuanLyCongViecCaNhan`)** từ ứng dụng web ghép HTML truyền thống sang mô hình hỗ trợ AJAX hoặc ứng dụng di động, Nhóm 01 thống nhất thiết kế danh mục tài nguyên RESTful API bám sát 6 bảng dữ liệu như sau:

| Tài nguyên | Endpoint đề xuất | Phương thức hỗ trợ | Mô tả chức năng chính |
| :--- | :--- | :---: | :--- |
| **Tài khoản & Xác thực** (`nguoidung`) | `/api/v1/auth/register`, `/api/v1/auth/login`, `/api/v1/profile` | `POST`, `GET`, `PUT` | Đăng ký tài khoản mới, đăng nhập nhận token xác thực, xem và cập nhật thông tin hồ sơ cá nhân. |
| **Công việc** (`congviec`) | `/api/v1/congviec`, `/api/v1/congviec/{id}` | `GET`, `POST`, `PUT`, `PATCH`, `DELETE` | Xem danh sách (hỗ trợ lọc theo trạng thái, mức ưu tiên, dự án), xem chi tiết, thêm mới, sửa toàn bộ, đổi nhanh trạng thái (`PATCH`) và xóa công việc. |
| **Gắn nhãn công việc** (`congviec_nhan`) | `/api/v1/congviec/{id}/nhan`, `/api/v1/congviec/{id}/nhan/{nhan_id}` | `GET`, `POST`, `DELETE` | Xem danh sách nhãn của một công việc, gắn nhãn vào công việc và gỡ nhãn khỏi công việc. |
| **Dự án** (`duan`) | `/api/v1/duan`, `/api/v1/duan/{id}` | `GET`, `POST`, `PUT`, `DELETE` | Lấy danh sách dự án cá nhân, tạo mới, cập nhật thông tin và xóa dự án (các công việc thuộc dự án vẫn được giữ lại). |
| **Nhãn** (`nhan`) | `/api/v1/nhan`, `/api/v1/nhan/{id}` | `GET`, `POST`, `PUT`, `DELETE` | Quản lý danh mục nhãn phân loại và màu sắc theo từng người dùng (chặn trùng tên nhãn với mã `409 Conflict`). |
| **Nhắc nhở** (`nhac_nho`) | `/api/v1/nhac-nho`, `/api/v1/nhac-nho/{id}` | `GET`, `POST`, `PATCH`, `DELETE` | Xem lịch nhắc, tạo nhắc nhở cho một công việc, cập nhật trạng thái (`Chưa nhắc`, `Đã nhắc`, `Đã hủy`) và xóa nhắc nhở. |

### Quy ước phản hồi chung dự kiến của Nhóm 01
* Mọi phản hồi từ API đều sử dụng định dạng JSON thống nhất gồm các trường cơ bản: trạng thái kết quả (`status`), thông báo ngắn gọn (`message`), dữ liệu trả về (`data`) hoặc danh sách chi tiết lỗi (`errors`) khi phát sinh lỗi xác thực (`400`, `422`).
* Mọi endpoint liên quan tới công việc, dự án, nhãn và nhắc nhở đều bắt buộc kiểm tra chủ sở hữu theo `nguoidung_id`; nếu truy cập bản ghi của tài khoản khác sẽ từ chối bằng mã `403 Forbidden`.

## 7. Kết luận phần thảo luận API

Thông qua tìm hiểu RESTful API, Nhóm 01 nắm rõ cách chuẩn hóa các thao tác **CRUD** thành dịch vụ trao đổi dữ liệu độc lập với giao diện bằng URL tài nguyên, phương thức HTTP chuẩn, mã trạng thái rõ ràng và định dạng JSON. Đây là bước chuyển tiếp quan trọng để nhóm tìm hiểu sang **mô hình MVC** ở tài liệu tiếp theo — nơi tầng nghiệp vụ dữ liệu (Model) và điều phối (Controller) được tách bạch rõ ràng để có thể phục vụ linh hoạt cả giao diện web HTML lẫn API JSON.