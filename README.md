# Bun & Beyond — website quán hamburger

Website đặt món mang đi cho quán hamburger, xây dựng bằng PHP 8.1+, MySQL 8+ (hoặc MariaDB đi kèm XAMPP), HTML5, CSS3 và JavaScript thuần. Ứng dụng không dùng framework hay thư viện bên ngoài; dữ liệu mẫu trong SQL chỉ là menu khởi tạo và có thể chỉnh sửa trong trang quản trị.

## 1. Phân tích và phạm vi

- **Mục tiêu:** giới thiệu quán, xem/tìm/lọc menu, đặt món mang đi và giúp nhân viên quản lý món/đơn.
- **Đối tượng:** khách vãng lai, khách có tài khoản và nhân viên quản trị.
- **Vai trò:** khách chưa đăng nhập có thể duyệt menu và đặt hàng; tài khoản khách quản lý thông tin, đổi mật khẩu/ngôn ngữ; admin quản lý menu, đơn hàng và trạng thái đơn. Không có luồng tự nâng quyền.
- **Chức năng chính:** menu có bản dịch nghiệp vụ; giỏ hàng theo session; đặt món không cần tài khoản; đăng ký/đăng nhập/đăng xuất; giới hạn thử đăng nhập; đặt lại mật khẩu qua SMTP hoặc token kiểm thử local; cập nhật hồ sơ, đổi mật khẩu; admin CRUD sản phẩm, quản lý trạng thái tài khoản khách và xử lý trạng thái đơn.
- **Chức năng phụ:** tìm kiếm/lọc danh mục, phân trang menu và các danh sách admin, chọn Việt/Anh/Nhật, responsive, sitemap/hreflang, thông báo/confirm, thống kê đơn và doanh thu hoàn tất.
- **Luồng khách:** trang chủ → menu/search/filter → thêm vào giỏ → thông tin nhận món → xác nhận → mã đơn.
- **Luồng quản trị:** đăng nhập admin → dashboard → tạo/sửa/ẩn/xóa món → xem đơn → cập nhật trạng thái.

### Các trang và quyền

| Trang | Khách | Tài khoản | Admin |
|---|---:|---:|---:|
| Trang chủ, menu, câu chuyện | Có | Có | Có |
| Giỏ hàng, checkout, xác nhận đơn | Có | Có | Có |
| Đăng ký/đăng nhập/quên và đặt lại mật khẩu | Có | — | — |
| Hồ sơ, ngôn ngữ, đổi mật khẩu | — | Có | Có |
| Dashboard, CRUD menu, trạng thái đơn, trạng thái khách hàng | Không | Không | Có |

### Database sơ bộ

`users` 1—N `orders`; `orders` 1—N `order_items`; `products` 1—N `product_translations`; `products` 1—N `order_items` (nullable để giữ snapshot sau khi món được xóa); `users` 1—N `password_resets`. `login_attempts` lưu khóa băm email/IP, không lưu IP/email đăng nhập dạng rõ trong bảng giới hạn.

### Sơ đồ luồng

```text
Khách → Menu → Session cart → Checkout (server validation) → Transaction MySQL → Mã đơn
                                               ↑
Admin → Authorization server → Dashboard → Menu CRUD / cập nhật trạng thái đơn
Khách → Register/Login → PHP session + regenerate ID → Profile / Admin (theo role)
Language selector → whitelist → cookie + tài khoản (nếu đăng nhập) → dictionary PHP/JS
```

## 2. Cấu trúc dự án

```text
app/
  Controllers/      Điều phối request và render view
  Core/             Router, PDO, base controller
  Helpers/          Escape, URL, CSRF, flash, dịch
  Middleware/       Authentication/authorization
  Models/           User, Product, Order
  Services/         Auth, order, SMTP
config/             Cấu hình ứng dụng và MySQL
database/           database.sql (schema + menu mẫu)
languages/          vi.php, en.php, ja.php
public/              Document root: index.php, .htaccess, assets, sitemap, robots
resources/views/     Layout, component, trang khách, auth, admin, lỗi
routes/web.php       Bảng route
storage/logs/        Nhật ký lỗi runtime (được tạo khi cần)
```

