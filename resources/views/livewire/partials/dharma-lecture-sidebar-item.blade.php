@php
    $isBrown = ($category ?? 'phap_hoc') === 'phap_hoc';
    $audioUrl = $lecture->resolvedAudioUrl();
    $meta = $lecture->categoryLabel();
    if ($lecture->speaker) {
        $meta = $lecture->speaker . ' · ' . $meta;
    }
    $duration = $lecture->formattedDuration();
    $thumbGradient = $isBrown
        ? 'from-[#3d2914] via-[#6f4a2b] to-[#8b5e34]'
        : 'from-[#2d4a2d] via-[#4a6b4a] to-[#5a7a5a]';
    $badgeClass = $isBrown ? 'bg-[#f5ebe0] text-[#6f4a2b]' : 'bg-[#e8f5e9] text-[#3d5c3d]';
@endphp

<button
    type="button"
    class="lecture-item lecture-card group snap-start shrink-0 w-[220px] sm:w-[250px] flex flex-col text-left bg-white rounded-xl border border-[#e5e5e5] overflow-hidden shadow-sm hover:shadow-md hover:-translate-y-0.5 transition-all focus:outline-none focus-visible:ring-2 focus-visible:ring-[#0066DC]/40"
    data-audio="{{ $audioUrl ?? '' }}"
    data-title="{{ $lecture->title }}"
    data-meta="{{ $meta }}"
    data-category="{{ $lecture->categoryLabel() }}"
    data-duration="{{ $duration ?? '' }}"
    data-excerpt="{{ $lecture->excerpt ?? '' }}"
    aria-pressed="false"
>
    <span class="relative block w-full aspect-video bg-[#1a1a1a]">
        <span class="absolute inset-0 bg-gradient-to-br {{ $thumbGradient }} opacity-90"></span>
        <span class="absolute inset-0 flex items-center justify-center">
            <i class="fa-solid fa-headphones text-white/90 text-3xl drop-shadow" aria-hidden="true"></i>
        </span>
        @if($duration)
            <span class="absolute bottom-2 right-2 bg-black/80 text-white text-[10px] font-bold px-1.5 py-0.5 rounded tabular-nums">{{ $duration }}</span>
        @endif
        <span class="lecture-item-play-overlay absolute inset-0 flex items-center justify-center bg-black/40 opacity-0 group-hover:opacity-100 transition-opacity">
            <span class="flex h-11 w-11 items-center justify-center rounded-full bg-[#0066DC] text-white shadow-lg">
                <i class="fa-solid fa-play text-sm ml-0.5" aria-hidden="true"></i>
            </span>
        </span>
    </span>
    <span class="flex flex-1 flex-col p-3">
        <span class="lecture-item-title block font-semibold text-[#0f0f0f] text-sm leading-snug line-clamp-2 min-h-[2.5rem] group-hover:text-[#0066DC] transition-colors">{{ $lecture->title }}</span>
        <span class="mt-2 flex items-center gap-2">
            <span class="px-2 py-0.5 rounded text-[10px] font-bold uppercase {{ $badgeClass }}">{{ $lecture->categoryLabel() }}</span>
            @if(!$audioUrl)
                <span class="text-[10px] text-amber-600 font-medium">Chưa có audio</span>
            @endif
        </span>
        @if($lecture->speaker)
            <span class="block text-xs text-[#606060] mt-1.5 truncate">{{ $lecture->speaker }}</span>
        @endif
    </span>
</button>
