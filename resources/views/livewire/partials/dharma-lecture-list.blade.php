@php
    $isBrown = ($accent ?? 'brown') === 'brown';
    $iconBg = $isBrown ? 'bg-[#f5ebe0] border-[#dcc8b0] text-[#8b5e34]' : 'bg-[#e8f5e9] border-[#c8e6c9] text-[#5a7a5a]';
    $titleColor = $isBrown ? 'text-[#8b5e34]' : 'text-[#5a7a5a]';
@endphp

<section aria-labelledby="lecture-section-{{ $category }}">
    <div class="flex items-center gap-3 mb-4 px-1">
        <span class="flex h-9 w-9 items-center justify-center rounded-xl border {{ $iconBg }}">
            <i class="fa-solid {{ $isBrown ? 'fa-book-open' : 'fa-spa' }} text-sm" aria-hidden="true"></i>
        </span>
        <div>
            <h2 id="lecture-section-{{ $category }}" class="font-serif text-lg font-bold {{ $titleColor }}">{{ $heading }}</h2>
            <p class="text-xs text-[#8a7d72]">{{ $subheading }}</p>
        </div>
    </div>
    <ul class="rounded-2xl border border-[#e8e0d4] bg-white overflow-hidden divide-y divide-[#efe8dc] shadow-sm">
        @forelse($lectures as $lecture)
            <li>
                @include('livewire.partials.dharma-lecture-item', ['lecture' => $lecture, 'category' => $category])
            </li>
        @empty
            <li class="px-4 py-8 text-center text-sm text-[#8a7d72] italic">Chưa có bài giảng.</li>
        @endforelse
    </ul>
</section>
