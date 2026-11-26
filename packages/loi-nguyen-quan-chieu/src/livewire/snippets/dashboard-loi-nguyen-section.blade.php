{{-- Section quản trị lời nguyện — ghép vào dashboard-page.blade.php --}}

@if($activeSection === 'loi-nguyen')
    <div class="glass p-8 rounded-[2.5rem] shadow-sm">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-8">
            <div>
                <h2 class="text-xl font-serif font-bold text-[#4a2c11]">Danh sách lời nguyện</h2>
                <p class="text-sm text-[#8b5e34]/80 mt-1">Chỉ các mục <strong>bật hiển thị</strong> mới xuất hiện trên trang chủ. Icon: sen / ánh sáng / thiền.</p>
            </div>
            <button type="button" wire:click="openDailyWishModal" class="bg-[#4a2c11] text-white px-6 py-3 rounded-full font-bold text-sm hover:bg-[#8b5e34] transition-all shadow-lg w-fit">+ Thêm lời nguyện</button>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left min-w-[640px]">
                <thead>
                    <tr class="text-[#8b5e34]/50 text-xs uppercase tracking-widest border-b border-[#8b5e34]/10">
                        <th class="pb-4 pr-4">Nội dung</th>
                        <th class="pb-4 pr-4">Icon</th>
                        <th class="pb-4 pr-4">Thứ tự</th>
                        <th class="pb-4 pr-4">Trạng thái</th>
                        <th class="pb-4 text-right">Thao tác</th>
                    </tr>
                </thead>
                <tbody class="text-sm">
                    @forelse($dailyWishes as $wish)
                        <tr class="border-b border-[#8b5e34]/5 hover:bg-[#8b5e34]/5 transition-all" wire:key="dash-wish-{{ $wish->id }}">
                            <td class="py-4 pr-4 max-w-md">
                                <p class="text-[#4a2c11] line-clamp-3 whitespace-pre-line">{{ $wish->text }}</p>
                            </td>
                            <td class="py-4 pr-4 font-mono text-xs">{{ $wish->icon }}</td>
                            <td class="py-4 pr-4 tabular-nums">{{ $wish->sort_order }}</td>
                            <td class="py-4 pr-4">
                                <label class="relative inline-flex items-center cursor-pointer">
                                    <input wire:change="toggleDailyWish({{ $wish->id }})" type="checkbox" @checked($wish->is_active) class="sr-only peer">
                                    <div class="w-11 h-6 bg-gray-200 rounded-full peer peer-checked:bg-[#8b5e34] peer-checked:after:translate-x-full after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all"></div>
                                </label>
                            </td>
                            <td class="py-4 text-right space-x-1">
                                <button type="button" wire:click="openDailyWishModal({{ $wish->id }})" class="p-2 text-gray-400 hover:text-[#8b5e34]" title="Sửa"><x-icon name="edit-3" class="w-4 h-4" /></button>
                                <button type="button" wire:click="deleteDailyWish({{ $wish->id }})" wire:confirm="Xóa lời nguyện này?" class="p-2 text-gray-400 hover:text-red-500" title="Xóa"><x-icon name="trash-2" class="w-4 h-4" /></button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="py-10 text-center text-[#8b5e34]/70">
                                Chưa có dữ liệu. Chạy <code class="text-xs bg-black/5 px-2 py-0.5 rounded">php artisan migrate</code> rồi
                                <code class="text-xs bg-black/5 px-2 py-0.5 rounded">php artisan db:seed --class=DailyWishSeeder</code> để nhập từ file JSON mẫu.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endif

@if($showDailyWishModal)
    <div class="fixed inset-0 z-[100] flex items-center justify-center bg-black/30 backdrop-blur-sm p-4">
        <div class="glass w-full max-w-lg rounded-[2.5rem] p-8 shadow-2xl overflow-y-auto max-h-[90vh]">
            <div class="flex justify-between items-center mb-6">
                <h2 class="text-2xl font-serif font-bold">{{ $editingDailyWishId ? 'Cập nhật lời nguyện' : 'Lời nguyện mới' }}</h2>
                <button type="button" wire:click="closeDailyWishModal" class="p-2 hover:bg-[#8b5e34]/10 rounded-full" aria-label="Đóng modal">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 6l12 12M18 6L6 18"/>
                    </svg>
                </button>
            </div>
            <form wire:submit="saveDailyWish" class="space-y-5">
                <div>
                    <label class="block text-[10px] font-bold uppercase tracking-widest text-[#8b5e34] mb-2 px-1">Nội dung (xuống dòng được)</label>
                    <textarea wire:model="dailyWishForm.text" rows="8" class="w-full px-5 py-3 rounded-2xl border border-[#8b5e34]/10 bg-white/50 focus:ring-2 focus:ring-[#8b5e34]/20 outline-none resize-y text-sm" placeholder="Mỗi đoạn có thể xuống dòng..."></textarea>
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-[10px] font-bold uppercase tracking-widest text-[#8b5e34] mb-2 px-1">Icon</label>
                        <select wire:model="dailyWishForm.icon" class="w-full px-5 py-3 rounded-2xl border border-[#8b5e34]/10 bg-white/50 outline-none">
                            <option value="lotus">Hoa sen</option>
                            <option value="light">Ánh sáng</option>
                            <option value="meditation">Thiền</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-[10px] font-bold uppercase tracking-widest text-[#8b5e34] mb-2 px-1">Thứ tự hiển thị</label>
                        <input wire:model="dailyWishForm.sort_order" type="number" min="0" class="w-full px-5 py-3 rounded-2xl border border-[#8b5e34]/10 bg-white/50 outline-none">
                    </div>
                </div>
                <label class="inline-flex items-center gap-3 cursor-pointer">
                    <input wire:model="dailyWishForm.is_active" type="checkbox" class="rounded border-[#8b5e34]/30 text-[#8b5e34] focus:ring-[#8b5e34]">
                    <span class="text-sm font-semibold text-[#4a2c11]">Hiển thị trên trang chủ</span>
                </label>
                @error('dailyWishForm.*') <p class="text-xs text-red-600">{{ $message }}</p> @enderror
                <div class="flex gap-3 pt-2">
                    <button type="button" wire:click="closeDailyWishModal" class="flex-1 py-3 rounded-full font-bold border border-[#8b5e34]/20 hover:bg-white transition-all text-sm">Hủy</button>
                    <button type="submit" class="flex-1 py-3 rounded-full font-bold bg-[#4a2c11] text-white hover:bg-[#8b5e34] shadow-lg transition-all text-sm">Lưu</button>
                </div>
            </form>
        </div>
    </div>
@endif
