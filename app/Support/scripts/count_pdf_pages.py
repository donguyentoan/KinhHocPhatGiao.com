#!/usr/bin/env python3
"""In ra số trang của một file PDF.

Cách dùng:
    python3 count_pdf_pages.py <đường dẫn PDF>

In ra số nguyên số trang (stdout). Nếu lỗi thì in ra stderr và trả về mã lỗi.
"""
import sys


def main() -> int:
    if len(sys.argv) != 2:
        print("Usage: count_pdf_pages.py <pdf>", file=sys.stderr)
        return 2

    pdf_path = sys.argv[1]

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
        print(document.page_count)
    finally:
        document.close()

    return 0


if __name__ == "__main__":
    sys.exit(main())
