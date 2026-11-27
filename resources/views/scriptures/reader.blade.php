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
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;600;700;800&display=swap" rel="stylesheet">
    <link href="/vendor/stpageflip/stPageFlip.css" type="text/css" rel="stylesheet">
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

        /* ---------- StPageFlip: container + page ---------- */
        .book-wrap {
            width: 900px;
            margin: 0 auto;
            position: relative;
        }
        #mybook {
            position: relative;
            margin: 0 auto;
        }
        #mybook.stf__parent {
            width: 100%;
            height: 100%;
        }
        #mybook .stf__block {
            background: #fffaf2;
            border-radius: 10px;
            box-shadow: 0 8px 28px rgba(74, 44, 17, 0.1);
            overflow: hidden;
        }
        #mybook .stf__item {
            background: #fffaf2;
        }
        #mybook .stf__item canvas,
        #mybook .stf__item img {
            display: block;
            width: 100%;
            height: 100%;
        }

        /* Nội dung text của 1 trang kinh */
        .sutra-page {
            width: 100%;
            height: 100%;
            box-sizing: border-box;
            background: #fffaf2;
            overflow: hidden;
        }
        .sutra-page p {
            margin: 0;
            font-size: 18px;
            line-height: 1.42;
            text-align: left;
            white-space: pre-wrap;
            word-break: break-word;
        }
        .sutra-page--empty { background: #fffaf2; }

        /* Ảnh PDF render từ pdf.js */
        .pdf-page {
            width: 100%;
            height: 100%;
            object-fit: fill;
            background: #fff;
            display: block;
        }
        .pdf-page.is-loading {
            background: linear-gradient(90deg, #f5eee4 0%, #ffffff 50%, #f5eee4 100%);
        }

        .book-placeholder { text-align: center; color: #8b5e34; font-weight: 700; margin: 24px auto; }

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

        /* Mobile ≤720px: 1 trang, full width */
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
            body.scripture-reader .book-wrap { width: 100%; max-width: 100%; }
            body.scripture-reader .sutra-page { padding: 16px 14px; }
            body.scripture-reader .sutra-page p { font-size: 17px; line-height: 1.5; }
        }
    </style>
</head>
<body class="scripture-reader">
    <x-site-header class="shrink-0" active-slug="doc-kinh" />
    <x-site-mobile-nav-drawer active-slug="doc-kinh" />
    <div class="container">
        <a class="back-link" href="{{ route('tools.show', 'doc-kinh') }}">← Quay lại Đọc kinh</a>
        <div class="header">
            <h1>{{ $scripture->title }}</h1>
        </div>
        <div class="book-nav">
            <button id="prev_page_button" type="button" class="book-nav-primary">
                <span class="nav-label nav-label--full">← Trang trước</span>
                <span class="nav-label nav-label--compact">‹ Trước</span>
            </button>
            <div class="jump-wrap">
                <label for="jump_to_page" class="jump-label"><span class="jump-label__full">Đi tới trang</span><span class="jump-label__compact">Trang</span></label>
                <input id="jump_to_page" type="number" inputmode="numeric" min="1" step="1" value="1" aria-label="Số trang">
                <span class="total-pages" id="total_pages_label">/ {{ count($pages) }}</span>
                <button id="jump_to_page_button" type="button" class="jump-go-btn">Đi</button>
            </div>
            <button id="next_page_button" type="button" class="book-nav-primary">
                <span class="nav-label nav-label--full">Trang sau →</span>
                <span class="nav-label nav-label--compact">Sau ›</span>
            </button>
        </div>
        <div id="jump_message" class="jump-message"></div>
        <div class="book-wrap" id="book_wrap">
            <div id="reader_loading" class="reader-loading">
                <div class="reader-loading-card">
                    <span class="reader-loading-spinner" aria-hidden="true"></span>
                    <span id="reader_loading_text">Đang tải dữ liệu kinh...</span>
                </div>
            </div>
            <div id="mybook">
                @if($pdfUrl)
                    <div class="stf__parent">
                        <div class="stf__block">
                            <div class="stf__item" data-density="hard">
                                <div class="sutra-page sutra-page--empty">
                                    <p class="book-placeholder">Đang tải PDF...</p>
                                </div>
                            </div>
                        </div>
                    </div>
                @else
                    <div class="stf__parent">
                        <div class="stf__block">
                            @foreach($pages as $index => $page)
                                <div class="stf__item">
                                    <div class="sutra-page">
                                        <p>{!! nl2br(e($page)) !!}</p>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif
            </div>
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

    <script src="/vendor/stpageflip/page-flip.browser.js"></script>
    <script>
        (function () {
            'use strict';

            const MOBILE_QUERY = '(max-width: 720px)';
            const DESKTOP_PAGE_WIDTH = 450;
            const DESKTOP_PAGE_HEIGHT = 607;

            function isMobileLayout() {
                return window.matchMedia(MOBILE_QUERY).matches;
            }

            const initialMobileLayout = isMobileLayout();

            const bookEl = document.getElementById('mybook');
            const loadingEl = document.getElementById('reader_loading');
            const loadingTextEl = document.getElementById('reader_loading_text');
            const jumpInput = document.getElementById('jump_to_page');
            const jumpButton = document.getElementById('jump_to_page_button');
            const totalPagesLabel = document.getElementById('total_pages_label');
            const jumpMessage = document.getElementById('jump_message');
            const prevButtons = [document.getElementById('prev_page_button'), document.getElementById('prev_page_button_bottom')];
            const nextButtons = [document.getElementById('next_page_button'), document.getElementById('next_page_button_bottom')];

            let pageFlip = null;
            let totalPages = 1;
            let currentPage = 1;
            let loadingTasks = new Set();
            let pendingJumpPage = null;

            /* StPageFlip có thể đổi orientation (landscape = 2 trang, portrait = 1 trang)
               khi kích thước container thay đổi → đọc trực tiếp từ thư viện. */
            function isSpreadMode() {
                if (!pageFlip) return !initialMobileLayout;
                return pageFlip.getOrientation() === 'landscape';
            }

            /* Số trang nhảy mỗi lần bấm nút mũi tên (desktop lật 2 trang, mobile lật 1 trang) */
            function stepSize() {
                return isSpreadMode() ? 2 : 1;
            }

            function setReaderLoading(active, message) {
                if (message) {
                    loadingTextEl.textContent = message;
                }
                loadingEl.classList.toggle('is-active', !!active);
            }

            function beginLoadingTask(key, message) {
                loadingTasks.add(key);
                setReaderLoading(true, message);
            }

            function endLoadingTask(key) {
                loadingTasks.delete(key);
                if (loadingTasks.size === 0) {
                    setReaderLoading(false);
                }
            }

            function normalizePage(value) {
                const parsed = parseInt(value, 10);
                if (Number.isNaN(parsed)) return null;
                if (parsed < 1) return 1;
                if (parsed > totalPages) return totalPages;
                return parsed;
            }

            function setTotalPages(total) {
                const safeTotal = Math.max(1, parseInt(total, 10) || 1);
                totalPages = safeTotal;
                jumpInput.setAttribute('max', String(safeTotal));
                totalPagesLabel.textContent = '/ ' + safeTotal;
                if (currentPage > safeTotal) {
                    currentPage = safeTotal;
                }
                jumpInput.value = currentPage;
            }

            function setCurrentPage(page, showClampNotice) {
                const normalized = normalizePage(page);
                if (normalized === null) return false;
                currentPage = normalized;
                jumpInput.value = currentPage;
                if (showClampNotice && parseInt(page, 10) !== normalized) {
                    jumpMessage.textContent = 'Đã giới hạn trong khoảng 1 đến ' + totalPages + '.';
                } else {
                    jumpMessage.textContent = '';
                }
                return true;
            }

            /* Trang đang đọc hiện tại:
               - portrait (1 trang): chính là currentPageIndex + 1
               - landscape (2 trang): trang bên phải của spread, tức currentPageIndex + 2
                 (trừ khi spread chỉ còn 1 trang) */
            function readingPageFrom(index) {
                const leftPage = index + 1;
                if (!isSpreadMode()) {
                    return leftPage;
                }
                const rightPage = leftPage + 1;
                return rightPage <= totalPages ? rightPage : leftPage;
            }

            function gotoPage(page, showClampNotice) {
    const normalized = normalizePage(page);
    if (normalized === null) {
        jumpMessage.textContent = 'Vui lòng nhập số trang hợp lệ.';
        return;
    }

    setCurrentPage(normalized, showClampNotice);
    if (!pageFlip) return;

    const targetIndex = normalized - 1;

    if (typeof window.__boostAroundPdfPage === 'function') {
        window.__boostAroundPdfPage(normalized);
    }

    // Lưu lại trang người dùng chủ động nhảy tới để sự kiện 'flip' không ghi đè sang trang còn lại trong spread 2 trang
    pendingJumpPage = normalized;

    if (typeof pageFlip.flip === 'function') {
        pageFlip.flip(targetIndex, 'bottom');
    } else if (typeof pageFlip.turnToPage === 'function') {
        pageFlip.turnToPage(targetIndex);
    }

    // Fallback đồng bộ ngay nếu turnToPage chạy không phát sự kiện 'flip'
    const actualIndex = pageFlip.getCurrentPageIndex();
    if (typeof actualIndex === 'number') {
        const leftPage = actualIndex + 1;
        const rightPage = leftPage + 1;
        const onScreen = isSpreadMode()
            ? (normalized === leftPage || normalized === rightPage)
            : (normalized === leftPage);

        if (onScreen) {
            setCurrentPage(normalized, false);
        }
    }
}

            /* Nút mũi tên: nhảy theo bước của chế độ hiển thị hiện tại */
            function goPrevious() {
                flipStep('prev');
            }

            function goNext() {
                flipStep('next');
            }

            function collectPageElements() {
                return Array.prototype.slice.call(bookEl.querySelectorAll('.stf__item'));
            }

            function buildSettings() {
                if (initialMobileLayout) {
                    return {
                        /* StPageFlip yêu cầu width/height > 0 ngay cả khi size = 'stretch'
                           (chỉ dùng width/height làm giá trị khởi tạo, kích thước thật do container quyết định). */
                        width: 500,
                        height: 560,
                        size: 'stretch',
                        minWidth: 280,
                        maxWidth: 900,
                        minHeight: 380,
                        maxHeight: 1200,
                        autoSize: true,
                        maxShadowOpacity: 0.5,
                        showCover: false,
                        mobileScrollSupport: true,
                        usePortrait: true,
                        disableFlipByClick: false,
                        useMouseEvents: true,
                        swipeDistance: 30,
                        clickEventForward: true,
                        showPageCorners: false,
                        flippingTime: 700,
                        startPage: 0,
                        startZIndex: 0,
                        drawShadow: true
                    };
                }

                return {
                    width: DESKTOP_PAGE_WIDTH,
                    height: DESKTOP_PAGE_HEIGHT,
                    size: 'fixed',
                    autoSize: false,
                    maxShadowOpacity: 1,
                    showCover: false,
                    mobileScrollSupport: true,
                    usePortrait: false,
                    disableFlipByClick: false,
                    useMouseEvents: true,
                    swipeDistance: 30,
                    clickEventForward: true,
                    showPageCorners: true,
                    flippingTime: 750,
                    startPage: 0,
                    startZIndex: 0,
                    drawShadow: true
                };
            }

            function initPageFlip() {
                if (pageFlip) return;
                if (typeof St === 'undefined' || !St.PageFlip) return;

                const pages = collectPageElements();
                if (pages.length === 0) return;

                pageFlip = new St.PageFlip(bookEl, buildSettings());

                pageFlip.on('flip', function (event) {
    const rawIndex = typeof event.data === 'number'
        ? event.data
        : (typeof pageFlip.getCurrentPageIndex === 'function'
            ? pageFlip.getCurrentPageIndex()
            : currentPage - 1);

    const safeIndex = Math.max(0, Math.min(totalPages - 1, rawIndex));
    const leftPage = safeIndex + 1;
    const rightPage = leftPage + 1;

    let nextPage = readingPageFrom(safeIndex);

    // Nếu vừa nhảy bằng ô "Đi tới trang" và trang đó nằm trong spread đang hiển thị thì giữ nguyên số trang đó
    if (pendingJumpPage !== null) {
        const isTargetVisible = isSpreadMode()
            ? (pendingJumpPage === leftPage || pendingJumpPage === rightPage)
            : (pendingJumpPage === leftPage);
        if (isTargetVisible) {
            nextPage = pendingJumpPage;
        }
        pendingJumpPage = null;
    }

    currentPage = nextPage;
        jumpMessage.textContent = '';
        if (document.activeElement !== jumpInput) {
            jumpInput.value = currentPage;
        }
    });

                pageFlip.on('changeOrientation', function () {
                    if (pageFlip) {
                        pageFlip.update();
                    }
                });

                pageFlip.loadFromHTML(pages);
                setCurrentPage(1, false);
            }

            /**
             * Thay toàn bộ page element (dùng khi PDF render xong).
             * Giữ nguyên trang hiện tại.
             */
            function replacePages(newPages) {
                if (!pageFlip) {
                    renderPageElements(newPages);
                    initPageFlip();
                    return;
                }
                renderPageElements(newPages);
                pageFlip.updateFromHtml(collectPageElements());
            }

            function renderPageElements(pages) {
                const block = bookEl.querySelector('.stf__block');
                if (!block) return;
                block.innerHTML = '';
                pages.forEach(function (pageHtml) {
                    const holder = document.createElement('div');
                    holder.innerHTML = pageHtml;
                    while (holder.firstChild) {
                        block.appendChild(holder.firstChild);
                    }
                });
            }

            function buildTextPageHtml(page) {
                const escaped = String(page)
                    .replace(/&/g, '&amp;')
                    .replace(/</g, '&lt;')
                    .replace(/>/g, '&gt;')
                    .replace(/\n/g, '<br>');
                return '<div class="stf__item"><div class="sutra-page"><p>' + escaped + '</p></div></div>';
            }

            function renderTextFallback() {
                const textPages = @json($pages);
                const fallbackPages = [];

                if (Array.isArray(textPages) && textPages.length) {
                    textPages.forEach(function (page) {
                        fallbackPages.push(buildTextPageHtml(page));
                    });
                } else {
                    fallbackPages.push('<div class="stf__item"><div class="sutra-page"><p class="book-placeholder">Không có nội dung để hiển thị.</p></div></div>');
                }

                setTotalPages(Array.isArray(textPages) && textPages.length ? textPages.length : 1);

                if (pageFlip) {
                    replacePages(fallbackPages);
                } else {
                    renderPageElements(fallbackPages);
                    initPageFlip();
                }
            }

            /* ================= PDF mode ================= */
            @if($pdfUrl)
            (function () {
                const pdfUrl = @json($pdfUrl);

                const pdfLibSources = [
                    'https://cdnjs.cloudflare.com/ajax/libs/pdf.js/2.16.105/pdf.min.js',
                    'https://cdn.jsdelivr.net/npm/pdfjs-dist@2.16.105/build/pdf.min.js',
                    'https://unpkg.com/pdfjs-dist@2.16.105/build/pdf.min.js'
                ];
                const pdfWorkerSources = [
                    'https://cdnjs.cloudflare.com/ajax/libs/pdf.js/2.16.105/pdf.worker.min.js',
                    'https://cdn.jsdelivr.net/npm/pdfjs-dist@2.16.105/build/pdf.worker.min.js',
                    'https://unpkg.com/pdfjs-dist@2.16.105/build/pdf.worker.min.js'
                ];

                function loadScript(url) {
                    return new Promise(function (resolve, reject) {
                        const script = document.createElement('script');
                        script.src = url;
                        script.async = true;
                        script.onload = function () { resolve(url); };
                        script.onerror = function () { reject(new Error('Failed: ' + url)); };
                        document.head.appendChild(script);
                    });
                }

                function loadFirstAvailable(urls, index) {
                    const i = index || 0;
                    if (i >= urls.length) {
                        return Promise.reject(new Error('All script sources failed'));
                    }
                    return loadScript(urls[i]).catch(function () {
                        return loadFirstAvailable(urls, i + 1);
                    });
                }

                function resolveWorkerSrc() {
                    const libSrc = (document.querySelector('script[src*="pdf.min.js"]') || {}).src || '';
                    if (libSrc.includes('jsdelivr')) return pdfWorkerSources[1];
                    if (libSrc.includes('unpkg')) return pdfWorkerSources[2];
                    return pdfWorkerSources[0];
                }

                function maxRenderSize() {
                    if (!initialMobileLayout) {
                        return { maxW: DESKTOP_PAGE_WIDTH, maxH: DESKTOP_PAGE_HEIGHT };
                    }
                    const maxW = Math.max(240, Math.floor(window.innerWidth - 24));
                    const maxH = Math.floor(window.innerHeight * 0.72);
                    return { maxW: maxW, maxH: maxH };
                }

                async function renderPdf() {
                    if (typeof pdfjsLib === 'undefined') {
                        throw new Error('pdfjsLib not found');
                    }
                    beginLoadingTask('initial-load', 'Đang tải PDF...');

                    pdfjsLib.GlobalWorkerOptions.workerSrc = resolveWorkerSrc();

                    const pdfDoc = await pdfjsLib.getDocument(pdfUrl).promise;
                    const originalPageCount = pdfDoc.numPages;
                    const eagerPageCount = Math.min(initialMobileLayout ? 8 : 10, originalPageCount);
                    const tinyPlaceholder = 'data:image/gif;base64,R0lGODlhAQABAIAAAAAAAP///ywAAAAAAQABAAACAUwAOw==';

                    const renderedPages = {};
                    const pageWaiters = {};
                    const queuedPages = {};
                    const pendingPages = [];
                    let pumpScheduled = false;
                    let renderInProgress = false;

                    const pageHtmls = [];
                    for (let i = 1; i <= originalPageCount; i++) {
                        pageHtmls.push(
                            '<div class="stf__item"><div class="sutra-page sutra-page--empty">' +
                            '<img class="pdf-page is-loading" data-page="' + i + '" src="' + tinyPlaceholder + '" alt="Trang ' + i + '">' +
                            '</div></div>'
                        );
                    }

                    setTotalPages(originalPageCount);

                    /* Đưa page element (chứa <img>) vào DOM TRƯỚC khi render ảnh,
                       nếu không các <img> sẽ chưa tồn tại lúc gán dữ liệu. */
                    if (pageFlip) {
                        replacePages(pageHtmls);
                    } else {
                        renderPageElements(pageHtmls);
                        initPageFlip();
                    }

                    function settlePageWaiters(pageNumber) {
                        const waiters = pageWaiters[pageNumber] || [];
                        waiters.forEach(function (resolve) { resolve(); });
                        pageWaiters[pageNumber] = [];
                    }

                    async function renderPageToImage(pageNumber) {
                        if (renderedPages[pageNumber]) return;

                        const page = await pdfDoc.getPage(pageNumber);
                        const viewport = page.getViewport({ scale: 1 });
                        const limits = maxRenderSize();
                        const fitScale = Math.min(
                            limits.maxW / viewport.width,
                            limits.maxH / viewport.height
                        );
                        const scaledViewport = page.getViewport({ scale: fitScale });

                        const canvas = document.createElement('canvas');
                        const ctx = canvas.getContext('2d');
                        const cw = Math.max(1, Math.floor(scaledViewport.width));
                        const ch = Math.max(1, Math.floor(scaledViewport.height));
                        canvas.width = cw;
                        canvas.height = ch;
                        ctx.fillStyle = '#ffffff';
                        ctx.fillRect(0, 0, cw, ch);

                        const offsetX = Math.floor((cw - scaledViewport.width) / 2);
                        const offsetY = Math.floor((ch - scaledViewport.height) / 2);

                        await page.render({
                            canvasContext: ctx,
                            viewport: scaledViewport,
                            transform: [1, 0, 0, 1, offsetX, offsetY]
                        }).promise;

                        const pageImage = canvas.toDataURL('image/jpeg', 0.92);
                        const img = bookEl.querySelector('img[data-page="' + pageNumber + '"]');
                        if (img) {
                            img.setAttribute('src', pageImage);
                            img.classList.remove('is-loading');
                        }
                        renderedPages[pageNumber] = true;
                        settlePageWaiters(pageNumber);
                    }

                    function enqueuePage(pageNumber, highPriority) {
                        if (pageNumber < 1 || pageNumber > originalPageCount) return;
                        if (renderedPages[pageNumber] || queuedPages[pageNumber]) return;
                        queuedPages[pageNumber] = true;
                        if (highPriority) {
                            pendingPages.unshift(pageNumber);
                        } else {
                            pendingPages.push(pageNumber);
                        }
                    }

                    async function pumpRenderQueue() {
                        if (renderInProgress) return;
                        const nextPage = pendingPages.shift();
                        if (!nextPage) return;
                        delete queuedPages[nextPage];
                        renderInProgress = true;
                        try {
                            await renderPageToImage(nextPage);
                        } catch (error) {
                            settlePageWaiters(nextPage);
                        } finally {
                            renderInProgress = false;
                            schedulePump();
                        }
                    }

                    function schedulePump() {
                        if (pumpScheduled) return;
                        if (!pendingPages.length) return;
                        pumpScheduled = true;
                        const kick = function () {
                            pumpScheduled = false;
                            pumpRenderQueue();
                        };
                        if (typeof window.requestIdleCallback === 'function') {
                            window.requestIdleCallback(kick, { timeout: 1200 });
                        } else {
                            window.setTimeout(kick, 0);
                        }
                    }

                    function boostAroundPage(centerPage) {
                        const safeCenter = normalizePage(centerPage);
                        if (safeCenter === null) return;
                        const windowRadius = 4;
                        for (let offset = 0; offset <= windowRadius; offset++) {
                            enqueuePage(safeCenter + offset, true);
                            if (offset > 0) {
                                enqueuePage(safeCenter - offset, true);
                            }
                        }
                        schedulePump();
                    }

                    // Render các trang đầu trước để hiển thị ngay
                    // (page element + <img> đã có trong DOM từ bước replacePages ở trên)
                    for (let i = 1; i <= eagerPageCount; i++) {
                        await renderPageToImage(i);
                    }

                    endLoadingTask('initial-load');
                    boostAroundPage(1);

                    for (let i = eagerPageCount + 1; i <= originalPageCount; i++) {
                        enqueuePage(i, false);
                    }
                    schedulePump();
                }

                loadFirstAvailable(pdfLibSources)
                    .then(renderPdf)
                    .catch(function () {
                        // PDF.js không tải được → lùi về bản text
                        setTotalPages(@json(count($pages)));
                        renderTextFallback();
                    });
            })();
            @else
            (function () {
                beginLoadingTask('initial-load', 'Đang tải dữ liệu kinh...');
                setTotalPages(@json(count($pages)));
                initPageFlip();
                endLoadingTask('initial-load');
            })();
            @endif

            /* ================= Điều hướng ================= */
            jumpButton.addEventListener('click', function () {
                gotoPage(jumpInput.value, true);
            });

            jumpInput.addEventListener('keydown', function (event) {
                if (event.key === 'Enter') {
                    event.preventDefault();
                    gotoPage(jumpInput.value, true);
                }
            });

            jumpInput.addEventListener('blur', function () {
                if (jumpInput.value === '') {
                    setCurrentPage(currentPage, false);
                    return;
                }
                const normalized = normalizePage(jumpInput.value);
                if (normalized === null) {
                    jumpMessage.textContent = 'Vui lòng nhập số trang hợp lệ.';
                    setCurrentPage(currentPage, false);
                }
            });

            prevButtons.forEach(function (button) {
                if (!button) return;
                button.addEventListener('click', function () {
                    goPrevious();
                });
            });

            nextButtons.forEach(function (button) {
                if (!button) return;
                button.addEventListener('click', function () {
                    goNext();
                });
            });

            /* Đổi layout desktop ↔ mobile thì reload để khởi tạo lại đúng nhánh */
            let resizeReloadTimer = null;
            let viewportDebounceTimer = null;
            function scheduleReloadIfLayoutCrossed() {
                if (isMobileLayout() === initialMobileLayout) return;
                clearTimeout(resizeReloadTimer);
                resizeReloadTimer = window.setTimeout(function () {
                    window.location.reload();
                }, 320);
            }
            function flipStep(direction) {
                if (!pageFlip) {
                    gotoPage(direction === 'next' ? currentPage + stepSize() : currentPage - stepSize(), false);
                    return;
                }

                // Nếu đang ở chế độ PDF và có boostAroundPage, ưu tiên render trang đích trước khi lật
                const targetPage = normalizePage(
                    direction === 'next' ? currentPage + stepSize() : currentPage - stepSize()
                );
                if (targetPage !== null && typeof window.__boostAroundPdfPage === 'function') {
                    window.__boostAroundPdfPage(targetPage);
                }

                // Thử lật có hiệu ứng bằng flipNext / flipPrev; fallback sang turnToPage nếu method không tồn tại
                if (direction === 'next' && typeof pageFlip.flipNext === 'function') {
                    pageFlip.flipNext('bottom');
                    return;
                }
                if (direction === 'prev' && typeof pageFlip.flipPrev === 'function') {
                    pageFlip.flipPrev('bottom');
                    return;
                }

                gotoPage(direction === 'next' ? currentPage + stepSize() : currentPage - stepSize(), false);
            }
            window.addEventListener('resize', function () {
                clearTimeout(viewportDebounceTimer);
                viewportDebounceTimer = window.setTimeout(scheduleReloadIfLayoutCrossed, 280);
            });
            if (window.visualViewport) {
                window.visualViewport.addEventListener('resize', function () {
                    clearTimeout(viewportDebounceTimer);
                    viewportDebounceTimer = window.setTimeout(scheduleReloadIfLayoutCrossed, 280);
                });
            }
        })();
    </script>
</body>
</html>
