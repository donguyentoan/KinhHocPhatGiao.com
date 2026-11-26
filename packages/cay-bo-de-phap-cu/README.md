# Cây Bồ Đề Pháp Cú (Hai lộc Pháp Cú)

Gói tách từ dự án Kinh Học Phật Giáo — trang tiện ích `/tien-ich/hai-loc-phap-cu`
với cây Bồ Đề, mỗi lá ứng một câu trong bộ **423 câu Kinh Pháp Cú** (bản dịch HT. Thích Minh Châu).

## Cấu trúc

```
cay-bo-de-phap-cu/
├── README.md
├── migrate/
│   └── 2026_05_22_120000_add_hai_loc_phap_cu_utility.php
└── src/
    ├── assets/caykhongla.png              # ảnh nền cây Bồ Đề (600x600)
    ├── data/kinh-phap-cu.json             # 423 câu kệ + lời khuyên tu tập
    ├── views/tools/hai-loc-phap-cu.blade.php
    └── snippets/                          # các mảnh ghép cần chép tay vào dự án đích
        ├── ToolSlugs.php
        ├── site-header.blade.php
        ├── site-mobile-nav-drawer.blade.php
        ├── site-footer.blade.php
        └── PracticeActivityPresenter.php
```

## Cài vào Laravel

### 1. Copy view + tài nguyên tĩnh

```bash
cp packages/cay-bo-de-phap-cu/src/views/tools/hai-loc-phap-cu.blade.php resources/views/tools/
cp packages/cay-bo-de-phap-cu/src/data/kinh-phap-cu.json public/data/
cp packages/cay-bo-de-phap-cu/src/assets/caykhongla.png public/
```

> Blade gọi dữ liệu bằng `asset('data/kinh-phap-cu.json')` và ảnh bằng `asset('caykhongla.png')`,
> nên 2 file tĩnh phải nằm trong thư mục `public/` như trên.

### 2. Đăng ký slug trong `app/Support/ToolSlugs.php`

```php
public const SLUG_TO_VIEW = [
    // ...
    'hai-loc-phap-cu' => 'tools.hai-loc-phap-cu',
];
```

Slug này cũng tự động đưa trang vào sitemap (section `tools`) và vào lịch sử hoạt động
nhờ `app/Services/SitemapBuilder.php` + `app/Support/PracticeActivityPresenter.php`.

### 3. Menu & footer

- `resources/views/components/site-header.blade.php` — link "Pháp Cú"
- `resources/views/components/site-mobile-nav-drawer.blade.php` — mục "Pháp Cú" (icon `fa-tree`)
- `resources/views/components/site-footer.blade.php` — link "Cây Bồ Đề Pháp Cú"

### 4. Migration (tiện ích trên trang chủ)

```bash
cp packages/cay-bo-de-phap-cu/migrate/*.php database/migrations/
php artisan migrate
```

Migration thêm vào bảng `utilities` một dòng:

| name | link_url |
|------|----------|
| Cây Bồ Đề Pháp Cú | `/tien-ich/hai-loc-phap-cu` |

Icon trên thẻ tiện ích được map trong `resources/views/components/utility-grid.blade.php`
(`'Cây Bồ Đề Pháp Cú' => fa-solid fa-tree`).

## Tính năng

- Cây Bồ Đề vẽ bằng SVG, lá sinh ngẫu nhiên (tối đa 423 lá), hover/click sáng lên.
- Bấm lá → mở modal hiển thị **câu kinh kệ** + **lời khuyên tu tập**.
- Nút **"Hái lộc ngẫu nhiên"** — mở ngẫu nhiên 1 câu.
- Nút **"Âm thanh"** — bật/tắt tiếng chuông (Web Audio API, không cần file âm thanh).
- Nút **"Lưu lời kinh"** — copy kèm tiêu đề + ứng dụng hành trì vào clipboard, có fallback
  textarea khi trình duyệt chặn `navigator.clipboard`.
- Đóng modal bằng nút X, nút "Đóng lại", click nền ngoài, hoặc phím `Esc`.

## Phụ thuộc

- Laravel + Tailwind CDN (dùng sẵn layout `x-layouts.tool`)
- Font Awesome 6.5.2 (`fa-solid fa-tree`, `fa-leaf`, `fa-shuffle`, `fa-volume-high`, `fa-quote-left`, `fa-seedling`)
- Font: `Noto Serif Display`, `Plus Jakarta Sans` (đã có trong layout tool)
- Bảng `utilities` (đã có sẵn trong dự án)

## Ghi chú dữ liệu

`kinh-phap-cu.json` gồm:

```json
{
  "meta": { "title": "Kinh Pháp Cú", "translator": "...", "total": 423 },
  "verses": [
    { "number": 1, "chapter": "Song Yếu", "title": "...", "content": "...", "advice": "..." }
  ]
}
```

`number` là số thứ tự câu (1–423), `chapter` là tên phẩm, `content` là kệ kinh,
`advice` là lời khuyên tu tập hiển thị trong modal.
