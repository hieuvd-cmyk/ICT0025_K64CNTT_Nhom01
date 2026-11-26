# TÌM HIỂU VÀ THẢO LUẬN VỀ MÔ HÌNH MVC (BTN_07)

* **Nhóm thực hiện:** Nhóm 01 — Lớp K64 ĐH CNTT A (Học phần `ICT0025`)
* **Đề tài nhóm:** Hệ thống Quản lý Công việc Cá nhân (`A6-QuanLyCongViecCaNhan`)
* **Nội dung:** Tìm hiểu lý thuyết kiến trúc Model – View – Controller (MVC), luồng xử lý yêu cầu, vai trò của MVC trong các PHP Framework và phương án tổ chức dự án cho nhóm.

## 1. Khái niệm và mục tiêu của mô hình MVC

**MVC (*Model – View – Controller*)** là mẫu kiến trúc phần mềm ra đời từ thập niên 1970 (trong cộng đồng Smalltalk) và hiện là chuẩn mực tổ chức mã nguồn của hầu hết các nền tảng web hiện đại như Laravel, Symfony (PHP), Spring (Java), Django (Python), Ruby on Rails (Ruby) hay ASP.NET MVC (C#).

Mục tiêu cốt lõi của MVC là **tách biệt mối quan tâm (*Separation of Concerns*)**: thay vì trộn lẫn câu lệnh SQL, logic kiểm tra dữ liệu và thẻ HTML giao diện vào chung một tệp duy nhất (dễ rối khi dự án lớn), MVC chia ứng dụng thành ba lớp độc lập với nhiệm vụ rạch ròi. Nhờ đó, mã nguồn dễ đọc, dễ bảo trì, dễ kiểm thử và nhiều thành viên trong nhóm có thể làm việc song song mà hạn chế xung đột.

## 2. Ba thành phần cốt lõi của MVC

| Thành phần | Tên tiếng Việt | Trách nhiệm chính | Giới hạn kỷ luật (Không được làm) |
| :--- | :--- | :--- | :--- |
| **Model** | Mô hình dữ liệu | Chịu trách nhiệm về dữ liệu và quy tắc nghiệp vụ: kết nối CSDL, thực thi các thao tác CRUD (`SELECT`, `INSERT`, `UPDATE`, `DELETE`) và trả về dữ liệu sạch cho Controller. | Không chứa thẻ HTML, CSS, JavaScript giao diện; không quan tâm dữ liệu sẽ hiển thị theo mẫu trang web nào. |
| **View** | Khung nhìn (Giao diện) | Chịu trách nhiệm trình bày dữ liệu cho người dùng: nhận dữ liệu thô từ Controller và sinh ra trang HTML (hoặc phản hồi JSON đối với API), lọc an toàn đầu ra chống XSS. | Không kết nối trực tiếp CSDL, không viết câu lệnh SQL và không chứa logic xử lý nghiệp vụ phức tạp. |
| **Controller** | Bộ điều khiển | Đóng vai trò trung gian điều phối giữa Model và View: tiếp nhận yêu cầu HTTP, kiểm tra đăng nhập/quyền sở hữu, xác thực dữ liệu đầu vào, gọi Model phù hợp và chọn View (hoặc chuyển hướng) để phản hồi. | Không tự viết chi tiết câu lệnh truy vấn SQL dài dòng và không tự tạo trực tiếp toàn bộ mã giao diện HTML bên trong. |

## 3. Luồng xử lý một yêu cầu (*Request Lifecycle*) trong MVC

Khi người dùng thao tác trên trình duyệt, một chu trình xử lý theo mô hình MVC diễn ra tuần tự qua 6 bước:

1. **Gửi yêu cầu HTTP:** Trình duyệt gửi yêu cầu đến máy chủ (ví dụ yêu cầu xem danh sách công việc hoặc mở chi tiết một công việc cụ thể).
2. **Định tuyến (*Routing*):** Điểm vào của ứng dụng (*Router*) phân tích đường dẫn URL và tham số để xác định đúng **Controller** cùng hành động (*Action*) tương ứng cần gọi.
3. **Điều phối và kiểm tra (*Controller*):** Controller tiếp nhận tham số, kiểm tra điều kiện hợp lệ (đã đăng nhập chưa, dữ liệu có đúng định dạng không), sau đó gọi phương thức tương ứng của **Model**.
4. **Truy xuất dữ liệu (*Model*):** Model làm việc với cơ sở dữ liệu MySQL (sử dụng *Prepared Statement*), thực hiện nghiệp vụ CRUD và trả kết quả (danh sách hoặc bản ghi) về cho Controller.
5. **Kết xuất giao diện (*View*):** Controller truyền dữ liệu nhận được sang **View** phù hợp để ghép vào khung trình bày HTML (hoặc chuyển thành chuỗi JSON nếu là yêu cầu API).
6. **Trả phản hồi HTTP:** Máy chủ gửi kết quả hoàn chỉnh từ View về cho trình duyệt hiển thị tới người dùng cuối.

## 4. Phân tích ưu điểm và hạn chế của MVC

### 4.1. Ưu điểm
* **Làm việc nhóm song song hiệu quả:** Người phụ trách giao diện (View) và người phụ trách nghiệp vụ/dữ liệu (Model, Controller) có thể làm việc độc lập trên các tệp riêng biệt, hạn chế tối đa xung đột mã nguồn (*merge conflict*) trên GitHub.
* **Dễ kiểm thử và sửa lỗi:** Có thể kiểm tra riêng tầng dữ liệu (Model) độc lập với giao diện; khi có lỗi SQL chỉ cần rà soát trong `models/`, khi lỗi hiển thị chỉ cần chỉnh trong `views/`.
* **Linh hoạt khi thay đổi hoặc mở rộng giao diện:** Cùng một lớp Model và nghiệp vụ cốt lõi, hệ thống có thể dễ dàng bổ sung nhiều loại View khác nhau (giao diện web máy tính, giao diện di động hoặc phản hồi JSON cho RESTful API) mà không phải viết lại phần xử lý CSDL.
* **Thuận tiện mở rộng tính năng mới:** Khi thêm một phân hệ mới (ví dụ bổ sung thống kê tiến độ), chỉ cần tạo thêm bộ Model – Controller – View tương ứng mà ít ảnh hưởng tới các phần đang hoạt động ổn định.

### 4.2. Hạn chế
* **Tăng độ phức tạp với ứng dụng quá nhỏ:** Đối với các bài tập quy mô rất nhỏ (chỉ gồm 1 bảng đơn giản với vài tệp độc lập như bài tập cá nhân BTCN), việc áp dụng MVC làm tăng số lượng thư mục, tệp tin và bước điều phối không thực sự cần thiết.
* **Khó tiếp cận ban đầu cho người mới:** Luồng thực thi phải đi qua nhiều lớp (Router → Controller → Model → View) nên người mới học cần thời gian làm quen để truy vết dữ liệu.
* **Nguy cơ phá vỡ ranh giới nếu thiếu kỷ luật:** Nếu thành viên tiện tay đặt truy vấn SQL vào ngay tệp View hoặc in trực tiếp thẻ HTML trong Model, cấu trúc MVC sẽ bị pha tạp và mất đi ưu thế bảo trì.

## 5. Liên hệ MVC với các PHP Framework hiện đại

Nắm vững tư duy MVC trên PHP thuần giúp người học tiếp cận nhanh chóng hầu hết các PHP Framework phổ biến trong thực tế, vì điểm khác biệt chủ yếu nằm ở bộ công cụ hỗ trợ và quy ước đặt tên:

| PHP Framework | Thành phần nổi bật gắn với MVC | Phạm vi phù hợp |
| :--- | :--- | :--- |
| **Laravel** | Model dùng **Eloquent ORM**, View dùng **Blade Template**, định tuyến tập trung (`routes/`), công cụ dòng lệnh **Artisan**, hỗ trợ **Middleware** và **Migration**. | Phổ biến nhất hiện nay; phù hợp từ website vừa và nhỏ đến hệ thống lớn, API và thị trường tuyển dụng tại Việt Nam. |
| **Symfony** | Model dùng **Doctrine ORM**, View dùng **Twig**, tổ chức tính năng theo các gói **Bundle** chặt chẽ (nhiều thư viện lõi của Laravel cũng xây dựng trên Symfony). | Các hệ thống doanh nghiệp lớn (ngân hàng, viễn thông) đòi hỏi tính chuẩn hóa cao và bảo trì dài hạn nhiều năm. |
| **CodeIgniter 4** | Cấu trúc MVC gọn nhẹ, ít quy ước phức tạp, dung lượng nhỏ và tốc độ khởi động nhanh. | Dự án vừa và nhỏ, hệ thống nội bộ hoặc nhóm mới làm quen với mô hình MVC. |

## 6. Thảo luận phương án áp dụng MVC cho Đề tài A6

Khi chuyển từ giai đoạn làm bài tập cá nhân từng bảng rời rạc sang giai đoạn ghép thành ứng dụng chung **Quản lý Công việc Cá nhân (`A6-QuanLyCongViecCaNhan`)**, Nhóm 01 thống nhất định hướng tổ chức theo cấu trúc MVC bằng PHP thuần để tất cả thành viên đều dễ hiểu và không bị xung đột khi ghép mã.

### 6.1. Cấu trúc thư mục dự kiến của dự án A6

```text
A6-QuanLyCongViecCaNhan/
├── index.php                  # Điểm vào ứng dụng (điều hướng yêu cầu tới Controller)
├── config/                    # Cấu hình kết nối CSDL dùng chung (kèm tệp mẫu không chứa mật khẩu)
├── models/                    # Các lớp truy xuất CSDL tương ứng với 6 bảng dữ liệu
├── controllers/               # Các lớp tiếp nhận yêu cầu, kiểm tra quyền/dữ liệu và điều phối
├── views/                     # Giao diện HTML (header/footer dùng chung và trang từng phân hệ)
└── public/                    # Tài nguyên tĩnh (CSS, hình ảnh, kịch bản phía trình duyệt)
```

### 6.2. Phân công các lớp MVC theo 4 phân hệ của Nhóm 01

| Thành viên | Phân hệ phụ trách | Lớp Model dự kiến | Lớp Controller dự kiến | Nhóm View dự kiến |
| :--- | :--- | :--- | :--- | :--- |
| **Vũ Đình Hiệu** | Tài khoản & Hệ thống chung (`nguoidung`) | `NguoiDung` | `AuthController` (đăng ký, đăng nhập, hồ sơ) & khung `index.php` | Giao diện đăng nhập, đăng ký, bố cục chung (`header`, `footer`) |
| **Quàng Thị Mai Lan** | Quản lý công việc (`congviec`, `congviec_nhan`) | `CongViec` | `CongViecController` (xem/lọc, thêm, sửa, đổi trạng thái, xóa, gắn nhãn) | Danh sách công việc, biểu mẫu thêm/sửa công việc |
| **KHAMPHAVANH VITHAKONE** | Dự án & Nhãn (`duan`, `nhan`) | `DuAn`, `Nhan` | `DuAnController`, `NhanController` | Danh sách & biểu mẫu quản lý dự án, nhãn phân loại |
| **VILASACK SONESAVANH** | Nhắc nhở (`nhac_nho`) | `NhacNho` | `NhacNhoController` | Danh sách lịch nhắc, biểu mẫu tạo và hủy nhắc nhở |

### 6.3. Quy ước kỷ luật chung khi ghép bài theo MVC
1. **Giữ đúng ranh giới 3 lớp:** Tuyệt đối không viết câu lệnh SQL trong thư mục `views/` và không đưa thẻ HTML vào trong thư mục `models/`.
2. **Dùng chung một kết nối cấu hình:** Mọi lớp Model nhận kết nối PDO từ `config/` thay vì tự khai báo thông số kết nối rời rạc.
3. **Bảo vệ dữ liệu nhất quán ở Controller:** Mọi thao tác đều phải kiểm tra phiên đăng nhập (`Session`) và quyền sở hữu theo `nguoidung_id` tại Controller trước khi gọi Model thực thi.

## 7. Mối liên kết tổng thể giữa CRUD → API → MVC

Tổng kết toàn bộ mạch tìm hiểu của **BTN_07**, Nhóm 01 nhận thấy ba khái niệm này không tách rời mà bổ trợ trực tiếp cho nhau trong một ứng dụng web hoàn chỉnh:
* **CRUD** giải quyết câu hỏi *"Làm gì với dữ liệu?"* — đảm bảo bốn thao tác cốt lõi (Thêm, Đọc, Sửa, Xóa) diễn ra đúng nghiệp vụ và an toàn trước SQL Injection, XSS.
* **API (RESTful)** giải quyết câu hỏi *"Giao tiếp dữ liệu giữa các hệ thống như thế nào?"* — chuẩn hóa các thao tác CRUD thành các endpoint URL kết hợp phương thức HTTP và dữ liệu JSON, giúp mở rộng sang AJAX và ứng dụng di động.
* **MVC** giải quyết câu hỏi *"Tổ chức mã nguồn như thế nào cho gọn gàng và dễ mở rộng?"* — đặt logic CRUD vào **Model**, đặt khâu kiểm tra và điều phối vào **Controller**, còn **View** linh hoạt xuất ra trang HTML hoặc chuỗi JSON cho **API**.