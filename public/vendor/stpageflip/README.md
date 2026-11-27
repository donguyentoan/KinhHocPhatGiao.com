# StPageFlip

Thư viện lật trang sách (page flip) cho web, dùng cho trang đọc kinh.

- **Phiên bản**: v2.0.0
- **Nguồn**: https://github.com/Nodlik/StPageFlip
- **License**: MIT — https://github.com/Nodlik/StPageFlip/blob/master/LICENSE

## File trong thư mục này

| File | Nguồn gốc |
|---|---|
| `page-flip.browser.js` | `https://github.com/Nodlik/StPageFlip/releases/download/v2.0.0/page-flip.browser.js` |
| `stPageFlip.css` | `https://raw.githubusercontent.com/Nodlik/StPageFlip/master/src/Style/stPageFlip.css` |

## Cách dùng

```html
<link href="/vendor/stpageflip/stPageFlip.css" type="text/css" rel="stylesheet">
<script src="/vendor/stpageflip/page-flip.browser.js"></script>
```

```js
const book = new St.PageFlip(rootElement, {
    width: 450,
    height: 607,
    size: 'fixed',      // 'fixed' = cố định, 'stretch' = co giãn theo container
    usePortrait: true,  // cho phép chuyển sang 1 trang khi hẹp
    autoSize: false,
    flippingTime: 750,
    showCover: false,
    mobileScrollSupport: true,
    drawShadow: true,
    maxShadowOpacity: 1,
    clickEventForward: true,
    showPageCorners: true,
    disableFlipByClick: false,
    useMouseEvents: true,
    swipeDistance: 30,
    startPage: 0,
    startZIndex: 0
});

// Nạp các trang từ phần tử HTML có class "stf__item"
book.loadFromHTML(document.querySelectorAll('.stf__item'));

// Điều hướng (index 0-based)
book.turnToPage(2);        // tới trang thứ 3
book.turnToNextPage();
book.turnToPrevPage();

// Sự kiện
book.on('flip', (e) => console.log(e.data));   // index 0-based của trang trái của spread
book.on('changeOrientation', (e) => console.log(e.data)); // 'portrait' | 'landscape'
```

## Lưu ý quan trọng

- `width` và `height` **luôn phải > 0**, kể cả khi `size: 'stretch'`. Thư viện ném lỗi
  `Invalid width or height` nếu để 0.
- Ở chế độ `landscape` (2 trang), `getCurrentPageIndex()` trả về index của **trang trái** của spread.
  Trang đang đọc là `index + 2` (trang phải), trừ khi spread chỉ còn 1 trang.
