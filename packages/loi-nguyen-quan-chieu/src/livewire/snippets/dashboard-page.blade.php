{{--
  Ghép vào resources/views/livewire/dashboard-page.blade.php

  1) Sidebar nav (sau Trắc nghiệm):
--}}
<button wire:click="setSection('loi-nguyen')" @class(['sidebar-link w-full flex items-center gap-3 px-4 py-3 rounded-2xl font-bold transition-all text-[#4a2c11]/60', 'active' => $activeSection === 'loi-nguyen'])><x-icon name="flower-2" class="w-5 h-5" />Lời nguyện</button>

{{--
  2) Tiêu đề section trong $titles:
  'loi-nguyen' => 'Lời nguyện & quán chiếu (trang chủ)',

  3) Nội dung section + modal — xem file dashboard-loi-nguyen-section.blade.php
--}}
