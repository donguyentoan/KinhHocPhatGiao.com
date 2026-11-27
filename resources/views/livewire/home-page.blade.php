<div>
    @if($showIntroModal)
        <div class="fixed inset-0 z-[100] flex items-center justify-center p-3 bg-black/50 backdrop-blur-sm" role="dialog" aria-modal="true" aria-labelledby="intro-modal-title">
            <div class="w-full max-w-4xl max-h-[92vh] overflow-y-auto rounded-[2rem] shadow-2xl border border-white/50 bg-[radial-gradient(circle,_#fff9e6_0%,_#f7e8ad_100%)] font-['Noto_Serif_Display']">
                <div class="flex flex-col md:flex-row bg-white/40 backdrop-blur-md rounded-[2rem] overflow-hidden">
                    <div class="md:w-2/3 p-4 flex flex-col items-center justify-center border-b md:border-b-0 md:border-r border-amber-200/50">
                        <div class="relative mb-4 md:mb-6">
                            <img class="h-40 md:h-56 mx-auto rounded-full drop-shadow-[0_0_20px_rgba(255,215,0,0.3)]" src="https://www.daophatngaynay.com/buddha-moi.gif" alt="Đức Phật" loading="lazy" decoding="async">
                        </div>
                        <div class="text-center space-y-3">
                            <h2 id="intro-modal-title" class="font-['Dancing_Script'] text-4xl md:text-5xl text-amber-700 leading-tight">Phụng sự nhân sinh</h2>
                            <div class="h-[1px] w-32 mx-auto bg-gradient-to-r from-transparent via-amber-700 to-transparent my-3"></div>
                            <p class="text-lg md:text-xl text-gray-700 italic">Tốt đời - đẹp đạo</p>
                            <p class="font-['Dancing_Script'] text-2xl md:text-3xl text-amber-900">Hộ quốc <span class="text-amber-500 mx-2">•</span> An dân</p>
                        </div>
                        <div class="mt-6 opacity-60">
                            <img class="mx-auto w-12" src="https://www.daophatngaynay.com/logo_tron.gif" alt="" loading="lazy" decoding="async">
                        </div>
                    </div>
                    <div class="md:w-1/3 p-6 md:p-10 bg-white/20 flex flex-col justify-center">
                        <div class="space-y-6">
                            <div class="text-center md:text-left">
                                <h3 class="text-amber-800 font-bold tracking-[0.2em] text-sm uppercase mb-2">Pháp danh Phật tử</h3>
                                <p class="text-sm text-amber-900/60 italic">Vui lòng nhập pháp danh của bạn</p>
                            </div>
                            <div class="space-y-3">
                                <input
                                    type="text"
                                    wire:model.defer="introDharmaName"
                                    placeholder="Ví dụ: Chúc An..."
                                    class="w-full px-4 py-2 rounded-xl bg-white/70 border border-amber-200 text-amber-900 placeholder-amber-900/30 text-base focus:outline-none"
                                >
                                @error('introDharmaName')
                                    <p class="text-sm text-red-700">{{ $message }}</p>
                                @enderror
                                <div class="flex flex-col gap-2">
                                    <button type="button" wire:click="saveIntro" class="w-full py-2.5 bg-amber-700 hover:bg-amber-800 text-white rounded-xl font-bold transition-all">Lưu thông tin</button>
                                    <button type="button" wire:click="skipIntro" class="w-full py-2.5 bg-transparent border border-amber-700/30 text-amber-800 hover:bg-amber-700/5 rounded-xl font-medium">Để sau</button>
                                </div>
                            </div>
                            <p class="text-center text-[11px] text-amber-800/40 uppercase tracking-[0.25em]">Tâm an vạn sự an</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endif

    @if(session('auth_notice'))
        <div class="bg-amber-100 border-b border-amber-200 text-amber-950 text-sm text-center py-2 px-4 font-medium">
            {{ session('auth_notice') }}
        </div>
    @endif

    <div class="py-4 container mx-auto font-sans p-3">
        <section class="w-full h-full flex md:flex-row flex-col bg-[#25282c] rounded-[20px] overflow-hidden">            <div class="relative md:w-7/12 w-full flex flex-col p-5 sm:p-8 md:p-10 min-h-[220px] sm:min-h-[280px] overflow-hidden group">
                <div class="absolute inset-0 bg-cover bg-center will-change-transform"
                    style="background-image: url('https://png.pngtree.com/thumb_back/fh260/background/20241013/pngtree-a-serene-and-peaceful-background-of-nature-with-lush-greenery-a-image_16380757.jpg');"></div>
                <div class="absolute inset-0 bg-gradient-to-tr from-black/80 via-black/40 to-transparent"></div>
                <div class="relative z-10"><p id="txt-thu" class="text-white/80 font-medium text-base sm:text-xl italic">{{ $calendar['week'] ?? '---' }}</p></div>
                <div class="relative z-10 mt-auto">
                    <h1 id="txt-ngayduong" class="text-white text-[clamp(3.25rem,22vw,7.5rem)] font-extrabold leading-none tracking-tighter drop-shadow-2xl">{{ $calendar['solar_day'] ?? '--' }}</h1>
                    <p id="txt-thangnamduong" class="text-white/90 text-base sm:text-2xl font-light tracking-[0.15em] sm:tracking-[0.3em] uppercase mt-2">{{ $calendar['solar_month_year'] ?? '-- ----' }}</p>
                </div>
            </div>
            <div class="md:w-5/12 w-full bg-gradient-to-br from-[#e67e22] to-[#d35400] p-5 sm:p-8 md:p-10 flex flex-col shadow-inner">
                <div class="grid grid-cols-3 gap-2 sm:gap-4 text-center border-b border-white/10 pb-5 sm:pb-8 text-white">
                    <div><span class="text-[9px] sm:text-[10px] uppercase tracking-widest opacity-60 mb-1">Ngày</span><span id="txt-ngayam" class="block text-3xl sm:text-4xl font-extrabold">{{ $calendar['lunar_day'] ?? '--' }}</span><span id="txt-canchingay" class="text-[9px] sm:text-[10px] mt-1 sm:mt-2 font-semibold bg-black/10 rounded-md py-0.5 px-0.5 sm:py-1 sm:px-1 leading-tight">{{ $calendar['ganzhi_day'] ?? '---' }}</span></div>
                    <div><span class="text-[9px] sm:text-[10px] uppercase tracking-widest opacity-60 mb-1">Tháng</span><span id="txt-thangam" class="block text-3xl sm:text-4xl font-extrabold">{{ $calendar['lunar_month'] ?? '--' }}</span><span id="txt-canchithang" class="text-[9px] sm:text-[10px] mt-1 sm:mt-2 font-semibold bg-black/10 rounded-md py-0.5 px-0.5 sm:py-1 sm:px-1 leading-tight">{{ $calendar['ganzhi_month'] ?? '---' }}</span></div>
                    <div><span class="text-[9px] sm:text-[10px] uppercase tracking-widest opacity-60 mb-1">Năm</span><span id="txt-namam" class="block text-3xl sm:text-4xl font-extrabold">{{ $calendar['lunar_year'] ?? '----' }}</span><span id="txt-canchinam" class="text-[9px] sm:text-[10px] mt-1 sm:mt-2 font-semibold bg-black/10 rounded-md py-0.5 px-0.5 sm:py-1 sm:px-1 leading-tight">{{ $calendar['ganzhi_year'] ?? '---' }}</span></div>
                </div>
                <div class="flex-grow flex items-center justify-center py-6">
                    <p class="text-center italic text-orange-50 leading-relaxed font-light text-sm opacity-90 px-4">
                        Ý dẫn đầu các pháp, Ý làm chủ, ý tạo; Nếu với ý ô nhiễm, nói lên hay hành động, khổ não bước theo sau.
                    </p>
                </div>
                <div class="flex flex-col sm:flex-row gap-3 pt-2">
                    <a href="{{ route('tools.show', 'doc-kinh') }}" class="inline-flex flex-1 items-center justify-center gap-2 rounded-xl bg-white px-5 py-3 text-sm font-bold text-[#a8430a] shadow-md hover:bg-orange-50 transition-colors">
                        <i class="fa-solid fa-book-open" aria-hidden="true"></i> Đọc kinh ngay
                    </a>
                    <a href="{{ route('tools.show', 'ngoi-thien') }}" class="inline-flex flex-1 items-center justify-center gap-2 rounded-xl border border-white/60 px-5 py-3 text-sm font-bold text-white hover:bg-white/15 transition-colors">
                        <i class="fa-solid fa-spa" aria-hidden="true"></i> Ngồi thiền
                    </a>
                </div>
            </div>
        </section>

        <x-daily-wish-moment :wishes="$dailyWishes" />

        <section class="py-8">
            <div class="flex items-center gap-3 sm:gap-4 mb-6 sm:mb-10"><div class="w-2 h-7 sm:h-8 bg-[#8b5e34] rounded-full shadow-sm shrink-0"></div><h3 class="site-section-title font-bold text-[#4a2c11] tracking-tight">Tiện ích</h3></div>
            <x-utility-grid :utilities="$utilities" />
        </section>

        <section id="thu-vien-kinh-dien" class="py-8 scroll-mt-24">
            <div class="flex items-center gap-3 sm:gap-4 mb-6 sm:mb-10"><div class="w-2 h-7 sm:h-8 bg-[#8b5e34] rounded-full shrink-0"></div><h3 class="site-section-title font-bold text-[#4a2c11]">Thư Viện Kinh Điển</h3></div>
            <x-scripture-library :categories="$categories" />
        </section>

        <section class="py-8">
            <div class="flex items-center justify-between mb-10">
                <div class="flex items-center gap-3"><div class="w-2 h-7 sm:h-8 bg-[#8b5e34] rounded-full shrink-0"></div><h3 class="site-section-title font-bold text-[#4a2c11]">Bài tụng phổ biến</h3></div>
            </div>
            <x-popular-scriptures :scriptures="$popularScriptures" />
            @if($hasMoreScriptures)
                <div class="mt-8 flex justify-center">
                    <button
                        type="button"
                        wire:click="loadMoreScriptures"
                        class="px-6 py-3 rounded-2xl bg-[#8b5e34] text-white font-semibold hover:bg-[#6f4a2b] transition-colors disabled:opacity-60 disabled:cursor-not-allowed"
                        wire:loading.attr="disabled"
                        wire:target="loadMoreScriptures"
                    >
                        <span wire:loading.remove wire:target="loadMoreScriptures">Xem thêm</span>
                        <span wire:loading wire:target="loadMoreScriptures">Đang tải...</span>
                    </button>
                </div>
            @endif
        </section>

 

        <section id="bai-viet-noi-bat" class="py-8 scroll-mt-24">
            <div class="flex items-center gap-3 sm:gap-4 mb-6 sm:mb-10"><div class="w-2 h-7 sm:h-8 bg-[#8b5e34] rounded-full shrink-0"></div><h3 class="site-section-title font-bold text-[#4a2c11]">Bài viết đọc nhiều trong tuần</h3></div>
            <x-popular-posts :posts="$popularPosts" />
        </section>

        <x-featured-lectures :lectures="$featuredLectures" />

        <section id="mon-chay" class="py-8 scroll-mt-24">
            <div class="flex flex-col sm:flex-row sm:items-end sm:justify-between gap-4 mb-10">
                <div class="flex items-center gap-4">
                    <div class="w-2 h-8 bg-[#8b5e34] rounded-full"></div>
                    <div>
                        <h3 class="site-section-title font-bold text-[#4a2c11]">Món chay thanh đạm</h3>
                        <p class="text-sm text-[#8b5e34]/70 mt-1">Ẩm thực nhẹ nhàng — nuôi dưỡng thân tâm an lạc</p>
                    </div>
                </div>
                <a href="{{ route('recipes.index') }}" class="inline-flex items-center gap-2 text-sm font-bold text-[#5a7a5a] hover:text-[#3d5c3d] hover:underline shrink-0">
                    Xem tất cả công thức <i class="fa-solid fa-arrow-right-long" aria-hidden="true"></i>
                </a>
            </div>
            @if($featuredRecipes->isNotEmpty())
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                    @foreach($featuredRecipes as $recipe)
                        <x-recipe-card :recipe="$recipe" wire:key="home-recipe-{{ $recipe->id }}" />
                    @endforeach
                </div>
            @else
                <div class="rounded-3xl border border-dashed border-[#d4e8d4] bg-[#f4faf4]/50 p-10 text-center">
                    <p class="text-[#4a2c11]/70 mb-4">Đang chuẩn bị công thức món chay mới.</p>
                    <a href="{{ route('recipes.index') }}" class="inline-flex items-center gap-2 px-6 py-3 rounded-full bg-[#5a7a5a] text-white font-bold text-sm hover:bg-[#4a6b4a] transition-colors">Khám phá món chay</a>
                </div>
            @endif
        </section>


        <section class="text-gray-600 body-font bg-[#fdfaf5] overflow-hidden rounded-xl shadow-2xl">
  <div class="container mx-auto flex px-4 sm:px-5 py-12 sm:py-16 md:py-24 md:flex-row flex-col items-center">
    
    <!-- Cột bên trái: Mockup Điện Thoại -->
    <div class="lg:max-w-lg lg:w-full md:w-1/2 w-full max-w-[300px] mb-8 md:mb-0 flex justify-center">
      <div class="relative mx-auto border-gray-800 bg-gray-800 border-[10px] sm:border-[14px] rounded-[2rem] sm:rounded-[2.5rem] h-[min(480px,62vh)] sm:h-[540px] md:h-[600px] w-[min(260px,78vw)] sm:w-[300px] shadow-2xl">
        <!-- Các nút vật lý điện thoại -->
        <div class="h-[32px] w-[3px] bg-gray-800 absolute -left-[17px] top-[72px] rounded-l-lg"></div>
        <div class="h-[46px] w-[3px] bg-gray-800 absolute -left-[17px] top-[124px] rounded-l-lg"></div>
        <div class="h-[46px] w-[3px] bg-gray-800 absolute -left-[17px] top-[178px] rounded-l-lg"></div>
        <div class="h-[64px] w-[3px] bg-gray-800 absolute -right-[17px] top-[142px] rounded-r-lg"></div>

        <div class="rounded-[2rem] overflow-hidden w-full h-full bg-white relative">
          <div
            class="kinhhoc-scroll w-full h-full bg-no-repeat bg-top will-change-transform"
            style="background-image: url('/kinhhoc.png');">
          </div>
        </div>
      </div>
    </div>

    <!-- Cột bên phải: Nội dung -->
    <div class="lg:flex-grow md:w-1/2 lg:pl-24 md:pl-16 flex flex-col md:items-start md:text-left items-center text-center">
      <h1 class="title-font text-3xl sm:text-4xl md:text-5xl mb-4 sm:mb-6 font-bold text-[#8d6e3e] leading-tight">
        Thiện Hoàng Bảo
      </h1>
      <span class="text-lg sm:text-2xl font-light text-gray-700 italic">Trải nghiệm tâm linh trên từng điểm chạm</span>
      <p class="mb-6 sm:mb-8 leading-relaxed text-base sm:text-lg text-gray-700 max-w-lg px-1 sm:px-0">
        Ứng dụng Thiện Hoàng Bảo mang cả không gian thư viện kinh điển, bài tụng phổ biến và những bài viết an lạc vào ngay lòng bàn tay bạn.
      </p>

      <button
        type="button"
        data-pwa-install-open
        class="inline-flex w-full sm:w-auto items-center justify-center gap-2 rounded-xl bg-[#8d6e3e] px-6 sm:px-8 py-3 sm:py-3.5 text-base sm:text-lg font-bold text-white shadow-md hover:bg-[#c5a059] transition-colors focus:outline-none focus-visible:ring-2 focus-visible:ring-[#8d6e3e]/50"
      >
        <i class="fa-solid fa-mobile-screen-button" aria-hidden="true"></i>
        Tải ứng dụng
      </button>
      
      <!-- Input & Button: Fix Mobile Layout -->
      <!-- <div class="flex flex-col w-full items-center md:items-start mb-10">
        <label for="hero-field" class="leading-7 text-sm text-gray-600 font-medium mb-1">Nhận link tải App qua Email</label>
        <div class="flex flex-wrap md:flex-nowrap justify-center md:justify-start w-full gap-3">
          <input type="text" id="hero-field" name="hero-field" placeholder="Email của bạn..." class="w-full max-w-[250px] bg-white rounded-lg border border-gray-300 focus:ring-2 focus:ring-[#c5a059] focus:border-[#c5a059] text-base outline-none text-gray-700 py-2 px-4 transition-colors shadow-sm">
          <button class="inline-flex text-white bg-[#8d6e3e] border-0 py-2 px-8 focus:outline-none hover:bg-[#c5a059] rounded-lg text-lg transition-all shadow-md font-medium">Gửi link</button>
        </div>
      </div> -->
    </div>
  </div>

  <style>
    /* Tối ưu scroll: ép GPU layer cho card để tránh repaint */
    .site-card { contain: layout style; }
    /* Ảnh ngoài viewport: skip paint */
    section { content-visibility: auto; contain-intrinsic-size: 1px 600px; }
    @keyframes kinhhoc-scroll {
      0%   { transform: translate3d(0, 0, 0); }
      50%  { transform: translate3d(0, calc(-100% + 100%), 0); }
      100% { transform: translate3d(0, 0, 0); }
    }
    .kinhhoc-scroll {
      background-size: 100% auto;
      background-repeat: no-repeat;
      animation: kinhhoc-scroll 90s linear infinite;
      /* Tạm dừng animation khi không nằm trong viewport — giảm tải GPU */
    }
    /* Tối ưu: dừng animation khi user prefers-reduced-motion */
    @media (prefers-reduced-motion: reduce) {
      .kinhhoc-scroll { animation: none; }
    }
  </style>
