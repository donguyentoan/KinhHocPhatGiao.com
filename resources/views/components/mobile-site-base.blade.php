{{-- Chuẩn mobile toàn site: chống tràn ngang, chữ/section responsive --}}
@once
    @push('head')
        <style>
            html { overflow-x: clip; }
            body.site-mobile-safe { overflow-x: clip; max-width: 100vw; }
            .site-section-title {
                font-family: 'Noto Serif Display', Georgia, serif;
                font-size: clamp(1.35rem, 4.5vw, 1.875rem);
                line-height: 1.25;
            }

            /* Cuộn mượt + nền giấy ấm với ánh sáng dịu (không đổi màu nền gốc) */
            html { scroll-behavior: smooth; }
            body.site-mobile-safe {
                /* Nền kem ngà ấm hơn, họa tiết hoa sen mờ + ánh vàng/xanh lá dịu */
                background-color: #fbf6ea;
                background-image:
                    url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='160' height='160' viewBox='0 0 160 160' fill='none' stroke='%238b5e34' stroke-width='1.2' stroke-linecap='round' stroke-linejoin='round' opacity='.09'%3E%3Cpath d='M80 52c-9 9-9 24 0 34 9-10 9-25 0-34z'/%3E%3Cpath d='M80 86c-14-2-24-12-26-26 12 0 22 8 26 26z'/%3E%3Cpath d='M80 86c14-2 24-12 26-26-12 0-22 8-26 26z'/%3E%3Cpath d='M80 86c-20 2-34-6-40-18 14-4 30 2 40 18z'/%3E%3Cpath d='M80 86c20 2 34-6 40-18-14-4-30 2-40 18z'/%3E%3Cpath d='M66 92h28'/%3E%3Ccircle cx='10' cy='10' r='1.6'/%3E%3Ccircle cx='150' cy='150' r='1.6'/%3E%3C/svg%3E"),
                    radial-gradient(60rem 28rem at 10% -6%, rgba(212, 175, 105, .30), transparent 60%),
                    radial-gradient(50rem 26rem at 96% 6%, rgba(122, 156, 118, .16), transparent 60%),
                    linear-gradient(180deg, #fdf9ef 0%, #f8f0de 55%, #f3e9d3 100%);
                background-attachment: scroll, fixed, fixed, fixed;
            }

            /* Thẻ dùng chung: nâng nhẹ khi hover (chỉ trên thiết bị có chuột) */
            .site-card {
                transition: transform .3s ease, box-shadow .3s ease, border-color .3s ease;
            }
            @media (hover: hover) {
                .site-card:hover {
                    transform: translateY(-4px);
                    box-shadow: 0 18px 40px -16px rgba(74, 44, 17, .28);
                    border-color: rgba(201, 167, 124, .6);
                }
            }

            /* Vòng focus rõ ràng cho bàn phím, theo tông nâu của site */
            a:focus-visible, button:focus-visible {
                outline: 2px solid #8b5e34;
                outline-offset: 2px;
            }

            /* Tôn trọng người dùng tắt hiệu ứng chuyển động */
            @media (prefers-reduced-motion: reduce) {
                html { scroll-behavior: auto; }
                *, *::before, *::after {
                    animation-duration: .01ms !important;
                    animation-iteration-count: 1 !important;
                    transition-duration: .01ms !important;
                }
            }
        </style>
    @endpush
@endonce
