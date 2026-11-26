<p align="center"><a href="https://laravel.com" target="_blank"><img src="https://raw.githubusercontent.com/laravel/art/master/logo-lockup/5%20SVG/2%20CMYK/1%20Full%20Color/laravel-logolockup-cmyk-red.svg" width="400" alt="Laravel Logo"></a></p>

<p align="center">
<a href="https://github.com/laravel/framework/actions"><img src="https://github.com/laravel/framework/workflows/tests/badge.svg" alt="Build Status"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/dt/laravel/framework" alt="Total Downloads"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/v/laravel/framework" alt="Latest Stable Version"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/l/laravel/framework" alt="License"></a>
</p>

## About Laravel

Laravel is a web application framework with expressive, elegant syntax. We believe development must be an enjoyable and creative experience to be truly fulfilling. Laravel takes the pain out of development by easing common tasks used in many web projects, such as:

- [Simple, fast routing engine](https://laravel.com/docs/routing).
- [Powerful dependency injection container](https://laravel.com/docs/container).
- Multiple back-ends for [session](https://laravel.com/docs/session) and [cache](https://laravel.com/docs/cache) storage.
- Expressive, intuitive [database ORM](https://laravel.com/docs/eloquent).
- Database agnostic [schema migrations](https://laravel.com/docs/migrations).
- [Robust background job processing](https://laravel.com/docs/queues).
- [Real-time event broadcasting](https://laravel.com/docs/broadcasting).

Laravel is accessible, powerful, and provides tools required for large, robust applications.

## Learning Laravel

Laravel has the most extensive and thorough [documentation](https://laravel.com/docs) and video tutorial library of all modern web application frameworks, making it a breeze to get started with the framework.

You may also try the [Laravel Bootcamp](https://bootcamp.laravel.com), where you will be guided through building a modern Laravel application from scratch.

If you don't feel like reading, [Laracasts](https://laracasts.com) can help. Laracasts contains thousands of video tutorials on a range of topics including Laravel, modern PHP, unit testing, and JavaScript. Boost your skills by digging into our comprehensive video library.

## Laravel Sponsors

We would like to extend our thanks to the following sponsors for funding Laravel development. If you are interested in becoming a sponsor, please visit the [Laravel Partners program](https://partners.laravel.com).

### Premium Partners

- **[Vehikl](https://vehikl.com/)**
- **[Tighten Co.](https://tighten.co)**
- **[WebReinvent](https://webreinvent.com/)**
- **[Kirschbaum Development Group](https://kirschbaumdevelopment.com)**
- **[64 Robots](https://64robots.com)**
- **[Curotec](https://www.curotec.com/services/technologies/laravel/)**
- **[Cyber-Duck](https://cyber-duck.co.uk)**
- **[DevSquad](https://devsquad.com/hire-laravel-developers)**
- **[Jump24](https://jump24.co.uk)**
- **[Redberry](https://redberry.international/laravel/)**
- **[Active Logic](https://activelogic.com)**
- **[byte5](https://byte5.de)**
- **[OP.GG](https://op.gg)**

## Contributing

Thank you for considering contributing to the Laravel framework! The contribution guide can be found in the [Laravel documentation](https://laravel.com/docs/contributions).

## Code of Conduct

In order to ensure that the Laravel community is welcoming to all, please review and abide by the [Code of Conduct](https://laravel.com/docs/contributions#code-of-conduct).

## Security Vulnerabilities

If you discover a security vulnerability within Laravel, please send an e-mail to Taylor Otwell via [taylor@laravel.com](mailto:taylor@laravel.com). All security vulnerabilities will be promptly addressed.

## License

The Laravel framework is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).

# KinhHocPhatGiao.com

Trang web đọc kinh Phật giáo tiếng Việt.

## Tính năng

- **Đọc kinh / Tụng kinh** (`/tien-ich/doc-kinh`): đọc PDF và văn bản kinh.
- **Ngồi thiền / Lần chuỗi hạt / Máy niệm Phật** (`/tien-ich/*`).
- **Thư viện bài giảng** (`/bai-giang`): nghe pháp thoại kèm transcript.
- **Bài viết / Món chay / Lời nguyện** …

---

## Build frontend (bắt buộc khi deploy)

Tailwind đã được **pre-compile** thay vì dùng `cdn.tailwindcss.com` (runtime JIT
rất nặng — khoảng 400KB JS và phải quét DOM mỗi lần tải trang).

```bash
npm ci
npm run build          # sinh public/build/assets/*
```

Sau đó copy `public/build/` lên server. Nếu không build, các layout dùng
`@vite` sẽ báo lỗi thiếu manifest.

### Khi thêm/chỉnh sửa giao diện Tailwind

```bash
npm run dev            # vite dev server + hot reload
```

## Trình đọc kinh PDF

Trang đọc kinh render ảnh trang PDF **ở server** (không dùng pdf.js trong
trình duyệt) nên trình duyệt chỉ tải ảnh JPEG thông thường — cache được và
không block main thread.

Yêu cầu: **PyMuPDF** (`fitz`) cho Python.

```bash
pip3 install PyMuPDF
```

Nếu `python3` không trỏ đúng bản cài, đặt trong `.env`:

```
PYTHON_BINARY=/đường/dẫn/tới/python3
```

### Render sẵn ảnh trang (khuyến nghị)

```bash
# Render 10 trang đầu mỗi bài kinh
php artisan scriptures:prerender-pages --pages=10

# Render toàn bộ (dung lượng lớn — khoảng 25KB/trang)
php artisan scriptures:prerender-pages

# Chỉ một bài cụ thể
php artisan scriptures:prerender-pages --scripture=12 --pages=50
```

Ảnh được cache tại `storage/app/public/scripture-pages/` (đã thêm vào
`.gitignore`). Nếu chưa pre-render, trang đọc vẫn hoạt động — server sẽ
render on-demand (~0.6s/trang) rồi lưu lại cache.

### Dọn cache ảnh

```bash
rm -rf storage/app/public/scripture-pages
```

