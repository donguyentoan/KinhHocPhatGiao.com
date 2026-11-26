#!/usr/bin/env python3
"""Render một trang PDF thành ảnh JPEG bằng PyMuPDF (fitz).

Cách dùng:
    python3 render_pdf_page.py <đường dẫn PDF> <số trang> <chiều rộng px> <chất lượng> <file đầu ra>

Số trang được tính theo kiểu 1-based (trang đầu tiên là 1).
"""
import sys


def main() -> int:
    if len(sys.argv) != 6:
        print(
            "Usage: render_pdf_page.py <pdf> <page> <width> <quality> <output>",
            file=sys.stderr,
        )
        return 2

    pdf_path = sys.argv[1]
    page_number = int(sys.argv[2])
    target_width = int(sys.argv[3])
    quality = int(sys.argv[4])
    output_path = sys.argv[5]

    try:
        import fitz  # PyMuPDF
    except ImportError:
        print(
            "Thiếu thư viện PyMuPDF. Cài bằng: pip3 install PyMuPDF",
            file=sys.stderr,
        )
        return 3

    try:
        document = fitz.open(pdf_path)
    except Exception as exc:  # noqa: BLE001
        print(f"Không mở được PDF: {exc}", file=sys.stderr)
        return 4

    try:
        if page_number < 1 or page_number > document.page_count:
            print(
                f"Trang {page_number} nằm ngoài tài liệu ({document.page_count} trang).",
                file=sys.stderr,
            )
            return 5

        page = document[page_number - 1]

        # Chọn scale để chiều rộng ảnh ra đúng target_width.
        base_width = page.rect.width or 1.0
        scale = target_width / base_width

        pixmap = page.get_pixmap(matrix=fitz.Matrix(scale, scale), alpha=False)
        data = pixmap.tobytes("jpeg", jpg_quality=quality)

        with open(output_path, "wb") as handle:
            handle.write(data)
    finally:
        document.close()

    return 0


if __name__ == "__main__":
    sys.exit(main())
