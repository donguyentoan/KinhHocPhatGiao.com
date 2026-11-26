<?php

namespace Tests\Feature;

use App\Models\Scripture;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Kiểm tra trang đọc kinh sau khi tối ưu tốc độ:
 *  - Không còn nạp thư viện legacy (jQuery / Booklet / pdf.js / Tailwind CDN).
 *  - Dùng Tailwind pre-compile qua @vite.
 *  - Route ảnh trang PDF trả về JPEG và cache đúng.
 */
class ScriptureReaderTest extends TestCase
{
    use RefreshDatabase;

    private function createTextScripture(array $attributes = []): Scripture
    {
        return Scripture::create(array_merge([
            'title' => 'Kinh Thử Nghiệm',
            'summary' => 'Tóm tắt kinh thử nghiệm',
            'content_text' => "Bát Nhã ba la\nQuán vô sắc tướng.",
            'reader_mode' => 'content',
        ], $attributes));
    }

    public function test_reader_page_does_not_load_legacy_javascript_libraries(): void
    {
        $scripture = $this->createTextScripture();

        $response = $this->get(route('scriptures.read', $scripture));

        $response->assertOk();

        $body = $response->getContent();

        $this->assertStringNotContainsString('jquery', strtolower($body), 'Không nên nạp jQuery.');
        $this->assertStringNotContainsString('booklet', strtolower($body), 'Không nên nạp jQuery Booklet.');
        $this->assertStringNotContainsString('pdfjsLib', $body, 'Không nên nạp pdf.js.');
        $this->assertStringNotContainsString('cdn.tailwindcss.com', $body, 'Không nên nạp Tailwind CDN runtime.');
    }

    public function test_reader_page_uses_precompiled_tailwind_asset(): void
    {
        $scripture = $this->createTextScripture();

        $response = $this->get(route('scriptures.read', $scripture));

        $response->assertOk();

        $body = $response->getContent();

        $this->assertStringContainsString('/build/assets/app-', $body, 'Phải dùng Tailwind đã pre-compile.');
    }

    public function test_reader_page_renders_text_pages(): void
    {
        $scripture = $this->createTextScripture();

        $response = $this->get(route('scriptures.read', $scripture));

        $response->assertOk();
        $response->assertSee('Kinh Thử Nghiệm');
        $this->assertStringContainsString('reader_pages', $response->getContent());
    }

    public function test_pdf_page_route_returns_404_for_non_pdf_scripture(): void
    {
        $scripture = $this->createTextScripture();

        $this->get(route('scriptures.page', ['scripture' => $scripture->id, 'page' => 1]))
            ->assertNotFound();
    }

    public function test_pdf_page_route_returns_404_when_pdf_file_is_missing(): void
    {
        $scripture = $this->createTextScripture([
            'content_file_path' => 'scripture-files/khong-ton-tai.pdf',
            'reader_mode' => 'pdf',
        ]);

        // File PDF không tồn tại nên không render được -> 404 chứ không phải 500.
        $this->get(route('scriptures.page', ['scripture' => $scripture->id, 'page' => 1]))
            ->assertNotFound();
    }

    public function test_page_renderer_returns_cached_file_when_it_exists(): void
    {
        $renderer = app(\App\Services\ScripturePageRenderer::class);

        $scriptureId = 12345;
        $page = 7;
        $width = 672;

        $path = $renderer->cachePath($scriptureId, $page, $width);
        @mkdir(dirname($path), 0755, true);
        file_put_contents($path, 'fake-jpeg');

        $this->assertSame($path, $renderer->cachedPath($scriptureId, $page, $width));

        @unlink($path);
    }
}
