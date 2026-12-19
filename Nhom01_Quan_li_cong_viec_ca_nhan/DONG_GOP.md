# ĐÓNG GÓP CỦA TỪNG THÀNH VIÊN – NHÓM 01

**Đề tài:** Quản lý công việc cá nhân 
**Cập nhật lần cuối:** 20/12/2026



## Tổng hợp

| Thành viên | MSSV | Mảng phụ trách | Tỷ lệ đóng góp ước tính |
|---|---|---|---|
| Vũ Đình Hiệu | 2023A0874 | Nền tảng và bảo mật | [điền sau khi đối chiếu commit] |
| Quàng Thị Mai Lan | 2023A0892 | Khu quản trị và giao diện | [điền] |
| Khamphavanh Vithakone | 2023AN090 | Quản lý công việc và thống kê | [điền] |
| Vilasack Sonesavanh | 2023AN102 | CSDL, nhắc nhở và CSV | [điền] |

## 1. Vũ Đình Hiệu (2023A0874) – Nhóm trưởng

**Đã thực hiện**
- Dựng kiến trúc MVC, lớp lõi (`app/Core/`), kết nối CSDL bằng PDO, định tuyến.
- Đăng ký, đăng nhập, đăng xuất; phiên có `auth_version` để thu hồi phiên; CSRF; giới hạn đăng nhập sai theo email và IP.
- Cấu hình bảo vệ tệp bằng `.htaccess` và `web.config`; tệp cấu hình mẫu `.env.example`; `setup_admin.php` (chỉ chạy bằng CLI).
- Triển khai trang demo trên hosting (PHP 8.3, MySQL 8.0, HTTPS); quản lý kho GitHub.
- Kiểm thử bảo mật và phân quyền: TC01–TC05, TC08–TC10, TC26–TC27.
- Viết báo cáo: Mở đầu, mục 3.1, 3.4, 3.5, Phụ lục.

**Minh chứng:** https://github.com/hieuvd-cmyk/ICT0025_K64CNTT_Nhom01/commits?author=hieuvd-cmyk · [tệp: `app/Core/...`, `.htaccess`, `web.config`, `setup_admin.php`]


## 2. Quàng Thị Mai Lan (2023A0892)

**Đã thực hiện**
- Khu quản trị: thêm, tìm, lọc, phân trang tài khoản; khóa/mở khóa; đặt lại mật khẩu; đăng xuất mọi thiết bị; cấp/hạ quyền Admin; chặn khóa/xóa Admin cuối cùng.
- Nhật ký hoạt động (lọc theo sự kiện, ngày, từ khóa; chỉ ghi ID) và dashboard quản trị.
- Sửa lỗi XSS ở nút Xóa tài khoản (dùng `data-confirm` và `admin.js`).
- Hồ sơ cá nhân, khôi phục mật khẩu bằng OTP qua email.
- Giao diện responsive, thông báo thành công/lỗi, hộp xác nhận xóa.
- Kiểm thử: TC06–TC07, TC25, TC28–TC29.
- Viết báo cáo: Chương 1, mục 2.1, 2.4; tổng hợp và định dạng báo cáo.

**Minh chứng:** https://github.com/hieuvd-cmyk/ICT0025_K64CNTT_Nhom01/commits?author=MaiLanqt · [tệp: `admin.js`, các controller và view khu quản trị]


## 3. Khamphavanh Vithakone (2023AN090)

**Đã thực hiện**
- CRUD công việc: tiêu đề, mô tả, ưu tiên, trạng thái, ngày bắt đầu, hạn; kiểm tra dữ liệu ở máy chủ.
- Tìm kiếm theo từ khóa và lọc theo trạng thái, ưu tiên, dự án, nhãn.
- Quản lý dự án và nhãn (nhãn không trùng trong cùng tài khoản); gán nhiều nhãn cho một công việc.
- Bảng điều khiển và thống kê cá nhân.
- Kiểm thử: TC11–TC18.
- Viết báo cáo: mục 3.2, Chương 4.

