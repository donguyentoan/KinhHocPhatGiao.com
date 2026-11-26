@props(['scriptures'])

<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5 sm:gap-8">
    @foreach($scriptures as $scripture)
        <div class="site-card group flex flex-col bg-white rounded-3xl overflow-hidden shadow-sm border border-[#e5dec9]/60">
            <div class="relative aspect-video overflow-hidden bg-[#f5f0e8]">
                @php($thumb = $scripture->resolvedImageUrl())
                @if(filled($thumb))
                    <img src="{{ $thumb }}" alt="{{ $scripture->title }}" class="w-full h-full object-cover will-change-transform" loading="lazy" decoding="async">
                    <div class="pointer-events-none absolute inset-x-0 bottom-0 h-1/2 bg-gradient-to-t from-black/45 to-transparent" aria-hidden="true"></div>
                @else
                    <div class="flex h-full w-full items-center justify-center text-[#8b5e34]/35">
                        <i class="fa-solid fa-book-open text-4xl" aria-hidden="true"></i>
                    </div>
                @endif
            </div>
            <div class="flex flex-1 flex-col p-4 sm:p-6">
                <h5 class="font-bold font-serif text-base sm:text-lg leading-snug mb-3 line-clamp-2 min-h-[2.75rem] sm:min-h-[3.5rem]">{{ $scripture->title }}</h5>
                <div class="flex items-center gap-1.5 text-xs text-[#8b5e34]/70 mb-5">
                    <i class="fa-solid fa-hands-praying" aria-hidden="true"></i>
                    <span>{{ number_format($scripture->chant_count) }} lượt tụng</span>
                </div>
                <a href="{{ route('scriptures.read', $scripture) }}" class="mt-auto inline-flex items-center justify-center gap-2 w-full py-3 bg-[#8b5e34] text-white rounded-2xl font-bold text-sm shadow-sm hover:bg-[#6f4a2b] transition-colors">
                    Bắt đầu tụng <i class="fa-solid fa-arrow-right text-xs transition-transform group-hover:translate-x-0.5" aria-hidden="true"></i>
                </a>
            </div>
        </div>
    @endforeach
</div>
