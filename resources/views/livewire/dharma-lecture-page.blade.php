@push('head')
    <style>
        .dm-player-seek::-webkit-slider-thumb { -webkit-appearance: none; width: 14px; height: 14px; border-radius: 50%; background: #0066DC; cursor: pointer; box-shadow: 0 0 0 2px #fff; }
        .dm-player-seek::-moz-range-thumb { width: 14px; height: 14px; border-radius: 50%; background: #0066DC; cursor: pointer; border: 2px solid #fff; }
        .lecture-item.is-active { background: #e8f0fe; border-color: #0066DC; box-shadow: 0 0 0 2px rgba(0,102,220,0.25); }
        .lecture-slider-track { scrollbar-width: thin; }
        .lecture-item.is-active .lecture-item-title { color: #0066DC; }
    </style>
@endpush

<div class="min-h-screen bg-[#f7f7f7] text-[#0f0f0f]">
    <div class="max-w-[1280px] mx-auto px-3 sm:px-4 py-4 sm:py-6">
        <nav class="mb-4" aria-label="Điều hướng">
            <a href="{{ route('home') }}" class="inline-flex items-center gap-2 text-sm font-medium text-[#606060] hover:text-[#0f0f0f] transition-colors">
                <i class="fa-solid fa-arrow-left-long text-xs" aria-hidden="true"></i>
                Trang chủ
            </a>
        </nav>

        @if($phapHoc->isEmpty() && $phapHanh->isEmpty())
            <div class="text-center py-20 rounded-xl bg-white border border-[#e5e5e5]">
                <i class="fa-solid fa-headphones text-4xl text-[#909090] mb-4" aria-hidden="true"></i>
                <p class="text-[#606060]">Đang cập nhật bài giảng. Vui lòng quay lại sau.</p>
            </div>
        @else
            <div class="flex flex-col gap-8">
                {{-- Player + meta --}}
                <div class="w-full min-w-0 max-w-4xl mx-auto">
                    {{-- Dailymotion-style player --}}
                    <div id="dm-player-wrap" class="relative w-full aspect-video bg-[#0f0f0f] rounded-xl overflow-hidden shadow-lg group" aria-live="polite">
                        {{-- Visual stage --}}
                        <div id="dm-player-stage" class="absolute inset-0 flex flex-col items-center justify-center cursor-pointer select-none">
                            <div id="dm-player-art" class="absolute inset-0 bg-gradient-to-br from-[#1a1512] via-[#2d241c] to-[#1a2e1a] transition-all duration-500"></div>
                            <div class="absolute inset-0 opacity-30" style="background-image: radial-gradient(circle at 30% 40%, rgba(0,102,220,0.25) 0%, transparent 50%), radial-gradient(circle at 70% 60%, rgba(139,94,52,0.2) 0%, transparent 45%);"></div>

                            {{-- Waveform bars (decorative) --}}
                            <div id="dm-waveform" class="relative flex items-end justify-center gap-1 h-16 mb-6 opacity-40">
                                @for($w = 0; $w < 24; $w++)
                                    <span class="dm-bar w-1 bg-white/60 rounded-full" style="height: {{ 20 + ($w % 5) * 12 }}%; animation-delay: {{ $w * 0.05 }}s"></span>
                                @endfor
                            </div>

                            <button type="button" id="dm-big-play" disabled class="relative z-10 flex h-16 w-16 sm:h-[72px] sm:w-[72px] items-center justify-center rounded-full bg-[#0066DC] text-white shadow-xl hover:bg-[#0052b3] disabled:opacity-30 disabled:cursor-not-allowed" aria-label="Phát">
                                <i id="dm-big-play-icon" class="fa-solid fa-play text-2xl ml-1" aria-hidden="true"></i>
                            </button>

                            <p id="dm-player-placeholder" class="relative z-10 mt-4 text-sm text-white/50 px-6 text-center">Chọn bài giảng để bắt đầu nghe</p>
                        </div>

                        {{-- Bottom controls overlay --}}
                        <div class="absolute inset-x-0 bottom-0 bg-gradient-to-t from-black/90 via-black/60 to-transparent pt-12 pb-3 px-3 sm:px-4 opacity-0 group-hover:opacity-100 focus-within:opacity-100 transition-opacity duration-200">
                            <audio id="lecture-audio" preload="metadata"></audio>
                            <div class="flex items-center gap-2 sm:gap-3">
                                <button type="button" id="lecture-play-pause" disabled class="flex h-9 w-9 shrink-0 items-center justify-center text-white hover:text-[#0066DC] disabled:opacity-40 transition-colors" aria-label="Phát hoặc tạm dừng">
                                    <i id="lecture-play-icon" class="fa-solid fa-play text-sm" aria-hidden="true"></i>
                                </button>
                                <span id="lecture-time-current" class="text-[11px] tabular-nums text-white/90 w-10 text-right shrink-0">0:00</span>
                                <input type="range" id="lecture-seek" min="0" max="100" value="0" disabled class="dm-player-seek flex-1 h-1 rounded-full appearance-none bg-white/30 cursor-pointer disabled:opacity-40 disabled:cursor-not-allowed accent-[#0066DC]" aria-label="Tiến trình">
                                <span id="lecture-time-total" class="text-[11px] tabular-nums text-white/90 w-10 shrink-0">0:00</span>
                                <button type="button" id="lecture-mute" class="hidden sm:flex h-9 w-9 shrink-0 items-center justify-center text-white/80 hover:text-white transition-colors" aria-label="Âm lượng">
                                    <i id="lecture-volume-icon" class="fa-solid fa-volume-high text-sm" aria-hidden="true"></i>
                                </button>
                            </div>
                        </div>

                        <p id="lecture-no-audio" class="hidden absolute top-4 left-1/2 -translate-x-1/2 z-20 bg-black/75 text-white text-xs px-4 py-2 rounded-full">
                            <i class="fa-solid fa-circle-info mr-1" aria-hidden="true"></i> Bài này chưa có file audio
                        </p>
                    </div>

                    {{-- Title & metadata (below player, Dailymotion style) --}}
                    <div class="mt-4 bg-white rounded-xl border border-[#e5e5e5] p-4 sm:p-5">
                        <h1 id="lecture-now-title" class="text-lg sm:text-xl font-bold text-[#0f0f0f] leading-snug">Bài giảng Thiền sư Nguyên Tuệ</h1>
                        <div class="flex flex-wrap items-center gap-x-3 gap-y-1 mt-2 text-sm text-[#606060]">
                            <span id="lecture-now-meta" class="font-medium">{{ $speaker }}</span>
                            <span class="text-[#e5e5e5] hidden sm:inline">|</span>
                            <span id="lecture-now-category" class="inline-flex items-center gap-1.5">
                                <span class="w-6 h-6 rounded-full bg-gradient-to-br from-[#6f4a2b] to-[#8b5e34] flex items-center justify-center text-white text-[10px] font-bold shrink-0">NT</span>
                                {{ $speaker }}
                            </span>
                        </div>
                        <div id="lecture-now-excerpt-wrap" class="hidden mt-4 pt-4 border-t border-[#e5e5e5]">
                            <p id="lecture-now-excerpt" class="text-sm text-[#606060] leading-relaxed whitespace-pre-line"></p>
                        </div>
                    </div>

                </div>

                {{-- Card sliders --}}
                <div class="w-full min-w-0 space-y-8">
                    @foreach([
                        ['items' => $phapHoc, 'category' => 'phap_hoc', 'label' => 'Pháp học · kiến thức', 'icon' => 'fa-book-open text-[#8b5e34]'],
                        ['items' => $phapHanh, 'category' => 'phap_hanh', 'label' => 'Pháp hành · thực hành', 'icon' => 'fa-spa text-[#5a7a5a]'],
                    ] as $group)
                        @if($group['items']->isNotEmpty())
                            <section class="lecture-slider" aria-label="{{ $group['label'] }}">
                                <div class="flex items-center justify-between mb-3">
                                    <h2 class="text-sm font-bold uppercase tracking-wide text-[#606060] flex items-center gap-2">
                                        <i class="fa-solid {{ $group['icon'] }}" aria-hidden="true"></i> {{ $group['label'] }}
                                    </h2>
                                    <div class="flex items-center gap-2">
                                        <button type="button" class="lecture-slider-prev flex h-9 w-9 items-center justify-center rounded-full border border-[#e5e5e5] bg-white text-[#606060] hover:text-[#0066DC] hover:border-[#0066DC] disabled:opacity-40 disabled:cursor-not-allowed transition-colors" aria-label="Cuộn sang trái">
                                            <i class="fa-solid fa-chevron-left text-xs" aria-hidden="true"></i>
                                        </button>
                                        <button type="button" class="lecture-slider-next flex h-9 w-9 items-center justify-center rounded-full border border-[#e5e5e5] bg-white text-[#606060] hover:text-[#0066DC] hover:border-[#0066DC] disabled:opacity-40 disabled:cursor-not-allowed transition-colors" aria-label="Cuộn sang phải">
                                            <i class="fa-solid fa-chevron-right text-xs" aria-hidden="true"></i>
                                        </button>
                                    </div>
                                </div>
                                <div class="lecture-slider-track flex gap-4 overflow-x-auto snap-x snap-mandatory scroll-smooth pb-3 -mx-1 px-1" tabindex="0">
                                    @foreach($group['items'] as $lecture)
                                        @include('livewire.partials.dharma-lecture-sidebar-item', ['lecture' => $lecture, 'category' => $group['category']])
                                    @endforeach
                                </div>
                            </section>
                        @endif
                    @endforeach
                </div>
            </div>
        @endif
    </div>
</div>

@push('body-end')
<script>
(function () {
    var audio = document.getElementById('lecture-audio');
    var playBtn = document.getElementById('lecture-play-pause');
    var bigPlay = document.getElementById('dm-big-play');
    var bigPlayIcon = document.getElementById('dm-big-play-icon');
    var playIcon = document.getElementById('lecture-play-icon');
    var seek = document.getElementById('lecture-seek');
    var timeCurrent = document.getElementById('lecture-time-current');
    var timeTotal = document.getElementById('lecture-time-total');
    var nowTitle = document.getElementById('lecture-now-title');
    var nowMeta = document.getElementById('lecture-now-meta');
    var nowCategory = document.getElementById('lecture-now-category');
    var nowExcerpt = document.getElementById('lecture-now-excerpt');
    var nowExcerptWrap = document.getElementById('lecture-now-excerpt-wrap');
    var noAudio = document.getElementById('lecture-no-audio');
    var placeholder = document.getElementById('dm-player-placeholder');
    var playerArt = document.getElementById('dm-player-art');
    var waveform = document.getElementById('dm-waveform');
    var playerStage = document.getElementById('dm-player-stage');
    var items = document.querySelectorAll('.lecture-item');
    var activeBtn = null;

    function formatTime(sec) {
        if (!isFinite(sec) || sec < 0) return '0:00';
        var h = Math.floor(sec / 3600);
        var m = Math.floor((sec % 3600) / 60);
        var s = Math.floor(sec % 60);
        if (h > 0) return h + ':' + String(m).padStart(2, '0') + ':' + String(s).padStart(2, '0');
        return m + ':' + String(s).padStart(2, '0');
    }

    function setPlayingUi(playing) {
        var icon = playing ? 'fa-solid fa-pause text-2xl' : 'fa-solid fa-play text-2xl ml-1';
        var smallIcon = playing ? 'fa-solid fa-pause text-sm' : 'fa-solid fa-play text-sm';
        if (bigPlayIcon) bigPlayIcon.className = icon;
        if (playIcon) playIcon.className = smallIcon;
        if (waveform) waveform.classList.toggle('dm-playing', playing);
    }

    function setActive(btn) {
        items.forEach(function (b) {
            b.classList.toggle('is-active', b === btn);
            b.setAttribute('aria-pressed', b === btn ? 'true' : 'false');
        });
        activeBtn = btn;
    }

    function setPlayerArt(category) {
        if (!playerArt) return;
        if (category && category.indexOf('hành') !== -1) {
            playerArt.className = 'absolute inset-0 bg-gradient-to-br from-[#1a2e1a] via-[#2d4a2d] to-[#1a1512] transition-all duration-500';
        } else {
            playerArt.className = 'absolute inset-0 bg-gradient-to-br from-[#1a1512] via-[#2d241c] to-[#3d2914] transition-all duration-500';
        }
    }

    function loadLecture(btn, autoplay) {
        var src = btn.getAttribute('data-audio') || '';
        var title = btn.getAttribute('data-title') || 'Bài giảng';
        var meta = btn.getAttribute('data-meta') || '';
        var category = btn.getAttribute('data-category') || '';
        var excerpt = btn.getAttribute('data-excerpt') || '';
        var hasAudio = src.length > 0;

        setActive(btn);
        setPlayerArt(category);
        if (nowTitle) nowTitle.textContent = title;
        if (nowMeta) nowMeta.textContent = meta;
        if (nowCategory) nowCategory.innerHTML = '<span class="inline-flex items-center gap-1.5"><span class="px-2 py-0.5 rounded text-[10px] font-bold uppercase ' + (category.indexOf('hành') !== -1 ? 'bg-[#e8f5e9] text-[#3d5c3d]' : 'bg-[#f5ebe0] text-[#6f4a2b]') + '">' + category + '</span></span>';
        if (nowExcerptWrap && nowExcerpt) {
            if (excerpt) {
                nowExcerpt.textContent = excerpt;
                nowExcerptWrap.classList.remove('hidden');
            } else {
                nowExcerptWrap.classList.add('hidden');
            }
        }
        if (placeholder) placeholder.classList.toggle('hidden', hasAudio);
        if (noAudio) noAudio.classList.toggle('hidden', hasAudio);
        if (bigPlay) bigPlay.disabled = !hasAudio;
        if (playBtn) playBtn.disabled = !hasAudio;
        if (seek) { seek.disabled = !hasAudio; seek.value = 0; }
        if (timeCurrent) timeCurrent.textContent = '0:00';
        if (timeTotal) timeTotal.textContent = hasAudio ? '—' : '0:00';

        if (!audio) return;
        audio.pause();
        audio.src = hasAudio ? src : '';
        audio.load();
        setPlayingUi(false);

        if (hasAudio && autoplay !== false) {
            audio.play().then(function () { setPlayingUi(true); }).catch(function () { setPlayingUi(false); });
        }
    }

    function togglePlay() {
        if (!audio || !audio.src) return;
        if (audio.paused) {
            audio.play().then(function () { setPlayingUi(true); }).catch(function () {});
        } else {
            audio.pause();
            setPlayingUi(false);
        }
    }

    items.forEach(function (btn) {
        btn.addEventListener('click', function () {
            if (btn === activeBtn) {
                togglePlay();
                return;
            }
            loadLecture(btn, true);
        });
    });

    if (bigPlay) bigPlay.addEventListener('click', function (e) { e.stopPropagation(); togglePlay(); });
    if (playBtn) playBtn.addEventListener('click', function (e) { e.stopPropagation(); togglePlay(); });
    if (playerStage) playerStage.addEventListener('click', function () { togglePlay(); });

    if (audio) {
        audio.addEventListener('timeupdate', function () {
            if (timeCurrent) timeCurrent.textContent = formatTime(audio.currentTime);
            if (seek && audio.duration) seek.value = (audio.currentTime / audio.duration) * 100;
        });
        audio.addEventListener('loadedmetadata', function () {
            if (timeTotal) timeTotal.textContent = formatTime(audio.duration);
        });
        audio.addEventListener('ended', function () {
            setPlayingUi(false);
            if (seek) seek.value = 0;
        });
        audio.addEventListener('play', function () { setPlayingUi(true); });
        audio.addEventListener('pause', function () { setPlayingUi(false); });
    }

    if (seek && audio) {
        seek.addEventListener('input', function () {
            if (!audio.duration) return;
            audio.currentTime = (seek.value / 100) * audio.duration;
        });
    }

    // Card sliders: prev/next buttons scroll by roughly one viewport of cards
    document.querySelectorAll('.lecture-slider').forEach(function (slider) {
        var track = slider.querySelector('.lecture-slider-track');
        var prev = slider.querySelector('.lecture-slider-prev');
        var next = slider.querySelector('.lecture-slider-next');
        if (!track || !prev || !next) return;

        function updateArrows() {
            prev.disabled = track.scrollLeft <= 2;
            next.disabled = track.scrollLeft + track.clientWidth >= track.scrollWidth - 2;
        }
        function scrollByPage(dir) {
            track.scrollBy({ left: dir * Math.max(track.clientWidth * 0.8, 240), behavior: 'smooth' });
        }

        prev.addEventListener('click', function () { scrollByPage(-1); });
        next.addEventListener('click', function () { scrollByPage(1); });
        track.addEventListener('scroll', updateArrows, { passive: true });
        window.addEventListener('resize', updateArrows);
        updateArrows();
    });

    // Auto-select first lecture with audio
    var firstWithAudio = null;
    items.forEach(function (btn) {
        if (!firstWithAudio && btn.getAttribute('data-audio')) firstWithAudio = btn;
    });
    if (firstWithAudio) {
        loadLecture(firstWithAudio, false);
    } else if (items.length) {
        loadLecture(items[0], false);
    }
})();
</script>
<style>
    @keyframes dm-wave { 0%, 100% { transform: scaleY(0.4); } 50% { transform: scaleY(1); } }
    .dm-bar { transform-origin: bottom; animation: dm-wave 1.2s ease-in-out infinite; }
    #dm-waveform:not(.dm-playing) .dm-bar { animation-play-state: paused; transform: scaleY(0.35); }
</style>
@endpush
