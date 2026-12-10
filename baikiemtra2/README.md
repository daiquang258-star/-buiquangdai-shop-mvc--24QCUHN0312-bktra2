# Giỏ hàng & Đặt hàng (PHP thuần – MVC – PDO – Bootstrap)

## Cài đặt
1. Import `database.sql` vào MySQL (tạo CSDL `shop_db`, bảng `products`, `orders`, 4 sản phẩm mẫu).
2. Sửa thông tin kết nối trong `config/config.php` nếu cần.
3. Chạy: `php -S localhost:8000 -t public`
4. Mở http://localhost:8000

## Cấu trúc
- `core/` Database (PDO), Controller cơ sở
- `models/` Product, Order
- `controllers/` ProductController, CartController (add / index / remove / checkout)
- `views/` giao diện Bootstrap 5
- `public/index.php` front controller (route: `?c=cart&a=add`)
