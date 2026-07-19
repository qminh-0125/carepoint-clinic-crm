# CarePoint Clinic CRM

Mini project PHP Secure MVC cho Lab06 Final. Đề tài: quản lý bệnh nhân tiềm năng và lịch hẹn khám của phòng khám.

## Yêu cầu môi trường

- PHP 8.x
- MySQL hoặc MariaDB
- PHP extension: `pdo_mysql`, `mbstring`
- Git

Kiểm tra nhanh trên PowerShell:

```powershell
php -v
php -m | findstr pdo_mysql
mysql --version
git --version
```

Nếu `pdo_mysql` chưa hiện trong danh sách extension, có thể mở `php.ini` và bỏ dấu `;` trước dòng:

```ini
extension=pdo_mysql
```

Hoặc chạy tạm bằng lệnh:

```powershell
php -d extension=pdo_mysql -S localhost:8000 -t public
```

## Tạo database

Database dùng trong project là MySQL. File tạo bảng nằm ở `database/schema.sql`, file dữ liệu mẫu nằm ở `database/seed.sql`.

Nếu dùng Laragon:

```powershell
C:\laragon\bin\mysql\mysql-8.4.3-winx64\bin\mysql.exe -u root < database/schema.sql
C:\laragon\bin\mysql\mysql-8.4.3-winx64\bin\mysql.exe -u root carepoint_clinic_crm < database/seed.sql
```

Nếu `mysql` đã có trong PATH:

```powershell
mysql -u root -p < database/schema.sql
mysql -u root -p carepoint_clinic_crm < database/seed.sql
```

Nếu dùng XAMPP và lệnh `mysql` chưa có trong PATH:

```powershell
C:\xampp\mysql\bin\mysql.exe -u root -p < database/schema.sql
C:\xampp\mysql\bin\mysql.exe -u root -p carepoint_clinic_crm < database/seed.sql
```

Có thể import bằng phpMyAdmin theo thứ tự:

1. Import `database/schema.sql`.
2. Import `database/seed.sql`.

Nếu MySQL dùng tài khoản hoặc mật khẩu khác, sửa file `config/database.php` hoặc đặt biến môi trường:

```powershell
$env:DB_USERNAME="root"
$env:DB_PASSWORD=""
```

## Chạy project

Nếu dùng PHP của Laragon:

```powershell
C:\laragon\bin\php\php-8.3.30-Win32-vs16-x64\php.exe -S localhost:8000 -t public
```

Nếu `php` đã có trong PATH:

```powershell
php -S localhost:8000 -t public
```

Mở trình duyệt tại:

```text
http://localhost:8000
```

## Tài khoản demo

```text
Admin:
email: admin@carepoint.test
password: password123

Staff:
email: staff@carepoint.test
password: password123
```

## Chức năng chính

- Trang đăng nhập có kiểm tra dữ liệu, session an toàn và thông báo lỗi rõ ràng.
- Trang form công khai cho bệnh nhân đăng ký, có CSRF token, honeypot và giới hạn số lần gửi.
- Quản lý bệnh nhân: thêm, sửa, xóa, tìm kiếm, lọc trạng thái, phân trang và sắp xếp.
- Quản lý lịch hẹn: thêm, sửa, xóa, tìm kiếm, lọc trạng thái, lọc chuyên khoa, lọc ngày hẹn, phân trang và sắp xếp.
- Kiểm tra trùng email bệnh nhân và trùng mã lịch hẹn.
- Route `/health` trả JSON kiểm tra trạng thái ứng dụng và database.
- Có trang lỗi 404, 405 và xử lý lỗi an toàn khi tắt debug.

## Bài làm thêm khuyến khích