## 3. Cài đặt với XAMPP

1. Cài XAMPP có Apache, MySQL/MariaDB và PHP 8.1 trở lên. Bật extension `pdo_mysql`, `mbstring`, `openssl`; bật `intl` nếu muốn định dạng ngày/tiền tệ bằng locale phía PHP (trình duyệt hiện đại dùng `Intl.DateTimeFormat` cho thời gian). TLS SMTP cần cấu hình CA chứng chỉ hợp lệ.
2. Chép thư mục dự án vào `C:\xampp\htdocs\bun-beyond` (đổi tên folder có dấu/khoảng trắng thành không dấu để URL dễ dùng).
3. Mở XAMPP Control Panel, khởi động **Apache** và **MySQL**.
4. Mở `http://localhost/phpmyadmin`, chọn **Import**, tải lên `database/database.sql` rồi chạy. Script tạo DB `bun_beyond`, các bảng và sáu món menu mẫu (English, Việt, Nhật).
5. Sao chép `.env.example` thành `.env` tại thư mục gốc. Mặc định XAMPP thường dùng `DB_USER=root`, `DB_PASS=` trống. Sửa thông tin database nếu khác:

   ```dotenv
   APP_ENV=local
   APP_URL=http://localhost/bun-beyond/public
   APP_TIMEZONE=Asia/Ho_Chi_Minh
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_NAME=bun_beyond
   DB_USER=root
   DB_PASS=
   ```

   PHP đọc các biến từ môi trường hệ thống trước, sau đó mới dùng `.env`; giá trị môi trường hệ thống được ưu tiên. Không đưa `.env` lên Git hoặc đặt trong thư mục public.
6. Truy cập `http://localhost/bun-beyond/public/`. `BASE_URL` được nhận diện từ vị trí entry point, nên ứng dụng chạy được trong thư mục con của `htdocs`.
7. Đổi địa chỉ, số điện thoại và giờ hoạt động mẫu trong `languages/vi.php`, `en.php`, `ja.php` và `resources/views/pages/home.php` trước khi công khai. Đổi menu từ **Quản trị → Quản lý thực đơn**.

### Tạo Admin an toàn

1. Đăng ký tài khoản thường trên website bằng email của bạn.
2. Trong phpMyAdmin chọn database `bun_beyond` → tab SQL và chạy câu lệnh với email của riêng bạn:

   ```sql
   UPDATE users SET role = 'admin' WHERE email = 'admin-cua-ban@example.com';
   ```

3. Đăng nhập lại; menu Quản trị sẽ xuất hiện. Câu lệnh chỉ đổi vai trò của tài khoản được chỉ định. Không có mật khẩu mặc định được đóng gói.

### SMTP (tùy chọn)

Website hoạt động cơ bản không cần SMTP. Khi cần gửi link đặt lại mật khẩu, điền `SMTP_HOST`, `SMTP_PORT`, `SMTP_SECURE=tls`, `SMTP_USER`, `SMTP_PASS`, `MAIL_FROM` và `MAIL_FROM_NAME` trong `.env`. Dùng STARTTLS/SSL và thông tin xác thực của nhà cung cấp; không dùng `SMTP_SECURE=none` trên mạng công khai. Token chỉ được lưu dạng SHA-256 trong DB, hết hạn sau 30 phút và dùng một lần. Nếu chưa cấu hình mail trong `APP_ENV=local`, liên kết kiểm thử chỉ hiển thị cục bộ trên trang quên mật khẩu; production không hiển thị token.

### Quyền ghi dữ liệu

PHP cần quyền tạo/ghi `storage/logs/` để log lỗi. Thư mục này được tạo tự động; cấu hình quyền tối thiểu cho user chạy Apache và không cấp quyền ghi cho `public/assets`.

## 4. Kiểm tra chức năng thủ công

