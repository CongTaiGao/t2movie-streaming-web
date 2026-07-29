
Dự án: Website xem phim trực tuyến T2Movies
Thực hiện bởi: Cao Thông Thái 
MSSV: 52300254

--Hướng dẫn thiết lập trang web--

1. Cài đặt XMAPP và kích hoạt Apache, MySQL
2. truy cập "localhost/phpmyadmin/" copy các câu truy vấn tệp t2movies.sql để thiết lập csdl, các bảng
3. Đặt tên cơ sở dữ liệu là t2movies nếu là tên khác
4. Đưa thành phần trong thư mục dự án (Source_Code) vào htdocs của thư mục xmapp
5. Truy cập trình duyệt với địa chỉ là localhost

--Tài khoản truy cập quản trị mặc định--
Tên đăng nhập: 52300254
mật khẩu: 123456
* Truy cập admin với địa chỉ nhánh con là localhost/admin

! extension=gd trong tệp php.ini phải được bật để sử dụng ckfinder

1. vào thư mục xmapp/php/php.ini
2. tìm dòng extension=gd
3. Xóa dấu # nếu có


