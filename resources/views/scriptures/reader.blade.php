<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <x-site-favicon />
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $scripture->title }} - Đọc kinh</title>
    <x-seo-meta
        :canonical="route('scriptures.read', $scripture)"
        :description="$scripture->summary ?: $scripture->title"
    />
    <x-pwa-meta />
    @vite(['resources/css/app.css'])
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { margin: 0; background: #f2ead8; color: #4a2c11; font-family: Georgia, serif; }
        .container { max-width: 1100px; margin: 30px auto; padding: 0 16px; }
        .header { text-align: center; margin-bottom: 12px; }
        .header h1 { margin: 0; font-size: 46px; }
        .back-link { display: inline-block; margin-bottom: 12px; color: #8b5e34; text-decoration: none; font-weight: 700; font-size: 24px; }
        .book-nav { display: flex; align-items: center; justify-content: space-between; gap: 10px; max-width: 900px; margin: 0 auto 10px; flex-wrap: wrap; }
        .book-nav button { border: 0; background: #8b5e34; color: #fff; border-radius: 999px; padding: 8px 14px; cursor: pointer; font-weight: 700; }
        .nav-label--compact { display: none; }
        .jump-label__compact { display: none; }
        .jump-wrap { display: inline-flex; align-items: center; gap: 8px; color: #6d4621; font-weight: 700; }
        .jump-wrap input {
            width: 90px;
            border: 1px solid #b9956e;
            border-radius: 999px;
            padding: 6px 10px;
            font-weight: 700;
            color: #4a2c11;
            background: #fffaf2;
            text-align: center;
        }
        .jump-wrap .total-pages { min-width: 56px; text-align: left; }
        .jump-wrap button { padding: 6px 12px; }
        .jump-message { min-height: 18px; max-width: 900px; margin: 0 auto 10px; color: #8b5e34; text-align: center; font-size: 14px; }
        .book-nav--bottom {
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 16px;
            max-width: 900px;
            margin: 22px auto 8px;
            flex-wrap: nowrap;
        }

        /* ---- Khung đọc: 2 trang cạnh nhau trên desktop, 1 trang trên mobile ---- */
        .reader-stage {
            position: relative;
            width: 100%;
            max-width: 960px;
            margin: 0 auto;
        }
        .reader-pages {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 4px;
            justify-items: center;
        }
        .reader-page {
            position: relative;
            width: 100%;
            background: #fffaf2;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 8px 28px rgba(74, 44, 17, 0.12);
            min-height: 40vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .reader-page img {
            display: block;
            width: 100%;
            height: auto;
            vertical-align: middle;
            object-fit: contain;
            background: #fff;
        }
        .reader-page.is-loading::before {
            content: "";
            position: absolute;
            inset: 0;
            background: linear-gradient(90deg, #f5eee4 0%, #ffffff 50%, #f5eee4 100%);
            background-size: 200% 100%;
            animation: readerShimmer 1.2s ease-in-out infinite;
        }
        @keyframes readerShimmer {
            0% { background-position: 200% 0; }
            100% { background-position: -200% 0; }
        }
        .reader-page .reader-page-text {
            padding: 18px 16px;
            box-sizing: border-box;
            font-size: 18px;
            line-height: 1.42;
            text-align: left;
            width: 100%;
        }
        .reader-page .reader-page-text p { margin: 0; }

        .reader-loading {
            position: absolute;
            inset: 0;
            display: none;
            align-items: center;
            justify-content: center;
            z-index: 20;
            background: rgba(255, 250, 242, 0.92);
            border-radius: 12px;
        }
        .reader-loading.is-active { display: flex; }
        .reader-loading-card {
            display: inline-flex;
            align-items: center;
            gap: 12px;
            padding: 12px 16px;
            border-radius: 999px;
            border: 1px solid #d9b68e;
            background: #fff8ee;
            color: #6d4621;
            font-weight: 700;
            box-shadow: 0 6px 18px rgba(109, 70, 33, 0.18);
        }
        .reader-loading-spinner {
            width: 20px;
            height: 20px;
            border: 3px solid #e7cfb4;
            border-top-color: #8b5e34;
            border-radius: 50%;
            animation: readerSpin 0.8s linear infinite;
        }
        @keyframes readerSpin { to { transform: rotate(360deg); } }

        @media (max-width: 720px) {
            body.scripture-reader .container { margin: 12px auto; padding: 0 12px; }
            body.scripture-reader .book-nav {
                display: grid;
                grid-template-columns: 1fr 1fr;
                grid-template-rows: auto auto;
                gap: 10px 10px;
                max-width: 100%;
                margin-bottom: 12px;
                padding: 0 2px;
                padding-bottom: max(10px, env(safe-area-inset-bottom, 0px));
                align-items: stretch;
            }
            body.scripture-reader .book-nav-primary {
                grid-row: 1;
                min-height: 48px;
                padding: 12px 10px;
                font-size: 16px;
                font-weight: 700;
                border-radius: 14px;
                box-shadow: 0 3px 12px rgba(74, 44, 17, 0.18);
                letter-spacing: 0.02em;
                -webkit-tap-highlight-color: transparent;
                touch-action: manipulation;
            }
            body.scripture-reader .book-nav-primary:active {
                filter: brightness(0.95);
                box-shadow: 0 1px 6px rgba(74, 44, 17, 0.2);
            }
            body.scripture-reader #prev_page_button { grid-column: 1; }
            body.scripture-reader #next_page_button { grid-column: 2; }
            body.scripture-reader .nav-label--full { display: none; }
            body.scripture-reader .nav-label--compact { display: inline; }
            body.scripture-reader .jump-wrap {
                grid-column: 1 / -1;
                grid-row: 2;
                width: 100%;
                box-sizing: border-box;
                flex-wrap: nowrap;
                justify-content: center;
                gap: 8px;
                padding: 12px 14px;
                background: linear-gradient(180deg, #fffaf2 0%, #fff5e6 100%);
                border: 1px solid #d9b68e;
                border-radius: 14px;
                box-shadow: inset 0 1px 0 rgba(255, 255, 255, 0.7);
            }
            body.scripture-reader .jump-label { flex-shrink: 0; font-size: 13px; color: #5c3d1e; }
            body.scripture-reader .jump-label__full { display: none; }
            body.scripture-reader .jump-label__compact { display: inline; }
            body.scripture-reader .jump-wrap input {
                width: 56px;
                min-width: 48px;
                padding: 8px 6px;
                font-size: 16px;
                border-radius: 10px;
            }
            body.scripture-reader .jump-wrap .total-pages { font-size: 14px; min-width: auto; color: #6d4621; }
            body.scripture-reader .jump-go-btn { padding: 8px 16px; border-radius: 10px; font-size: 14px; flex-shrink: 0; }
            body.scripture-reader .book-nav--bottom {
                display: grid;
                grid-template-columns: 1fr 1fr;
                grid-template-rows: auto;
                gap: 10px;
                max-width: 100%;
                margin-top: 14px;
                margin-bottom: max(12px, env(safe-area-inset-bottom, 0px));
                padding: 0 2px;
            }
            body.scripture-reader .book-nav--bottom .book-nav-primary {
                grid-row: 1;
                min-height: 48px;
                padding: 12px 10px;
                font-size: 16px;
                font-weight: 700;
                border-radius: 14px;
                box-shadow: 0 3px 12px rgba(74, 44, 17, 0.18);
                letter-spacing: 0.02em;
                -webkit-tap-highlight-color: transparent;
                touch-action: manipulation;
            }
            body.scripture-reader .book-nav--bottom .book-nav-primary:active {
                filter: brightness(0.95);
                box-shadow: 0 1px 6px rgba(74, 44, 17, 0.2);
            }
            body.scripture-reader #prev_page_button_bottom { grid-column: 1; }
            body.scripture-reader #next_page_button_bottom { grid-column: 2; }
            body.scripture-reader .header h1 { font-size: 1.35rem; line-height: 1.35; padding: 0 4px; }
            body.scripture-reader .back-link { font-size: 16px; margin-bottom: 8px; }
            /* Mobile: chỉ hiện 1 trang */
            body.scripture-reader .reader-pages { grid-template-columns: minmax(0, 1fr); }
            body.scripture-reader .reader-page .reader-page-text { font-size: 17px; line-height: 1.5; }
        }
    </style>
</head>
<body class="scripture-reader {{ $pdfUrl ? 'pdf-mode' : '' }}">
    <x-site-header class="shrink-0" active-slug="doc-kinh" />
    <x-mobile-site-base />
    <x-site-mobile-nav-drawer active-slug="doc-kinh" />
    <div class="container">
        <a class="back-link" href="{{ route('tools.show', 'doc-kinh') }}">← Quay lại Đọc kinh</a>
        <div class="header">
            <h1>{{ $scripture->title }}</h1>
        </div>

        @php
            $isPdfMode = $pdfUrl !== null;
            $totalPages = $isPdfMode ? (int) ($pdfPageCount ?: 1) : count($pages);
            $pageImageBase = $isPdfMode ? route('scriptures.page', ['scripture' => $scripture->id, 'page' => '__PAGE__']) : null;
        @endphp

        <div class="book-nav">
            <button id="prev_page_button" type="button" class="book-nav-primary">
                <span class="nav-label nav-label--full">← Trang trước</span>
                <span class="nav-label nav-label--compact">‹ Trước</span>
            </button>
            <div class="jump-wrap">
                <label for="jump_to_page" class="jump-label"><span class="jump-label__full">Đi tới trang</span><span class="jump-label__compact">Trang</span></label>
                <input id="jump_to_page" type="number" inputmode="numeric" min="1" step="1" value="1" aria-label="Số trang">
                <span class="total-pages" id="total_pages_label">/ {{ $totalPages }}</span>
                <button id="jump_to_page_button" type="button" class="jump-go-btn">Đi</button>
            </div>
            <button id="next_page_button" type="button" class="book-nav-primary">
                <span class="nav-label nav-label--full">Trang sau →</span>
                <span class="nav-label nav-label--compact">Sau ›</span>
            </button>
        </div>
        <div id="jump_message" class="jump-message"></div>

        <div class="reader-stage">
            <div id="reader_loading" class="reader-loading">
                <div class="reader-loading-card">
                    <span class="reader-loading-spinner" aria-hidden="true"></span>
                    <span id="reader_loading_text">Đang tải dữ liệu kinh...</span>
                </div>
            </div>
            <div id="reader_pages" class="reader-pages" aria-live="polite"></div>
        </div>

        <div class="book-nav book-nav--bottom" aria-label="Điều hướng cuối trang">
            <button id="prev_page_button_bottom" type="button" class="book-nav-primary">
                <span class="nav-label nav-label--full">← Trang trước</span>
                <span class="nav-label nav-label--compact">‹ Trước</span>
            </button>
            <button id="next_page_button_bottom" type="button" class="book-nav-primary">
                <span class="nav-label nav-label--full">Trang sau →</span>
                <span class="nav-label nav-label--compact">Sau ›</span>
            </button>
        </div>
    </div>

    <script>
        (function () {
            'use strict';

            var IS_PDF = @json($isPdfMode);
            var TOTAL_PAGES = @json($totalPages);
            var PAGE_IMAGE_BASE = @json($pageImageBase);
            var TEXT_PAGES = @json($isPdfMode ? [] : $pages);

            var MOBILE_QUERY = '(max-width: 720px)';

            var stage = document.getElementById('reader_pages');
            var loading = document.getElementById('reader_loading');
            var loadingText = document.getElementById('reader_loading_text');
            var jumpInput = document.getElementById('jump_to_page');
            var jumpButton = document.getElementById('jump_to_page_button');
            var totalPagesLabel = document.getElementById('total_pages_label');
            var jumpMessage = document.getElementById('jump_message');
            var prevButton = document.getElementById('prev_page_button');
            var nextButton = document.getElementById('next_page_button');
            var prevButtonBottom = document.getElementById('prev_page_button_bottom');
            var nextButtonBottom = document.getElementById('next_page_button_bottom');

            var currentPage = 1;
            var renderedPages = {};
            var pendingPages = {};

            function isMobileLayout() {
                return window.matchMedia(MOBILE_QUERY).matches;
            }

            /* Trên desktop hiển thị 2 trang cạnh nhau (trang lẻ, trang chẵn);
               trên mobile chỉ hiện 1 trang. */
            function visiblePageNumbers(page) {
                if (isMobileLayout()) {
                    return [page];
                }
                /* Bắt đầu từ trang lẻ để mỗi "cặp" là 2 trang liên tiếp. */
                var start = (page % 2 === 0) ? page - 1 : page;
                if (start < 1) {
                    start = 1;
                }
                var numbers = [start];
                if (start + 1 <= TOTAL_PAGES) {
                    numbers.push(start + 1);
                }
                return numbers;
            }

            function setLoading(active, message) {
                if (message) {
                    loadingText.textContent = message;
                }
                loading.classList.toggle('is-active', active);
            }

            function pageUrl(page) {
                return PAGE_IMAGE_BASE.replace('__PAGE__', String(page));
            }

            function buildPageElement(page) {
                var wrapper = document.createElement('div');
                wrapper.className = 'reader-page';
                wrapper.setAttribute('data-page', String(page));

                if (!IS_PDF) {
                    var textBox = document.createElement('div');
                    textBox.className = 'reader-page-text';
                    var paragraph = document.createElement('p');
                    paragraph.textContent = TEXT_PAGES[page - 1] || '';
                    textBox.appendChild(paragraph);
                    wrapper.appendChild(textBox);
                    return wrapper;
                }

                wrapper.classList.add('is-loading');

                var image = document.createElement('img');
                image.alt = 'Trang ' + page;
                image.loading = 'eager';
                image.decoding = 'async';
                image.width = 672;
                image.addEventListener('load', function () {
                    wrapper.classList.remove('is-loading');
                    renderedPages[page] = true;
                    if (pendingPages[page]) {
                        pendingPages[page]();
                        delete pendingPages[page];
                    }
                });
                image.addEventListener('error', function () {
                    wrapper.classList.remove('is-loading');
                    wrapper.innerHTML = '<div class="reader-page-text"><p style="text-align:center;color:#8b5e34">Không tải được trang ' + page + '.</p></div>';
                    if (pendingPages[page]) {
                        pendingPages[page]();
                        delete pendingPages[page];
                    }
                });
                image.src = pageUrl(page);

                wrapper.appendChild(image);
                return wrapper;
            }

            function waitForPage(page) {
                if (renderedPages[page]) {
                    return Promise.resolve();
                }
                return new Promise(function (resolve) {
                    if (!pendingPages[page]) {
                        pendingPages[page] = resolve;
                    }
                });
            }

            function render(page) {
                currentPage = page;
                jumpInput.value = String(page);
                jumpMessage.textContent = '';

                var numbers = visiblePageNumbers(page);
                stage.innerHTML = '';
                numbers.forEach(function (number) {
                    stage.appendChild(buildPageElement(number));
                });

                /* Tải trước vài trang kế tiếp để lật trang không bị trễ. */
                var prefetch = [];
                if (isMobileLayout()) {
                    prefetch = [page + 1, page + 2];
                } else {
                    prefetch = [numbers[numbers.length - 1] + 1, numbers[numbers.length - 1] + 2];
                }
                prefetch.forEach(function (number) {
                    if (number < 1 || number > TOTAL_PAGES || renderedPages[number]) {
                        return;
                    }
                    var preloader = new Image();
                    preloader.decoding = 'async';
                    preloader.src = pageUrl(number);
                    renderedPages[number] = true;
                });
            }

            function clampPage(page) {
                var parsed = parseInt(page, 10);
                if (isNaN(parsed)) {
                    return null;
                }
                if (parsed < 1) {
                    return 1;
                }
                if (parsed > TOTAL_PAGES) {
                    return TOTAL_PAGES;
                }
                return parsed;
            }

            function gotoPage(page) {
                var normalized = clampPage(page);
                if (normalized === null) {
                    jumpMessage.textContent = 'Vui lòng nhập số trang hợp lệ.';
                    return;
                }
                if (parseInt(page, 10) !== normalized) {
                    jumpMessage.textContent = 'Đã giới hạn trong khoảng 1 đến ' + TOTAL_PAGES + '.';
                }
                render(normalized);
                window.scrollTo({ top: 0, behavior: 'smooth' });
            }

            function bindControls() {
                jumpButton.addEventListener('click', function () {
                    gotoPage(jumpInput.value);
                });

                jumpInput.addEventListener('keydown', function (event) {
                    if (event.key === 'Enter') {
                        event.preventDefault();
                        gotoPage(jumpInput.value);
                    }
                });

                jumpInput.addEventListener('blur', function () {
                    if (jumpInput.value === '') {
                        jumpInput.value = String(currentPage);
                        return;
                    }
                    gotoPage(jumpInput.value);
                });

                prevButton.addEventListener('click', function () { gotoPage(currentPage - 1); });
                prevButtonBottom.addEventListener('click', function () { gotoPage(currentPage - 1); });
                nextButton.addEventListener('click', function () { gotoPage(currentPage + 1); });
                nextButtonBottom.addEventListener('click', function () { gotoPage(currentPage + 1); });
            }

            function bindSwipe() {
                var target = document.querySelector('.reader-stage');
                if (!target) {
                    return;
                }
                var startX = 0;
                var startY = 0;
                target.addEventListener('touchstart', function (e) {
                    if (!e.touches.length) {
                        return;
                    }
                    startX = e.touches[0].clientX;
                    startY = e.touches[0].clientY;
                }, { passive: true });
                target.addEventListener('touchend', function (e) {
                    if (!e.changedTouches.length) {
                        return;
                    }
                    var dx = e.changedTouches[0].clientX - startX;
                    var dy = e.changedTouches[0].clientY - startY;
                    if (Math.abs(dx) < 56 || Math.abs(dx) < Math.abs(dy)) {
                        return;
                    }
                    gotoPage(dx < 0 ? currentPage + 1 : currentPage - 1);
                }, { passive: true });
            }

            function bindKeyboard() {
                document.addEventListener('keydown', function (event) {
                    if (event.target && /^(INPUT|TEXTAREA|SELECT)$/.test(event.target.tagName)) {
                        return;
                    }
                    if (event.key === 'ArrowRight' || event.key === 'PageDown') {
                        gotoPage(currentPage + 1);
                    } else if (event.key === 'ArrowLeft' || event.key === 'PageUp') {
                        gotoPage(currentPage - 1);
                    }
                });
            }

            /* Đổi bố cục desktop <-> mobile thì vẽ lại (số trang hiển thị khác nhau). */
            var mediaQuery = window.matchMedia(MOBILE_QUERY);
            var resizeTimer = null;
            function onLayoutChange() {
                clearTimeout(resizeTimer);
                resizeTimer = setTimeout(function () {
                    render(currentPage);
                }, 150);
            }
            if (mediaQuery.addEventListener) {
                mediaQuery.addEventListener('change', onLayoutChange);
            } else if (mediaQuery.addListener) {
                mediaQuery.addListener(onLayoutChange);
            }

            bindControls();
            bindSwipe();
            bindKeyboard();
            render(1);
        })();
    </script>
</body>
</html>
