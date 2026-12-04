<div align="center">
  <img src="src/view/img/logo.png" alt="Biểu tượng T2Movies" width="110">

  <h1>T2Movies</h1>

  <p><strong>Website xem phim trực tuyến xây dựng bằng PHP và MySQL</strong></p>

  Dự án học tập · Giao diện người xem · Trang quản trị nội dung
</div>

## Giới thiệu

T2Movies là dự án website xem phim trực tuyến, cho phép người dùng khám phá nội dung theo danh mục, xem thông tin phim và phát video. Bên cạnh giao diện dành cho người xem, dự án có khu vực quản trị để quản lý dữ liệu phim, tập phim, người dùng và các nội dung liên quan.

Dự án sử dụng PHP theo cách tổ chức model–view–controller (MVC), cơ sở dữ liệu MySQL/MariaDB và giao diện xây dựng với Bootstrap. Kho mã nguồn bao gồm dữ liệu mẫu, một số hình ảnh và video phục vụ minh họa.

## Hình ảnh giao diện

Ảnh được trích từ báo cáo dự án, thể hiện giao diện tại thời điểm thực hiện.

**Trang chủ**

![Trang chủ T2Movies](docs/screenshots/trang-chu.png)

| Danh mục phim | Thông tin và trailer |
| --- | --- |
| ![Danh mục phim](docs/screenshots/danh-muc.png) | ![Thông tin chi tiết phim và trailer](docs/screenshots/chi-tiet-phim.png) |

| Xem phim | Giao diện trên điện thoại |
| --- | --- |
| ![Trang xem phim](docs/screenshots/xem-phim.png) | ![Trang chủ trên điện thoại](docs/screenshots/trang-chu-di-dong.png) |

| Tổng quan quản trị | Quản lý phim |
| --- | --- |
| ![Bảng điều khiển quản trị](docs/screenshots/quan-tri-tong-quan.png) | ![Quản lý phim](docs/screenshots/quan-tri-phim.png) |

## Chức năng

### Người xem

- Đăng ký, đăng nhập và quản lý thông tin tài khoản, hồ sơ.
- Duyệt phim theo danh mục, tìm kiếm và xem trang thông tin chi tiết.
- Xem phim, các tập phim và lưu lịch sử xem.
- Đánh giá, bình luận và đọc tin tức.

### Quản trị

- Đăng nhập vào khu vực quản trị riêng.
- Quản lý phim, tập phim, thể loại và nội dung phát sóng.
- Quản lý người dùng, đánh giá, tin tức và thông tin giới thiệu.
- Sử dụng CKEditor và CKFinder để biên tập nội dung và quản lý tệp.

## Công nghệ sử dụng

| Thành phần | Công nghệ |
| --- | --- |
| Backend | PHP, PDO, MySQLi |
| Cơ sở dữ liệu | MySQL / MariaDB |
| Frontend | HTML, CSS, JavaScript, Bootstrap, Bootstrap Icons |
| Biên tập nội dung | CKEditor, CKFinder |
| Môi trường đề xuất | Apache và XAMPP |

## Cấu trúc thư mục

~~~text
.
├── db/
│   └── t2movies.sql       # Cấu trúc và dữ liệu mẫu
├── docs/                  # Thư mục tài liệu
├── docs/screenshots/      # Ảnh giao diện từ báo cáo dự án
├── src/
│   ├── Admin/             # Khu vực quản trị
│   ├── controller/        # Xử lý yêu cầu của người xem
│   ├── model/             # Truy cập và xử lý dữ liệu
│   ├── view/              # Giao diện người xem
│   ├── uploads/           # Hình ảnh và video mẫu
│   ├── ckfinder/          # Tệp CKFinder
│   ├── .htaccess          # Quy tắc URL và cấu hình PHP
│   ├── index.php          # Điểm vào ứng dụng
│   └── README.md          # Hướng dẫn ban đầu
└── README.md
~~~

## Chạy dự án trên máy

### 1. Chuẩn bị

Cài đặt XAMPP hoặc môi trường có Apache, PHP, MySQL/MariaDB và phpMyAdmin. Bản SQL trong repo được xuất từ **MariaDB 10.4.32 và PHP 8.2.12**; đây là thông tin của môi trường xuất dữ liệu, không phải cam kết tương thích với mọi phiên bản.

Bật Apache và MySQL. Apache cần hỗ trợ `mod_rewrite` và cho phép đọc `.htaccess`. Trong `php.ini`, bật các extension `pdo_mysql`, `mysqli` và `gd`; sau đó khởi động lại Apache nếu vừa thay đổi cấu hình. Extension GD được hướng dẫn sử dụng cho CKFinder.

### 2. Đưa mã nguồn vào Apache

Sao chép **nội dung bên trong** thư mục `src/` vào thư mục web root, ví dụ `C:\xampp\htdocs\`. Nếu thư mục đã có website khác, hãy dùng một virtual host hoặc sao lưu dữ liệu trước khi thay thế.

Thiết lập web root trỏ trực tiếp vào nội dung `src/` giúp đường dẫn phù hợp với hướng dẫn gốc của dự án.

### 3. Nhập cơ sở dữ liệu

Mở `http://localhost/phpmyadmin/` và nhập tệp [db/t2movies.sql](db/t2movies.sql). Tệp SQL có lệnh tạo và chọn cơ sở dữ liệu `t2movies` cùng dữ liệu mẫu. Dùng một cơ sở dữ liệu mới để tránh xung đột với các bảng đã tồn tại.

Cấu hình mặc định trong cả hai tệp dưới đây là máy chủ `localhost`, cơ sở dữ liệu `t2movies`, người dùng `root` và mật khẩu rỗng:

- [src/model/config.php](src/model/config.php) — kết nối của giao diện người xem.
- [src/Admin/model/config.php](src/Admin/model/config.php) — kết nối của trang quản trị.

Nếu cấu hình MySQL trên máy khác mặc định, hãy điều chỉnh **cả hai tệp**.

### 4. Truy cập

- Website: `http://localhost/`
- Trang quản trị: `http://localhost/Admin/`

Thông tin đăng nhập quản trị mẫu được ghi trong [hướng dẫn gốc](src/README.md). Tài khoản này dành cho môi trường học tập cục bộ; cần thay đổi thông tin xác thực và rà soát bảo mật trước khi đưa ứng dụng lên môi trường công khai.

> Nếu URL thân thiện không hoạt động, hãy kiểm tra `mod_rewrite` và cấu hình `AllowOverride` của Apache. Tệp `src/.htaccess` cũng đặt các giới hạn upload/PHP; cấu hình máy chủ không hỗ trợ `php_value` có thể cần điều chỉnh.

## Dữ liệu minh họa

Ảnh giao diện trong `docs/screenshots/` được trích từ báo cáo dự án. Các poster, thumbnail và video mẫu được lưu trong `src/uploads/`. Một số nội dung mẫu có thể thuộc bản quyền của bên thứ ba; dự án được xây dựng trong phạm vi học tập.

## Tác giả

**Cao Thông Thái**

Phiên bản dự án được đăng tải lại từ hệ thống e-learning của Trường Đại học Tôn Đức Thắng ngày 25/05/2025.