**Minh chứng:** https://github.com/hieuvd-cmyk/ICT0025_K64CNTT_Nhom01/commits?author=vithakonekk64cntt-a-code · [tệp: controller, model, view công việc, dự án, nhãn]


## 4. Vilasack Sonesavanh (2023AN102)

**Đã thực hiện**
- Thiết kế CSDL 11 bảng, khóa ngoại, ràng buộc duy nhất; viết `database.sql` và dữ liệu mẫu giả; vẽ ERD và các sơ đồ UML.
- Nhắc nhở, thông báo đa kênh, cài đặt thông báo, AJAX cập nhật thông báo (khoảng 20 giây một lần), gửi email qua SMTP; khóa chống trùng `dedupe_key`.
- Nhập/xuất CSV UTF-8: tệp mẫu, kiểm tra dòng sai và dòng trùng.
- Kiểm thử: TC19–TC24.
- Viết báo cáo: mục 2.2, 2.3, 3.3, tài liệu tham khảo và khai báo AI.

**Minh chứng:** https://github.com/hieuvd-cmyk/ICT0025_K64CNTT_Nhom01/commits?author=sonesavanhvk64cntt-a-blip · [tệp: `database.sql`, `database/migrations/`, controller nhắc nhở và CSV, `cron/`]


## 5. Công việc chung
- Slide, video giới thiệu và demo, trình bày: [mỗi người ghi phần mình đảm nhận].
- Phiếu tự đánh giá và phiếu đánh giá chéo: mỗi người tự nộp theo hướng dẫn.

## 6. Nguồn, hỗ trợ AI 
- Công cụ AI: Nhóm sử dụng đồng thời ba công cụ AI là Claude (Anthropic), ChatGPT (OpenAI) và Gemini (Google), với mức độ sử dụng nhiều trong suốt quá trình thực hiện. Do các thành viên trao đổi qua lại giữa ba công cụ, tham khảo kết quả của công cụ này để hỏi tiếp công cụ khác, rồi tự chỉnh sửa, bổ sung và phát triển thêm ý tưởng, nhóm không thể tách riêng đóng góp của từng công cụ cho từng phần. Vì vậy nhóm khai báo chung như sau.

- Nội dung đã nhờ AI hỗ trợ:

Gợi ý ý tưởng, cấu trúc chức năng và cách tổ chức mã theo mô hình MVC.

Viết thử, giải thích, sửa lỗi mã nguồn PHP, SQL, JavaScript, CSS cho các phần ...

Thiết kế và mô tả cơ sở dữ liệu; vẽ sơ đồ ERD và UML từ database.sql, tệp cấu hình và ghi chú bản vá.

Soạn khung báo cáo theo mẫu, viết và chỉnh sửa văn bản mô tả.

Rà soát bảo mật, rà soát báo cáo đối chiếu với mã nguồn.
Soạn database.sql với dữ liệu giả, PHAN_CONG.md, DONG_GOP.md.

- Cách nhóm xử lý kết quả của AI: Nhóm không dùng nguyên văn kết quả. Các thành viên đọc, chỉnh sửa, bổ sung, loại bỏ phần không phù hợp hoặc không khớp mã nguồn thực tế.

- Cách kiểm chứng:

Đối chiếu nội dung với mã nguồn, cơ sở dữ liệu và sản phẩm chạy thật.

Đối chiếu sơ đồ ERD với các bảng và khóa ngoại trong database.sql; nhập lại database.sql vào máy khác để kiểm tra.

Tự chạy các ca kiểm thử trong Bảng 4.1 trên trang demo.
Rà soát bảo mật bằng cách đối chiếu với tài liệu PHP, MySQL và OWASP.

- Trách nhiệm: Mọi thành viên chịu trách nhiệm về sản phẩm


