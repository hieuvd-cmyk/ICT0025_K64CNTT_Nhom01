# GHI NHẬN ĐÓNG GÓP, KIỂM TRA CHÉO VÀ SỬ DỤNG AI
**Đề tài:** Quản lý công việc cá nhân (`quanly_congviec`)  
**Thành viên nhóm:** Vũ Đình Hiệu, Quàng Thị Mai Lan, VILASACK SONESAVANH, KHAMPHAVANH VITHAKONE

## 1. Vũ Đình Hiệu
* **Phần thực tế đã làm:** Tham gia thống nhất phạm vi hệ thống và các chức năng chính của đề tài Quản lý công việc cá nhân; thiết kế bảng `nguoidung` (`nguoidung_id`, `hoten`, `email`, `matkhau`, `ngaytao`) và đối chiếu khóa ngoại với các bảng khác. Chức năng quản lý người dùng liên quan đến bảng `nguoidung`.
* **Phần của bạn khác đã kiểm tra và kết quả:** Đã kiểm tra phần thiết kế bảng `congviec`, `congviec_nhan` và luồng mô tả chức năng của Quàng Thị Mai Lan — kết quả: các cột, kiểu dữ liệu `ENUM` và khóa ngoại tham chiếu `nguoidung_id` thống nhất với `database.sql`.
* **Sử dụng AI:** Có sử dụng trợ lý AI (Gemini) để trao đổi cấu trúc tài liệu thiết kế và rà soát cách trình bày bảng; tự kiểm tra lại đối chiếu với yêu cầu đề bài và lược đồ bảng trong `database.sql`, chỉnh sửa câu chữ cho sát phần việc của nhóm (không gửi mật khẩu hoặc dữ liệu cá nhân thật).

## 2. Quàng Thị Mai Lan
* **Phần thực tế đã làm:** Thiết kế bảng `congviec` và bảng trung gian `congviec_nhan`, biên soạn tệp `database.sql` kèm dữ liệu giả lập cho `quanly_congviec`, vẽ các sơ đồ UML (Use Case, Activity, Sequence, Class, State, Deployment) và mô tả chi tiết chức năng của hệ thống. Phần công việc và gắn nhãn liên quan đến các bảng `congviec`, `congviec_nhan`, `duan` và `nhan`.
* **Phần của bạn khác đã kiểm tra và kết quả:** Đã kiểm tra phần thiết kế bảng `duan`, `nhan` và `nhac_nho` của KHAMPHAVANH VITHAKONE và VILASACK SONESAVANH — kết quả: khóa ngoại `duan_id`, `nhan_id`, `congviec_id` khớp tên cột và kiểu dữ liệu, chạy thử trên CSDL trống không phát sinh lỗi.
* **Sử dụng AI:** Có sử dụng trợ lý AI (Gemini) để hỗ trợ soạn thảo cấu trúc tài liệu, mã sơ đồ và rà soát tính thống nhất giữa mô tả chức năng với `database.sql`; đã đối chiếu trực tiếp với yêu cầu bài tập lớn và kiểm tra thực thi câu lệnh SQL trên MySQL (không gửi mật khẩu hoặc dữ liệu cá nhân thật).

## 3. KHAMPHAVANH VITHAKONE
* **Phần thực tế đã làm:** Tham gia thiết kế cấu trúc phân loại công việc gồm bảng `duan` (`duan_id`, `nguoidung_id`, `tenduan`, `mota`, `ngaytao`) và bảng `nhan` (`nhan_id`, `nguoidung_id`, `tennhan`, `mau`), cùng quan hệ nhiều-nhiều qua `congviec_nhan`. Chức năng quản lý dự án và nhãn liên quan đến các bảng `duan`, `nhan`, `congviec_nhan` và `congviec`.
* **Phần của bạn khác đã kiểm tra và kết quả:** Đã kiểm tra phần mô tả chức năng và sơ đồ liên quan đến công việc của Quàng Thị Mai Lan — kết quả: các trạng thái và mức độ ưu tiên (`Chưa làm`, `Đang làm`, `Hoàn thành`; `Thấp`, `Trung bình`, `Cao`) khớp với định nghĩa `ENUM` trong `database.sql`.
* **Sử dụng AI:** Có sử dụng trợ lý AI (Gemini) để tìm hiểu cách biểu diễn quan hệ nhiều-nhiều và kiểm tra ràng buộc khóa ngoại; tự rà soát lại các cột và dữ liệu giả lập, chỉnh sửa cho phù hợp với đề tài Quản lý công việc cá nhân (không gửi mật khẩu hoặc dữ liệu cá nhân thật).

## 4. VILASACK SONESAVANH
* **Phần thực tế đã làm:** Thiết kế bảng `nhac_nho` (`nhacnho_id`, `congviec_id`, `thoigian_nhac`, `trangthai`), phối hợp xây dựng các sơ đồ UML và thực hiện import tệp `database.sql` vào cơ sở dữ liệu trống để kiểm tra dữ liệu mẫu. Chức năng nhắc nhở liên quan đến bảng `nhac_nho` và `congviec`.
* **Phần của bạn khác đã kiểm tra và kết quả:** Đã kiểm tra tệp `database.sql` và phần thiết kế bảng `nguoidung`, `duan`, `congviec`, `nhan`, `congviec_nhan` — kết quả: import thành công vào CSDL trống `quanly_congviec`, các bảng và truy vấn kiểm tra trả về đúng dữ liệu giả lập.
* **Sử dụng AI:** Có sử dụng trợ lý AI (Gemini) để gợi ý cách kiểm tra tính toàn vẹn ràng buộc `FOREIGN KEY` và `CHECK` khi import SQL; tự chạy kiểm tra thực tế trên MySQL và xác nhận kết quả đầu ra (không gửi mật khẩu hoặc dữ liệu cá nhân thật).