# VoVuPhuDang_MyWeb – BearShop

Website bán gấu bông viết bằng PHP thuần (OOP), MySQL (PDO), mô hình MVC kết hợp DAO, Bootstrap 5. Không dùng framework.

Sinh viên: Võ Vũ Phú Đăng – Môn Lập trình Web 1 (PHP & MySQL)

## Chức năng đã làm (Lab 06)
- Cấu trúc MVC: admin, config, controllers, models, dao, views
- CSDL `myshop`: categories, brands, products, users
- Layout Admin dùng chung (Output Buffering)
- CRUD danh mục

## Cài đặt và chạy
1. Cài XAMPP, bật Apache và MySQL.
2. Chép project vào `C:\xampp\htdocs\VoVuPhuDang_MyWeb`.
3. Vào phpMyAdmin, tạo CSDL `myshop` (utf8mb4_unicode_ci), chọn **Nhập (Import)** file `database/myshop.sql`.
4. Kiểm tra thông tin kết nối trong `config/DatabasePDO.php`.
5. Truy cập:
   - Trang chủ: `http://localhost/VoVuPhuDang_MyWeb/`
   - Admin: `http://localhost/VoVuPhuDang_MyWeb/admin/`