- Đăng ký tài khoản, thử email trùng; đăng nhập đúng/sai, đăng xuất, vào `/index.php?r=admin` bằng user thường để kiểm tra phân quyền.
- Thêm/sửa/xóa một món, tìm món và kiểm tra trang menu; thử xóa món đã nằm trong đơn (DB sẽ từ chối, UI báo lỗi).
- Thêm món vào giỏ, cập nhật số lượng, checkout với dữ liệu hợp lệ và xem đơn tại trang admin; thử số điện thoại/email không hợp lệ.
- Đổi ngôn ngữ ở header và đổi lại; đăng nhập tài khoản ở trình duyệt mới để dùng ngôn ngữ tài khoản.
- Cập nhật hồ sơ; đổi mật khẩu cần mật khẩu hiện tại.
- Quên mật khẩu: local không SMTP → dùng link hiện trên trang; SMTP đã cấu hình → kiểm tra hộp thư.
- Kiểm tra responsive ở viewport mobile/tablet/desktop, bật bàn phím để đi qua menu/form. Các thao tác ghi dùng POST + CSRF.

## 5. Bảo mật, giới hạn và triển khai

- PDO native prepared statements, output HTML escape bằng `htmlspecialchars`, CSRF token cho POST, session cookie HttpOnly/SameSite=Lax, regenerate session ID sau login, password hash/verify.
- Đăng nhập khóa tạm sau 5 lần sai trong 15 phút theo email/IP đã băm. Quyền admin được kiểm tra trên controller, không dựa vào ẩn link.
- Token reset chỉ lưu hash; thông báo không tiết lộ tài khoản email có tồn tại hay không. Log lỗi server tại `storage/logs/app.log`, lỗi SQL không xuất cho người dùng ngoài thông báo chung.
- Hạn chế hiện tại: thanh toán tại quầy/nhận món, không tích hợp gateway, vận chuyển, upload ảnh, email xác minh, quản lý tồn kho hoặc lịch sử hoạt động. Ảnh sản phẩm là SVG nội bộ và admin chỉ được chọn đường dẫn SVG trong assets.
- Trước khi triển khai thật: bật HTTPS, dùng DB user riêng với quyền tối thiểu, đặt `APP_ENV=production`, khai báo `APP_URL` công khai, cấu hình SMTP, backup database, đổi nội dung liên hệ mẫu, cấu hình Apache DocumentRoot trỏ thẳng tới `public/` (khuyến nghị) và giới hạn quyền đọc `.env`/log. Hiện tại có thể chạy an toàn trong thư mục con `htdocs/public`.
- URL SEO: `public/sitemap.php` (Apache cũng rewrite URL `/sitemap.xml`) dựng sitemap theo `APP_URL`; nếu chưa cấu hình, endpoint dùng URL localhost chỉ để thử local. Đặt `APP_URL` trước khi gửi sitemap cho công cụ tìm kiếm. `robots.txt` cho phép bot đọc các trang và tài nguyên cần thiết.

## 6. Kiểm thử

- **Đã chạy:** `php -l` cho 44 file PHP; `node --check` cho `main.js`; kiểm tra 23 route trỏ tới controller/method có thật; kiểm tra 194 khóa dịch đồng nhất giữa 3 ngôn ngữ, đường dẫn asset, helper escape/CSRF/fallback, sitemap XML (9 URL) và các route public qua PHP built-in server.
- **Đã chạy trên trình duyệt tích hợp:** trang chủ/menu/about/login/đăng ký/quên mật khẩu render HTTP 200 với ngôn ngữ tương ứng; đổi ngôn ngữ Nhật → Việt được giữ sau reload; menu mobile mở được; viewport 320, 375, 768, 1280 px không tràn ngang; không có ảnh bị lỗi.
- **Chưa chạy end-to-end:** MySQL/MariaDB đang lắng nghe, nhưng thử kết nối PDO bằng mặc định XAMPP `root` không mật khẩu bị từ chối (`Access denied`). Vì chưa có mật khẩu DB cấu hình trong `.env`, chưa import schema và chưa thể xác nhận đăng ký, đặt hàng, CRUD hoặc quản trị bằng database. Cần cấu hình `DB_PASS` phù hợp rồi chạy checklist mục 4.
- Không có tài khoản Admin mặc định; không có kiểm thử xâm nhập/pen-test chuyên biệt.