- CSRF token có trong tất cả form POST: create, update, delete và logout.
- Phân quyền theo role: admin được xóa, staff chỉ tạo mới và cập nhật trạng thái.
- Xóa dữ liệu bằng soft delete qua cột `deleted_at`.
- Tạo lịch hẹn chạy trong transaction để thao tác gắn bệnh nhân và lưu lịch hẹn đi cùng nhau.
- Lịch hẹn có filter theo khoảng ngày bằng `date_from` và `date_to`.
- Dashboard có thống kê bệnh nhân mới, lịch hẹn và trạng thái lịch sắp tới.
- Ghi log lỗi DB và đăng nhập sai vào `storage/logs/app.log`.
- File `database/seed_data.php` tạo thêm 150 bệnh nhân và 150 lịch hẹn để test pagination/index.
- File `scripts/run_checks.ps1` kiểm tra nhanh các route quan trọng.
- UI đã cải thiện nhưng vẫn giữ luồng MVC, PRG và bảo mật form.

Chạy dữ liệu seed lớn:

```powershell
php database/seed_data.php
```

Chạy test script sau khi server đang bật:

```powershell
powershell -ExecutionPolicy Bypass -File scripts/run_checks.ps1 -BaseUrl http://127.0.0.1:8000
```

## Route chính

| Method | URL | Ý nghĩa |
|---|---|---|
| GET | `/` | Trang giới thiệu |
| GET | `/login` | Form đăng nhập |
| POST | `/login` | Xử lý đăng nhập |
| POST | `/logout` | Đăng xuất và hủy session |
| GET | `/dashboard` | Trang tổng quan, cần đăng nhập |
| GET | `/public-patients/create` | Form đăng ký công khai |
| POST | `/public-patients` | Lưu form công khai |
| GET | `/patients` | Danh sách, tìm kiếm, lọc, phân trang bệnh nhân |
| GET | `/patients/create` | Form thêm bệnh nhân |
| POST | `/patients/store` | Lưu bệnh nhân mới |
| GET | `/patients/edit?id=1` | Form sửa bệnh nhân |
| POST | `/patients/update` | Cập nhật bệnh nhân |
| POST | `/patients/delete` | Xóa bệnh nhân bằng POST |
| GET | `/appointments` | Danh sách, tìm kiếm, lọc, phân trang lịch hẹn |
| GET | `/appointments/create` | Form thêm lịch hẹn |
| POST | `/appointments/store` | Lưu lịch hẹn mới |
| GET | `/appointments/edit?id=1` | Form sửa lịch hẹn |
| POST | `/appointments/update` | Cập nhật lịch hẹn |
| POST | `/appointments/delete` | Xóa lịch hẹn bằng POST |
| GET | `/health` | Kiểm tra trạng thái app và database |

URL không tồn tại sẽ trả 404. Dùng sai method sẽ trả 405.

## Cấu trúc thư mục

```text
public/index.php
config/
app/Core/
app/Controllers/
app/Services/
app/Repositories/
app/Views/
database/schema.sql
database/seed.sql
database/seed_data.php
database/explain.sql
scripts/run_checks.ps1
storage/logs/
```

## Checklist kiểm tra

- Đăng nhập sai mật khẩu và đăng nhập đúng mật khẩu.
- Truy cập `/dashboard` khi chưa đăng nhập.
- Gửi form công khai thiếu dữ liệu, điền honeypot và gửi hợp lệ.
- CRUD bệnh nhân: thêm, sửa, cập nhật, xóa, kiểm tra trùng email.
- CRUD lịch hẹn: thêm, sửa, cập nhật, xóa, kiểm tra trùng mã lịch hẹn.
- Tìm kiếm, phân trang, sắp xếp hợp lệ và thử tham số sort không hợp lệ.
- Lọc lịch hẹn theo khoảng ngày và kiểm tra staff không có quyền xóa.
- Gọi `GET /health`, `POST /health` và `/unknown`.
- Chạy với `APP_DEBUG=false` để kiểm tra thông báo lỗi an toàn.
- Chạy `database/explain.sql` để kiểm tra index phục vụ tìm kiếm và lọc.
