<?php

namespace App\Services;

use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Symfony\Component\Process\Process;

/**
 * Render trang PDF thành ảnh JPEG bằng PyMuPDF (fitz).
 *
 * Mục đích: trình đọc kinh trước đây dùng pdf.js ở trình duyệt — mỗi trang
 * được rasterize thành canvas rồi chuyển sang base64 (hàng trăm KB base64 cho
 * mỗi trang, block main thread). Chuyển sang render ở server giúp:
 *   - Trình duyệt chỉ tải ảnh JPEG thông thường (cache được, HTTP/2 multiplex).
 *   - Không cần tải thư viện pdf.js (~350KB gzip).
 *   - Ảnh được cache lại nên lần đọc sau gần như tức thì.
 */
class ScripturePageRenderer
{
    /** Bảng cache ảnh trang đã render: <scripture_id>/<page>-<width>.jpg */
    public function cachePath(int $scriptureId, int $page, int $width): string
    {
        return storage_path("app/public/scripture-pages/{$scriptureId}/{$page}-{$width}.jpg");
    }

    public function cachedPath(int $scriptureId, int $page, int $width): ?string
    {
        $path = $this->cachePath($scriptureId, $page, $width);
        return is_file($path) ? $path : null;
    }

    /**
     * Trả về đường dẫn file JPEG đã render, hoặc null nếu không render được.
     */
    public function render(int $scriptureId, int $page, string $pdfAbsolutePath, int $width = 672, int $quality = 80): ?string
    {
        $target = $this->cachePath($scriptureId, $page, $width);

        if (is_file($target)) {
            return $target;
        }

        if (! is_file($pdfAbsolutePath)) {
            return null;
        }

        $directory = dirname($target);
        if (! is_dir($directory)) {
            @mkdir($directory, 0755, true);
        }

        // Render ra file tạm rồi đổi tên — tránh request song song đọc file dở dang.
        $temporary = $target.'.'.Str::random(8).'.tmp';

        $process = new Process([
            (string) $this->pythonBinary(),
            base_path('app/Support/scripts/render_pdf_page.py'),
            $pdfAbsolutePath,
            (string) $page,
            (string) $width,
            (string) $quality,
            $temporary,
        ], base_path(), null, null, 30);

        try {
            $process->run();
        } catch (\Throwable $e) {
            Log::warning('Render PDF page thất bại', [
                'scripture_id' => $scriptureId,
                'page' => $page,
                'error' => $e->getMessage(),
            ]);

            return null;
        }

        if (! $process->isSuccessful() || ! is_file($temporary)) {
            Log::warning('Render PDF page thất bại', [
                'scripture_id' => $scriptureId,
                'page' => $page,
                'exit_code' => $process->getExitCode(),
                'output' => Str::limit($process->getErrorOutput(), 500),
            ]);

            @unlink($temporary);

            return null;
        }

        @rename($temporary, $target);

        return $target;
    }

    private function pythonBinary(): string
    {
        $configured = env('PYTHON_BINARY');

        return is_string($configured) && $configured !== '' ? $configured : 'python3';
    }
}
