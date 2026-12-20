# ĐÓNG GÓP CỦA TỪNG THÀNH VIÊN – NHÓM 01

**Đề tài:** Quản lý công việc cá nhân (TaskFlow)
**Cập nhật lần cuối:** 20/12/2026

## Tổng hợp

| Thành viên | MSSV | Vai trò | 
|---|---|---|
| Vũ Đình Hiệu | 2023A0874 | Nhóm trưởng |
| Quàng Thị Mai Lan | 2023A0892 | Thành viên |
| Khamphavanh Vithakone | 2023AN090 | Thành viên |
| Vilasack Sonesavanh | 2023AN102 | Thành viên | 

## 1. Vũ Đình Hiệu (2023A0874) – Nhóm trưởng

**Đã thực hiện**
- Dựng kiến trúc MVC, lớp lõi (`app/Core/`), kết nối CSDL bằng PDO, định tuyến.
- Đăng xuất, quên mật khẩu, đổi mật khẩu, dashboard người dùng, thông báo qua email.
- Khu Admin: nhật ký hệ thống, dashboard admin.
- Cấu hình bảo vệ tệp bằng `.htaccess` và `web.config`; tệp cấu hình mẫu `.env.example`; `setup_admin.php` (chỉ chạy bằng CLI).
- Triển khai trang demo trên hosting (PHP 8.3, MySQL 8.0, HTTP); quản lý kho GitHub.
- Kiểm thử bảo mật và phân quyền: TC01–TC05, TC08–TC10, TC26–TC27.
- Viết báo cáo: Mở đầu, mục 3.1, 3.4, 3.5, Phụ lục.

**Minh chứng:** https://github.com/hieuvd-cmyk/ICT0025_K64CNTT_Nhom01/commits?author=hieuvd-cmyk


## 2. Quàng Thị Mai Lan (2023A0892)

**Đã thực hiện**
- Ảnh đại diện; đổi trạng thái công việc bằng AJAX.
- Nhập CSV và xuất CSV.
- Tạo nhãn và gán nhãn cho công việc.
- Thông báo trong ứng dụng và thông báo trình duyệt.
- Kiểm thử: TC06–TC07, TC25, TC28–TC29.
- Viết báo cáo: Chương 1, mục 2.1, 2.4; tổng hợp và định dạng báo cáo.

**Minh chứng:** https://github.com/hieuvd-cmyk/ICT0025_K64CNTT_Nhom01/commits?author=MaiLanqt

## 3. Khamphavanh Vithakone (2023AN090)

**Đã thực hiện**
- Thêm, sửa, xóa công việc.
- Kiểm thử: TC11–TC18.
- Viết báo cáo: mục 3.2, Chương 4.

**Minh chứng:** https://github.com/hieuvd-cmyk/ICT0025_K64CNTT_Nhom01/commits?author=vithakonekk64cntt-a-code

## 4. Vilasack Sonesavanh (2023AN102)

**Đã thực hiện**
- Xác thực: đăng nhập, đăng ký tài khoản người dùng.
- Kiểm thử: TC19–TC24.
- Viết báo cáo: mục 2.2, 2.3, 3.3, tài liệu tham khảo và khai báo AI.

**Minh chứng:** https://github.com/hieuvd-cmyk/ICT0025_K64CNTT_Nhom01/commits?author=sonesavanhvk64cntt-a-blip

## 5. Công việc chung

- Các chức năng nhóm cùng thực hiện và tích hợp: dự án, nhắc nhở và cron, quản lý tài khoản, REST API, thiết kế CSDL (`database/database.sql`).
- Slide, video giới thiệu và demo trên YouTube (Unlisted), trình bày: cả nhóm.
- Phiếu tự đánh giá và phiếu đánh giá chéo: mỗi người tự nộp theo hướng dẫn.
- Trong quá trình phát triển, các thành viên hỗ trợ rà soát, sửa lỗi và tích hợp chéo nên một số commit có thể tác động đến phần việc của người khác.

## 6. Khai báo sử dụng AI

Nhóm sử dụng Claude (Anthropic), ChatGPT (OpenAI) và Gemini (Google) với mức độ nhiều; do các thành viên trao đổi qua lại giữa các công cụ rồi tự chỉnh sửa, bổ sung, nhóm không tách riêng được đóng góp của từng công cụ. Nội dung hỗ trợ gồm: gợi ý ý tưởng và cấu trúc, giải thích và sửa lỗi mã nguồn, thiết kế CSDL, vẽ sơ đồ ERD/UML, soạn báo cáo, rà soát bảo mật, soạn `database.sql` dữ liệu giả và các tệp tài liệu.

Cách kiểm chứng: đối chiếu với mã nguồn, CSDL và sản phẩm chạy thật; chạy các ca kiểm thử trên bản demo; sửa hoặc loại bỏ phần không khớp. Chi tiết xem mục "Tài liệu tham khảo và khai báo AI" trong báo cáo.