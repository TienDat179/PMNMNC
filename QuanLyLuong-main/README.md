# QuanLyLuong

Ứng dụng Laravel quản lý nhân sự và tiền lương.

## Chạy bằng Docker

Cần cài Docker Desktop và bật Docker Engine. Tại thư mục dự án, chạy:

```bash
docker compose up --build -d
```

Mở [http://localhost:8000](http://localhost:8000). Các giao diện mẫu:

- `/ui/portal`
- `/ui/calendar`
- `/ui/reports`

Docker tự tạo `APP_KEY`, chạy migration khi container khởi động và lưu SQLite
trong volume `sqlite_data`.

Xem log:

```bash
docker compose logs -f laravel.test
```

Dừng ứng dụng nhưng giữ dữ liệu:

```bash
docker compose down
```

Xóa cả dữ liệu SQLite:

```bash
docker compose down -v
```

## Kiểm tra cục bộ

```bash
composer test
npm run build
```
