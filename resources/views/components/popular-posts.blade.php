@props(['posts'])

@php
    $featured = $posts->first();
    $rest = $posts->slice(1)->values();
@endphp

@if($featured)
    <div class="grid grid-cols-1 lg:grid-cols-5 gap-6 lg:gap-8">
        {{-- Bài nổi bật nhất --}}
        @php $featuredImg = $featured->resolvedImageUrl(); @endphp
        <a href="{{ route('posts.show', $featured) }}" class="lg:col-span-3 group relative block overflow-hidden rounded-3xl bg-[#2d241c] shadow-lg min-h-[280px] sm:min-h-[360px] lg:min-h-full focus:outline-none focus-visible:ring-2 focus-visible:ring-[#8b5e34]/50">
            @if(filled($featuredImg))
                <img src="{{ $featuredImg }}" alt="" class="absolute inset-0 h-full w-full object-cover will-change-transform" loading="lazy" decoding="async">
            @else
                <div class="absolute inset-0 flex items-center justify-center bg-gradient-to-br from-[#3d2914] via-[#6f4a2b] to-[#8b5e34] text-white/30" aria-hidden="true">
                    <i class="fa-regular fa-image text-6xl"></i>
                </div>
            @endif
            <div class="absolute inset-0 bg-gradient-to-t from-black/85 via-black/35 to-transparent" aria-hidden="true"></div>
            <div class="absolute inset-x-0 bottom-0 p-5 sm:p-7">
                <span class="inline-flex items-center gap-1.5 rounded-full bg-[#8b5e34] px-3 py-1 text-[11px] font-bold uppercase tracking-wide text-white">
                    <i class="fa-solid fa-fire text-[10px]" aria-hidden="true"></i> Đọc nhiều nhất
                </span>
                <h4 class="mt-3 text-xl sm:text-2xl font-bold leading-snug text-white line-clamp-3 group-hover:underline decoration-white/60 underline-offset-4">{{ $featured->title }}</h4>
                <p class="mt-2 text-sm text-white/80 line-clamp-2">{{ $featured->teaser() }}</p>
                <span class="mt-4 inline-flex items-center gap-2 text-sm font-semibold text-white">
                    Đọc bài <i class="fa-solid fa-arrow-right-long text-xs transition-transform group-hover:translate-x-1" aria-hidden="true"></i>
                </span>
            </div>
        </a>

        {{-- Danh sách xếp hạng --}}
        @if($rest->isNotEmpty())
            <ol class="lg:col-span-2 flex flex-col gap-3">
                @foreach($rest as $index => $post)
                    @php $img = $post->resolvedImageUrl(); @endphp
                    <li>
                        <a href="{{ route('posts.show', $post) }}" class="group flex items-center gap-3 sm:gap-4 rounded-2xl border border-[#e8e0d4] bg-white/70 p-2.5 sm:p-3 hover:border-[#8b5e34]/40 hover:bg-white hover:shadow-md focus:outline-none focus-visible:ring-2 focus-visible:ring-[#8b5e34]/50">
                            <span class="w-7 shrink-0 text-center font-serif text-2xl font-bold text-[#8b5e34]/40 group-hover:text-[#8b5e34] transition-colors tabular-nums" aria-hidden="true">{{ $index + 2 }}</span>
                            <div class="h-16 w-16 sm:h-20 sm:w-20 shrink-0 overflow-hidden rounded-xl border border-[#e5dec9] bg-[#faf6f0]">
                                @if(filled($img))
                    <img src="{{ $img }}" alt="" class="h-full w-full object-cover will-change-transform" loading="lazy" decoding="async">
                                @else
                                    <div class="flex h-full w-full items-center justify-center text-[#c9a77c]" aria-hidden="true">
                                        <i class="fa-regular fa-image text-xl"></i>
                                    </div>
                                @endif
                            </div>
                            <div class="min-w-0 flex-1">
                                <h4 class="text-sm sm:text-[15px] font-bold leading-snug text-[#1a1512] line-clamp-2 group-hover:text-[#8b5e34] transition-colors">{{ $post->title }}</h4>
                                <p class="mt-1 hidden sm:block text-xs text-[#8b5e34]/60 line-clamp-1">{{ $post->teaser() }}</p>
                            </div>
                        </a>
                    </li>
                @endforeach
            </ol>
        @endif
    </div>
@endif
