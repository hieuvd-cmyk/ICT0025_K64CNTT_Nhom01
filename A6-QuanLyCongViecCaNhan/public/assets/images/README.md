# Hướng dẫn lưu và sử dụng ảnh

Thư mục này chứa ảnh **tĩnh của giao diện** (logo, biểu tượng, ảnh nền, ảnh minh họa).
Ảnh do người dùng tải lên khi chạy ứng dụng không để ở đây mà lưu trong `storage/uploads/`.

## Quy ước đặt tên
- Chữ thường, không dấu, nối bằng dấu gạch ngang: `logo-so-viec.svg`, `empty-projects.png`.
- Không dùng khoảng trắng hoặc ký tự đặc biệt trong tên file.

## Định dạng và dung lượng
| Loại ảnh | Định dạng nên dùng | Dung lượng tối đa |
|---|---|---|
| Logo, biểu tượng | SVG | 20 KB |
| Ảnh minh họa | PNG hoặc WebP | 200 KB |
| Ảnh nền, ảnh lớn | WebP hoặc JPG | 300 KB |

## Cách gọi ảnh trong view
```php
<img src="<?= $base ?>/assets/images/logo-so-viec.svg" alt="Logo Sổ việc" width="120" height="32">
```
- Luôn có thuộc tính `alt` mô tả nội dung ảnh (ảnh trang trí thì để `alt=""`).
- Khai báo `width` và `height` để trang không bị giật khi ảnh tải xong.

## Lưu ý
- Chỉ dùng ảnh tự thiết kế hoặc ảnh có giấy phép sử dụng miễn phí, ghi nguồn trong báo cáo.
- Không commit ảnh gốc dung lượng lớn (PSD, AI, ảnh chụp chưa nén) lên kho mã nguồn.
