@props(['lectures'])

@if($lectures->isNotEmpty())
<section id="bai-giang" class="py-8 scroll-mt-24">
    <div class="flex flex-col sm:flex-row sm:items-end sm:justify-between gap-4 mb-6 sm:mb-10">
        <div class="flex items-center gap-3 sm:gap-4">
            <div class="w-2 h-7 sm:h-8 bg-[#5a7a5a] rounded-full shrink-0"></div>
            <div>
                <h3 class="site-section-title font-bold text-[#4a2c11]">Bài giảng</h3>
                <p class="text-sm text-[#8b5e34]/70 mt-1">Pháp học & pháp hành — nghe mỗi ngày để nuôi dưỡng trí tuệ</p>
            </div>
        </div>
        <a href="{{ route('lectures.index') }}" class="inline-flex items-center gap-2 text-sm font-bold text-[#5a7a5a] hover:text-[#3d5c3d] hover:underline shrink-0">
            Xem tất cả bài giảng <i class="fa-solid fa-arrow-right-long" aria-hidden="true"></i>
        </a>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5 sm:gap-8">
        @foreach($lectures as $lecture)
            @php
                $isPhapHanh = $lecture->category === 'phap_hanh';
                $accent = $isPhapHanh ? 'from-[#1a2e1a] via-[#2d4a2d] to-[#1a1512]' : 'from-[#1a1512] via-[#2d241c] to-[#1a2e1a]';
                $iconColor = $isPhapHanh ? 'text-[#5a7a5a]' : 'text-[#8b5e34]';
            @endphp
            <a href="{{ route('lectures.index') }}"
               {{ $attributes->merge(['class' => 'group flex flex-col rounded-3xl border border-[#e8e0d4] bg-white/80 overflow-hidden shadow-sm hover:shadow-lg hover:border-[' . ($isPhapHanh ? '#5a7a5a' : '#8b5e34') . ']/50 focus:outline-none focus-visible:ring-2 focus-visible:ring-[' . ($isPhapHanh ? '#5a7a5a' : '#8b5e34') . ']/40']) }}>

                {{-- Cover --}}
                <div class="aspect-[4/3] bg-gradient-to-br {{ $accent }} overflow-hidden relative">
                    {{-- Decorative waveform --}}
                    <div class="absolute inset-x-0 bottom-0 flex items-end justify-center gap-1 h-16 opacity-50 px-4">
                        @for($w = 0; $w < 18; $w++)
                            <span class="home-lecture-bar w-1 bg-white/70 rounded-full" style="height: {{ 20 + ($w % 5) * 14 }}%; animation-delay: {{ $w * 0.06 }}s"></span>
                        @endfor
                    </div>

                    {{-- Big icon --}}
                    <div class="absolute inset-0 flex items-center justify-center">
                        <div class="w-20 h-20 rounded-full bg-white/10 backdrop-blur-sm border border-white/20 flex items-center justify-center group-hover:scale-105 transition-transform">
                            <i class="fa-solid fa-headphones text-white text-3xl" aria-hidden="true"></i>
                        </div>
                    </div>

                    {{-- Badge category --}}
                    <span class="absolute top-3 left-3 text-[10px] font-bold uppercase tracking-wider {{ $isPhapHanh ? 'bg-[#5a7a5a]' : 'bg-[#8b5e34]' }} text-white px-2.5 py-1 rounded-full">
                        {{ $lecture->categoryLabel() }}
                    </span>

                    {{-- Duration --}}
                    @if($lecture->formattedDuration())
                        <span class="absolute top-3 right-3 inline-flex items-center gap-1 bg-black/65 backdrop-blur-sm text-white text-[10px] font-bold px-2 py-1 rounded-full tabular-nums">
                            <i class="fa-regular fa-clock text-[9px]" aria-hidden="true"></i> {{ $lecture->formattedDuration() }}
                        </span>
                    @endif

                    {{-- Play button overlay --}}
                    <div class="absolute inset-0 flex items-center justify-center bg-black/0 group-hover:bg-black/25 transition-colors">
                        <div class="w-12 h-12 rounded-full bg-white/90 flex items-center justify-center opacity-0 group-hover:opacity-100 transition-opacity shadow-lg">
                            <i class="fa-solid fa-play text-[#1a1512] text-base ml-0.5" aria-hidden="true"></i>
                        </div>
                    </div>
                </div>

                {{-- Body --}}
                <div class="p-5 flex flex-col flex-1">
                    <h3 class="font-bold text-[#1a1512] leading-snug line-clamp-2 group-hover:{{ $iconColor }} transition-colors">{{ $lecture->title }}</h3>
                    <p class="text-xs text-[#8b5e34]/70 mt-2 line-clamp-2 flex-1">
                        {{ $lecture->excerpt ?: 'Bài giảng của ' . ($lecture->speaker ?: 'Thiền sư Nguyên Tuệ') }}
                    </p>
                    <div class="flex flex-wrap gap-2 mt-4 text-[10px] font-semibold text-[#8b5e34]/80">
                        <span class="inline-flex items-center gap-1 bg-[#faf6f0] px-2 py-1 rounded-full">
                            <i class="fa-solid fa-user {{ $iconColor }}" aria-hidden="true"></i>
                            {{ $lecture->speaker ?: 'Thiền sư Nguyên Tuệ' }}
                        </span>
                        @if($lecture->formattedDuration())
                            <span class="inline-flex items-center gap-1 bg-[#faf6f0] px-2 py-1 rounded-full">
                                <i class="fa-regular fa-clock {{ $iconColor }}" aria-hidden="true"></i> {{ $lecture->formattedDuration() }}
                            </span>
                        @endif
                    </div>
                    <span class="mt-4 text-xs font-bold {{ $iconColor }}">Nghe bài giảng →</span>
                </div>
            </a>
        @endforeach
    </div>
</section>

@once
@push('head')
<style>
    .home-lecture-bar { transform-origin: bottom; animation: home-lecture-wave 1.2s ease-in-out infinite; }
    @keyframes home-lecture-wave { 0%, 100% { transform: scaleY(0.4); } 50% { transform: scaleY(1); } }
</style>
@endpush
@endonce
@endif
