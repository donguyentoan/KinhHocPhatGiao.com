<?php

namespace App\Services;

use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Symfony\Component\Process\Process;

/**
 * Đếm số trang của file PDF bằng PyMuPDF (fitz).
 *
 * Kết quả được cache trên disk vì đọc header PDF tốn thời gian I/O và
 * số trang của một file là hằng số.
 */
class ScripturePdfPageCounter
{
    public function cachePath(string $pdfAbsolutePath): string
    {
        return storage_path('app/public/scripture-pages/.meta/'.md5($pdfAbsolutePath).'.json');
    }

    public function count(string $pdfAbsolutePath): ?int
    {
        if (! is_file($pdfAbsolutePath)) {
            return null;
        }

        $cacheFile = $this->cachePath($pdfAbsolutePath);
        if (is_file($cacheFile)) {
            $decoded = json_decode((string) file_get_contents($cacheFile), true);
            if (is_array($decoded) && isset($decoded['pages'])) {
                return (int) $decoded['pages'];
            }
        }

        $process = new Process([
            $this->pythonBinary(),
            base_path('app/Support/scripts/count_pdf_pages.py'),
            $pdfAbsolutePath,
        ], base_path(), null, null, 30);

        try {
            $process->run();
        } catch (\Throwable $e) {
            Log::warning('Đếm trang PDF thất bại', ['error' => $e->getMessage()]);

            return null;
        }

        if (! $process->isSuccessful()) {
            Log::warning('Đếm trang PDF thất bại', [
                'exit_code' => $process->getExitCode(),
                'output' => Str::limit($process->getErrorOutput(), 500),
            ]);

            return null;
        }

        $pages = trim($process->getOutput());
        if ($pages === '' || ! ctype_digit($pages)) {
            return null;
        }

        $pageCount = (int) $pages;

        $directory = dirname($cacheFile);
        if (! is_dir($directory)) {
            @mkdir($directory, 0755, true);
        }
        @file_put_contents($cacheFile, json_encode(['pages' => $pageCount]));

        return $pageCount;
    }

    private function pythonBinary(): string
    {
        $configured = env('PYTHON_BINARY');

        return is_string($configured) && $configured !== '' ? $configured : 'python3';
    }
}
