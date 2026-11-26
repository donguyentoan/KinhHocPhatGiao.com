@php
    $isBrown = ($category ?? 'phap_hoc') === 'phap_hoc';
    $iconClass = $isBrown ? 'text-[#8b5e34]' : 'text-[#5a7a5a]';
    $hoverClass = $isBrown ? 'hover:bg-[#faf6f0]' : 'hover:bg-[#f4faf4]';
    $activeBorder = $isBrown ? 'lecture-item--active:border-[#c9a77c]' : 'lecture-item--active:border-[#a5d6a7]';
    $audioUrl = $lecture->resolvedAudioUrl();
    $meta = $lecture->categoryLabel();
    if ($lecture->formattedDuration()) {
        $meta .= ' · ' . $lecture->formattedDuration();
    }
@endphp

<button
    type="button"
    class="lecture-item w-full flex items-start gap-3 sm:gap-4 text-left px-4 py-4 sm:py-5 {{ $hoverClass }} transition-colors border-2 border-transparent rounded-xl focus:outline-none focus-visible:ring-2 focus-visible:ring-[#8b5e34]/30"
    data-audio="{{ $audioUrl ?? '' }}"
    data-title="{{ $lecture->title }}"
    data-meta="{{ $meta }}"
    aria-pressed="false"
>
    <span class="flex h-10 w-10 sm:h-11 sm:w-11 shrink-0 items-center justify-center rounded-xl {{ $isBrown ? 'bg-[#f5ebe0] border border-[#dcc8b0]' : 'bg-[#e8f5e9] border border-[#c8e6c9]' }} {{ $iconClass }}" aria-hidden="true">
        @if($audioUrl)
            <i class="fa-solid fa-circle-play text-base sm:text-lg"></i>
        @else
            <i class="fa-solid fa-hourglass-half text-sm opacity-60"></i>
        @endif
    </span>
    <span class="min-w-0 flex-1">
        <span class="block font-semibold text-[#1a1512] text-sm sm:text-[0.9375rem] leading-snug underline decoration-[#c9a77c]/40 underline-offset-2">{{ $lecture->title }}</span>
        @if($lecture->excerpt)
            <span class="block text-xs text-[#8a7d72] mt-1 line-clamp-2">{{ $lecture->excerpt }}</span>
        @elseif(!$audioUrl)
            <span class="block text-xs text-[#c9a77c] mt-1 italic">Đang cập nhật file audio</span>
        @endif
    </span>
    @if($lecture->formattedDuration())
        <span class="text-xs tabular-nums text-[#8a7d72] shrink-0 pt-0.5">{{ $lecture->formattedDuration() }}</span>
    @endif
</button>
