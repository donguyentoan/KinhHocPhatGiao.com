@props(['categories'])

@php
    $categoryThemes = [
        'Hệ Thống Kinh' => [
            'accent' => '#8b5e34',
            'accentSoft' => 'bg-[#8b5e34]/10 text-[#8b5e34]',
            'iconGradient' => 'from-[#faf6f0] to-[#ebe0cf]',
            'icon' => 'fa-solid fa-book-open',
            'label' => 'bài',
        ],
        'Kinh Địa Tạng' => [
            'accent' => '#9b4d4d',
            'accentSoft' => 'bg-red-50 text-red-800',
            'iconGradient' => 'from-red-50 to-[#f5ebe8]',
            'icon' => 'fa-solid fa-gopuram',
            'label' => 'bài',
        ],
        'Mật Chú' => [
            'accent' => '#6b4c8a',
            'accentSoft' => 'bg-purple-50 text-purple-800',
            'iconGradient' => 'from-purple-50 to-[#f3edf8]',
            'icon' => 'fa-solid fa-scroll',
            'label' => 'chú',
        ],
        'Tụng Hằng Ngày' => [
            'accent' => '#3d6b8c',
            'accentSoft' => 'bg-sky-50 text-sky-900',
            'iconGradient' => 'from-sky-50 to-[#e8f2f8]',
            'icon' => 'fa-solid fa-sun',
            'label' => 'bài',
        ],
        'Văn Sám Hối' => [
            'accent' => '#3d6b52',
            'accentSoft' => 'bg-emerald-50 text-emerald-900',
            'iconGradient' => 'from-emerald-50 to-[#e8f5ef]',
            'icon' => 'fa-solid fa-hands-praying',
            'label' => 'bài',
        ],
        'Sách Phật Giáo' => [
            'accent' => '#a67c35',
            'accentSoft' => 'bg-amber-50 text-amber-900',
            'iconGradient' => 'from-amber-50 to-[#f8f0e4]',
            'icon' => 'fa-solid fa-book',
            'label' => 'bài',
        ],
    ];
    $fallbackThemes = [
        ['accent' => '#8b5e34', 'accentSoft' => 'bg-[#8b5e34]/10 text-[#8b5e34]', 'iconGradient' => 'from-[#faf6f0] to-[#ebe0cf]', 'icon' => 'fa-solid fa-book-open', 'label' => 'bài'],
        ['accent' => '#3d6b8c', 'accentSoft' => 'bg-sky-50 text-sky-900', 'iconGradient' => 'from-sky-50 to-[#e8f2f8]', 'icon' => 'fa-solid fa-book-bookmark', 'label' => 'bài'],
        ['accent' => '#3d6b52', 'accentSoft' => 'bg-emerald-50 text-emerald-900', 'iconGradient' => 'from-emerald-50 to-[#e8f5ef]', 'icon' => 'fa-solid fa-leaf', 'label' => 'bài'],
    ];
@endphp

<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4 sm:gap-5">
    @foreach($categories as $index => $category)
        @php
            $theme = $categoryThemes[$category->name] ?? $fallbackThemes[$index % count($fallbackThemes)];
            $count = (int) $category->scriptures_count;
            $countLabel = $count.' '.$theme['label'].($count !== 1 ? '' : '');
            $href = route('tools.show', ['slug' => 'doc-kinh', 'category' => $category->id]).'#danh-sach-kinh';
        @endphp

        <a
            href="{{ $href }}"
            class="scripture-library-card site-card group relative flex flex-col gap-4 overflow-hidden rounded-3xl border border-[#e8e0d4] p-5 sm:p-6 min-h-[10.5rem] shadow-sm focus:outline-none focus-visible:ring-2 focus-visible:ring-[#8b5e34]/35 no-underline text-inherit"
            style="--card-accent: {{ $theme['accent'] }}; background: linear-gradient(135deg, #ffffff 50%, color-mix(in srgb, {{ $theme['accent'] }} 12%, #ffffff) 100%)"
        >
            {{-- Vạch màu theo chủ đề ở đầu thẻ --}}
            <span class="absolute inset-x-0 top-0 h-1" style="background: var(--card-accent)" aria-hidden="true"></span>

            <div class="flex items-center justify-between gap-3">
                <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-2xl border border-[#e8e0d4]/80 bg-gradient-to-br {{ $theme['iconGradient'] }} will-change-transform">
                    <i class="{{ $theme['icon'] }} text-xl" style="color: var(--card-accent)" aria-hidden="true"></i>
                </div>
                <span class="inline-flex items-center rounded-full px-3 py-1 text-xs font-bold tabular-nums {{ $theme['accentSoft'] }}">
                    @if($count > 0)
                        {{ $count }} {{ $theme['label'] }}
                    @else
                        <span class="text-[#9a8b7d] font-semibold">Sắp có</span>
                    @endif
                </span>
            </div>

            <div class="min-w-0 flex-1">
                <h4 class="font-serif text-lg sm:text-xl font-bold leading-snug text-[#1a1512] group-hover:text-[#4a2c11] transition-colors">
                    {{ $category->name }}
                </h4>
                <p class="mt-1 line-clamp-2 text-sm leading-relaxed {{ filled($category->description) ? 'text-[#6b5346]/85' : 'text-[#9a8b7d] italic' }}">
                    {{ filled($category->description) ? $category->description : 'Khám phá bộ sưu tập kinh điển' }}
                </p>
            </div>

            <span class="inline-flex items-center gap-2 text-sm font-semibold" style="color: var(--card-accent)">
                <span>{{ $count > 0 ? 'Xem danh sách' : 'Mở thư mục' }}</span>
                <i class="fa-solid fa-arrow-right text-xs transition-transform duration-300 group-hover:translate-x-1" aria-hidden="true"></i>
            </span>
        </a>
    @endforeach
</div>
