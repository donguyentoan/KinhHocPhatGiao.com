<?php

namespace App\Livewire;

use App\Models\DharmaLecture;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('components.layouts.home')]
class DharmaLecturePage extends Component
{
    public function render()
    {
        $phapHoc = DharmaLecture::query()
            ->published()
            ->category(DharmaLecture::CATEGORY_PHAP_HOC)
            ->ordered()
            ->get();

        $phapHanh = DharmaLecture::query()
            ->published()
            ->category(DharmaLecture::CATEGORY_PHAP_HANH)
            ->ordered()
            ->get();

        return view('livewire.dharma-lecture-page', [
            'phapHoc' => $phapHoc,
            'phapHanh' => $phapHanh,
            'speaker' => $phapHoc->first()?->speaker ?? $phapHanh->first()?->speaker ?? 'Thiền sư Nguyên Tuệ',
        ])->title('Bài giảng Thiền sư Nguyên Tuệ — Kinh Học Phật Giáo');
    }
}
