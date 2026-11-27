<?php

namespace App\Livewire;

use App\Models\DailyWish;
use App\Models\Post;
use App\Models\Scripture;
use App\Models\ScriptureCategory;
use App\Models\Utility;
use App\Models\DharmaLecture;
use App\Models\VegetarianRecipe;
use App\Support\LunarCalendar;
use App\Support\PracticeTracker;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('components.layouts.home')]
class HomePage extends Component
{
    public int $visibleScriptures = 8;
    public int $scripturesPerLoad = 8;

    public bool $showIntroModal = false;

    public string $introDharmaName = '';

    /**
     * Dữ liệu ngày tháng Âm lịch, render sẵn từ server.
     *
     * Trước đây phần này chạy bằng calendar-converter.js (69KB) load blocking ở cuối body,
     * làm chậm hiển thị. Nay tính trực tiếp bằng App\Support\LunarCalendar.
     *
     * @var array<string, string>
     */
    public array $calendar = [];

    public function mount(): void
    {
        $tracker = app(PracticeTracker::class);
        $profile = $tracker->currentProfile();
        $this->showIntroModal = $tracker->needsIntroPopup($profile);
        $this->calendar = LunarCalendar::forDisplay();
    }

    public function saveIntro(): void
    {
        $validated = $this->validate([
            'introDharmaName' => ['nullable', 'string', 'max:100'],
        ]);

        $tracker = app(PracticeTracker::class);
        $profile = $tracker->completeIntro($validated['introDharmaName'] ?? null, false);
        $tracker->logActivity('intro_saved', null, ['dharma_name' => $profile->dharma_name]);

        $this->showIntroModal = false;
    }

    public function skipIntro(): void
    {
        $tracker = app(PracticeTracker::class);
        $profile = $tracker->completeIntro(null, true);
        $tracker->logActivity('intro_saved', null, ['dharma_name' => $profile->dharma_name, 'skipped' => true]);

        $this->showIntroModal = false;
    }

    public function loadMoreScriptures(): void
    {
        $this->visibleScriptures += $this->scripturesPerLoad;
    }

    public function render()
    {
        $popularScriptures = Scripture::query()
            ->with('category')
            ->latest()
            ->take($this->visibleScriptures)
            ->get();

        // Tận dụng collection: tránh query COUNT thừa
        $hasMoreScriptures = $popularScriptures->count() >= $this->visibleScriptures;

        $dailyWishes = DailyWish::query()->active()->ordered()->get();

        // Lấy 4 bài giảng mới nhất để hiển thị trên trang chủ (dạng card như món chay)
        $featuredLectures = DharmaLecture::query()
            ->published()
            ->ordered()
            ->take(4)
            ->get();

        return view('livewire.home-page', [
            'utilities' => Utility::query()->where('is_active', true)->orderBy('sort_order')->get(),
            // Gộp danh mục trùng tên, giữ bản có nhiều bài nhất
            'categories' => ScriptureCategory::query()->withCount('scriptures')->get()
                ->sortByDesc('scriptures_count')
                ->unique('name')
                ->sortBy('id')
                ->values(),
            'popularScriptures' => $popularScriptures,
            'hasMoreScriptures' => $hasMoreScriptures,
            'popularPosts' => Post::query()
                ->whereNotNull('published_at')
                ->where('published_at', '<=', now())
                ->latest('published_at')
                ->take(7)
                ->get(),
            'dailyWishes' => $dailyWishes,
            'featuredRecipes' => VegetarianRecipe::query()->published()->ordered()->take(4)->get(),
            'featuredLectures' => $featuredLectures,
        ]);
    }
}
