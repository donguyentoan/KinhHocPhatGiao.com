<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <x-site-favicon />
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title ?? 'Kinh Học Phật Giáo — Trang chủ' }}</title>
    <x-seo-meta :canonical="route('home')" />
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;600;800&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Dancing+Script:wght@600&family=Noto+Serif+Display:ital,wght@0,400;0,600;1,400&display=swap" rel="stylesheet">
    <x-pwa-meta />
    <x-mobile-site-base />
    @stack('head')
    @livewireStyles

    <style>
        /* Tối ưu scroll - tránh reflow khi cuộn */
        html { scroll-behavior: smooth; }
        .site-card { contain: layout style; }
        /* Tối ưu section ngoài viewport - browser skip paint */
        main, main section { content-visibility: auto; contain-intrinsic-size: 1px 600px; }
        /* Tránh layout shift từ ảnh chưa tải */
        img[loading="lazy"] { min-height: 1px; }
        /* Tắt blur trên mobile để scroll mượt hơn */
        @media (max-width: 1023px) {
            .khpg-daily-wish__shell { backdrop-filter: none !important; }
        }
    </style>
    {{-- Preload ảnh hero quan trọng --}}
    <link rel="preload" as="image" href="https://png.pngtree.com/thumb_back/fh260/background/20241013/pngtree-a-serene-and-peaceful-background-of-nature-with-lush-greenery-a-image_16380757.jpg" fetchpriority="high">
</head>
<body class="site-mobile-safe bg-[#f9f3e6] text-[#4a2c11]" style="font-family: 'Plus Jakarta Sans', sans-serif;">
    <x-site-header />
    <x-site-mobile-nav-drawer />
    {{ $slot }}
    <x-site-footer />
    @stack('body-end')
    @livewireScripts
    @stack('scripts')
</body>
</html>