</section>

        
    </div>

    <x-pwa-install-modal />

    {{--
        Ngày tháng Âm lịch đã được render sẵn từ server (App\Support\LunarCalendar).
        Script bên dưới chỉ dùng để tự cập nhật khi người dùng để trang mở qua nửa đêm
        (và để dự phòng nếu server render sai).

        - `defer` => KHÔNG chặn parse HTML / DOMContentLoaded.
        - Tải ẩn (fetch) => không tốn băng thông nếu không cần thiết.
        - Nếu fetch thất bại thì im lặng, giữ nguyên giá trị server đã render.
    --}}
    <script>
        (function () {
            var renderedDate = @json(\Illuminate\Support\Carbon::now()->toDateString());
            var dictionary = {'甲':'Giáp','乙':'Ất','丙':'Bính','丁':'Đinh','戊':'Mậu','己':'Kỷ','庚':'Canh','辛':'Tân','壬':'Nhâm','癸':'Quý','子':'Tý','丑':'Sửu','寅':'Dần','卯':'Mão','辰':'Thìn','巳':'Tỵ','午':'Ngọ','未':'Mùi','申':'Thân','酉':'Dậu','戌':'Tuất','亥':'Hợi'};

            function translate(text) {
                return String(text).split('').map(function (c) { return dictionary[c] || c; }).join(' ');
            }

            function setText(id, value) {
                var el = document.getElementById(id);
                if (el) el.innerText = value;
            }

            function apply(r, now) {
                if (!r || r.lDay === undefined) return;
                setText('txt-thu', ['Chủ Nhật','Thứ Hai','Thứ Ba','Thứ Tư','Thứ Năm','Thứ Sáu','Thứ Bảy'][now.getDay()]);
                setText('txt-ngayduong', String(now.getDate()).padStart(2, '0'));
                setText('txt-thangnamduong', 'Tháng ' + String(now.getMonth() + 1).padStart(2, '0') + ' · ' + now.getFullYear());
                setText('txt-ngayam', r.lDay);
                setText('txt-thangam', r.lMonth);
                setText('txt-namam', r.lYear);
                setText('txt-canchingay', translate(r.gzDay));
                setText('txt-canchithang', translate(r.gzMonth));
                setText('txt-canchinam', translate(r.gzYear));
            }

            // Tính số ms còn lại tới 0 giờ ngày mai để hẹn giờ cập nhật
            function scheduleMidnightRefresh() {
                var now = new Date();
                var midnight = new Date(now.getFullYear(), now.getMonth(), now.getDate() + 1, 0, 0, 5);
                var delay = midnight.getTime() - now.getTime();
                // setTimeout chỉ nhận int32 -> dùng setTimeout tối đa 2^31-1 ms
                setTimeout(function () {
                    refreshCalendar();
                    scheduleMidnightRefresh();
                }, Math.min(delay, 2147483647));
            }

            function refreshCalendar() {
                if (typeof window.calendar === 'undefined') return;
                var now = new Date();
                if (now.toDateString() === renderedDate) return; // vẫn cùng ngày -> không cần
                var r = window.calendar.solar2lunar(now.getFullYear(), now.getMonth() + 1, now.getDate());
                apply(r, now);
                renderedDate = now.toDateString();
            }

            // Tải thư viện ẩn, không chặn render
            var s = document.createElement('script');
            s.src = @json(asset('js/calendar-converter.min.js'));
            s.async = true;
            s.onload = function () {
                scheduleMidnightRefresh();
            };
            s.onerror = function () { /* im lặng: giữ giá trị server render */ };
            document.head.appendChild(s);
        })();
    </script>
</div>
