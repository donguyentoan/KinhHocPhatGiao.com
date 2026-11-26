{{-- Thêm vào nav desktop trong resources/views/components/site-header.blade.php --}}

<a href="{{ route('tools.show', 'hai-loc-phap-cu') }}" class="whitespace-nowrap text-sm {{ $navClass('hai-loc-phap-cu') }}" @if($slug === 'hai-loc-phap-cu') aria-current="page" @endif>Pháp Cú</a>

{{-- Thêm vào mảng $tools trong resources/views/components/site-mobile-nav-drawer.blade.php --}}

['slug' => 'hai-loc-phap-cu', 'label' => 'Pháp Cú', 'icon' => 'fa-tree'],

{{-- Thêm vào danh sách "Điều hướng" trong resources/views/components/site-footer.blade.php --}}

<li><a href="{{ route('tools.show', 'hai-loc-phap-cu') }}" class="{{ $linkClass }}">Cây Bồ Đề Pháp Cú</a></li>

{{-- Icon thẻ tiện ích trên trang chủ: resources/views/components/utility-grid.blade.php --}}

'Cây Bồ Đề Pháp Cú' => ['class' => 'fa-solid fa-tree', 'text' => 'text-green-700', 'bg' => 'from-lime-50 to-green-100'],

{{-- Nhãn lịch sử hoạt động: app/Support/PracticeActivityPresenter.php (mảng TOOL_LABELS) --}}

'hai-loc-phap-cu' => 'Cây Bồ Đề Pháp Cú',
