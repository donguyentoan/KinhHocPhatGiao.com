<?php

namespace App\Console\Commands;

use App\Models\Scripture;
use App\Services\ScripturePageRenderer;
use App\Services\ScripturePdfPageCounter;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

/**
 * Render sẵn ảnh trang PDF để lần đọc đầu tiên nhanh hơn.
 *
 * Trang PDF được render ở server (PyMuPDF) thay vì rasterize bằng pdf.js trong
 * trình duyệt. Nếu không pre-render thì lần mở đầu tiên phải chờ ~0.6s cho
 * mỗi trang; sau khi pre-render, ảnh được cache và trình duyệt tải tức thì.
 */
class PreRenderScripturePagesCommand extends Command
{
    protected $signature = 'scriptures:prerender-pages
                            {--limit=0 : Số bài kinh tối đa xử lý (0 = không giới hạn)}
                            {--pages=0 : Số trang đầu tối đa mỗi bài (0 = tất cả)}
                            {--width=672 : Chiều rộng ảnh (px)}
                            {--scripture= : ID của một bài kinh cụ thể}';

    protected $description = 'Render sẵn ảnh trang PDF của kinh để tăng tốc trang đọc kinh';

    public function handle(ScripturePageRenderer $renderer, ScripturePdfPageCounter $counter): int
    {
        $width = max(320, min((int) $this->option('width'), 1600));
        $pageLimit = max(0, (int) $this->option('pages'));
        $scriptureLimit = max(0, (int) $this->option('limit'));
        $onlyId = $this->option('scripture');

        $query = Scripture::query()
            ->whereNotNull('content_file_path')
            ->where('content_file_path', 'like', '%.pdf')
            ->orderBy('id');

        if ($onlyId !== null && $onlyId !== '') {
            $query->whereKey((int) $onlyId);
        }

        $scriptures = $query->get(['id', 'title', 'content_file_path']);

        if ($scriptures->isEmpty()) {
            $this->info('Không tìm thấy bài kinh nào có file PDF.');

            return self::SUCCESS;
        }

        $this->info(sprintf('Bắt đầu render %d bài kinh (chiều rộng %dpx).', $scriptures->count(), $width));

        $bar = $this->output->createProgressBar($scriptures->count());
        $bar->start();

        $renderedPages = 0;
        $failedPages = 0;
        $processed = 0;

        foreach ($scriptures as $scripture) {
            if ($scriptureLimit > 0 && $processed >= $scriptureLimit) {
                break;
            }
            $processed++;

            $pdfPath = $this->resolvePdfPath((string) $scripture->content_file_path);
            if ($pdfPath === null) {
                $bar->advance();

                continue;
            }

            $totalPages = $counter->count($pdfPath);
            if ($totalPages === null) {
                $bar->advance();

                continue;
            }

            $pagesToRender = $pageLimit > 0 ? min($pageLimit, $totalPages) : $totalPages;

            for ($page = 1; $page <= $pagesToRender; $page++) {
                $cached = $renderer->cachedPath($scripture->id, $page, $width);
                if ($cached !== null) {
                    continue;
                }

                $result = $renderer->render($scripture->id, $page, $pdfPath, $width);
                if ($result === null) {
                    $failedPages++;
                } else {
                    $renderedPages++;
                }
            }

            $bar->advance();
        }

        $bar->finish();
        $this->newLine(2);

        $this->info(sprintf('Đã render %d trang mới.', $renderedPages));
        if ($failedPages > 0) {
            $this->warn(sprintf('%d trang không render được (thiếu PyMuPDF hoặc file hỏng).', $failedPages));
        }

        return self::SUCCESS;
    }

    private function resolvePdfPath(string $relativePath): ?string
    {
        $normalized = ltrim($relativePath, '/');

        $candidates = [
            storage_path('app/public/'.$normalized),
            storage_path('app/'.$normalized),
        ];

        if (Str::startsWith($normalized, 'public/')) {
            $candidates[] = storage_path('app/'.substr($normalized, strlen('public/')));
        }

        foreach ($candidates as $candidate) {
            if (is_file($candidate)) {
                return $candidate;
            }
        }

        Log::warning('Không tìm thấy file PDF của kinh', ['relative_path' => $relativePath]);

        return null;
    }
}
