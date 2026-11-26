# Lời nguyện & quán chiếu

Gói tách từ dự án Kinh Học Phật Giáo — section trang chủ hiển thị lời khấn nguyện ngẫu nhiên, có quản trị trong dashboard.

## Cấu trúc

```
loi-nguyen-quan-chieu/
├── README.md
├── migrate/
│   └── 2026_05_10_100000_create_daily_wishes_table.php
└── src/
    ├── Models/DailyWish.php
    ├── Seeders/
    │   ├── DailyWishSeeder.php
    │   └── DailyWishResetFromJsonSeeder.php
    ├── data/daily_wishes.json
    ├── views/components/
    │   ├── daily-wish-moment.blade.php
    │   └── partials/
    │       ├── icon-lotus.blade.php
    │       ├── icon-light.blade.php
    │       └── icon-meditation.blade.php
    └── livewire/snippets/
        ├── HomePage.php
        ├── DashboardPage.php
        ├── home-page.blade.php
        └── dashboard-page.blade.php
```

## Cài vào Laravel

### 1. Migration

```bash
cp packages/loi-nguyen-quan-chieu/migrate/*.php database/migrations/
php artisan migrate
```

### 2. Model & seeders

```bash
cp packages/loi-nguyen-quan-chieu/src/Models/DailyWish.php app/Models/
cp packages/loi-nguyen-quan-chieu/src/Seeders/*.php database/seeders/
cp packages/loi-nguyen-quan-chieu/src/data/daily_wishes.json resources/data/
```

Seed dữ liệu mẫu:

```bash
php artisan db:seed --class=DailyWishSeeder
# hoặc ghi đè toàn bộ từ JSON:
php artisan db:seed --class=DailyWishResetFromJsonSeeder
```

### 3. View component

```bash
cp packages/loi-nguyen-quan-chieu/src/views/components/daily-wish-moment.blade.php resources/views/components/
cp packages/loi-nguyen-quan-chieu/src/views/components/partials/icon-*.blade.php resources/views/components/partials/
```

### 4. Trang chủ

Trong `HomePage` (Livewire), load wishes:

```php
use App\Models\DailyWish;

$dailyWishes = DailyWish::query()->active()->ordered()->get();
```

Trong blade trang chủ:

```blade
<x-daily-wish-moment :wishes="$dailyWishes" />
```

### 5. Dashboard quản trị

Ghép các đoạn trong `src/livewire/snippets/` vào `DashboardPage` và `dashboard-page.blade.php` (sidebar, bảng CRUD, modal).

## Phụ thuộc

- Laravel + Livewire (dashboard)
- Font Awesome (`fa-solid fa-wand-magic-sparkles`) trên nút "Lời nguyện khác"
- Font: Noto Serif Display, Plus Jakarta Sans (đã dùng trên site)
- Bảng `daily_wishes`: `text`, `icon` (lotus|light|meditation), `sort_order`, `is_active`

## Nhúng nhanh (không DB)

Component tự đọc `resources/data/daily_wishes.json` nếu không truyền `:wishes`:

```blade
<x-daily-wish-moment />
```
