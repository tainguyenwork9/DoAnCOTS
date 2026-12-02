# DoAnCOTS

Khung dự án gồm Laravel 12 (BE) và Vue 3 + Vite (FE).

## Chạy BE

Dùng PHP 8.2 trở lên và Composer 2. Từ thư mục gốc, mở PowerShell và chạy:

```powershell
cd BE
composer install
Copy-Item .env.example .env
php artisan key:generate
php artisan serve
```

Mở http://localhost:8000/up để kiểm tra Laravel. Khi cần dùng MySQL, tạo database `doancots`, cấu hình `DB_*` trong `.env` rồi chạy `php artisan migrate`.

## Chạy FE

Mở terminal thứ hai từ thư mục gốc, dùng Node.js 22 và npm:

```powershell
cd FE
npm ci
npm run dev
```

Mở địa chỉ Vite in trong terminal. Chạy `npm run build` để tạo bản build.
