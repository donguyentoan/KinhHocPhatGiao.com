<?php

namespace Database\Seeders;

use App\Models\DharmaLecture;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;

class DharmaLectureSeeder extends Seeder
{
    public function run(): void
    {
        $speaker = 'Thiền sư Nguyên Tuệ';
        $publishedAt = Carbon::parse('2026-01-01 08:00:00');

        $lectures = [
            [
                'title' => 'Bài 1: Sự thật về Khổ – Vui và Nguyên nhân của Khổ – Vui',
                'category' => DharmaLecture::CATEGORY_PHAP_HOC,
                'sort_order' => 1,
            ],
            [
                'title' => 'Bài 2: Sự chấm dứt Khổ và Con đường chấm dứt Khổ',
                'category' => DharmaLecture::CATEGORY_PHAP_HOC,
                'sort_order' => 2,
            ],
            [
                'title' => 'Bài 3: Hai loại Hạnh Phúc',
                'category' => DharmaLecture::CATEGORY_PHAP_HOC,
                'sort_order' => 3,
            ],
            [
                'title' => 'Hướng dẫn Thiền Tọa với sự chú tâm',
                'category' => DharmaLecture::CATEGORY_PHAP_HANH,
                'sort_order' => 1,
            ],
            [
                'title' => 'Tọa thiền với thấy hình ảnh, âm thanh nổi trội',
                'category' => DharmaLecture::CATEGORY_PHAP_HANH,
                'sort_order' => 2,
            ],
            [
                'title' => 'Thực hành tọa thiền + thiền nằm',
                'category' => DharmaLecture::CATEGORY_PHAP_HANH,
                'sort_order' => 3,
            ],
        ];

        foreach ($lectures as $item) {
            $slug = DharmaLecture::slugFromTitle($item['title']);

            DharmaLecture::query()->updateOrCreate(
                ['slug' => $slug],
                [
                    'title' => $item['title'],
                    'category' => $item['category'],
                    'speaker' => $speaker,
                    'excerpt' => null,
                    'transcript' => null,
                    'audio_path' => null,
                    'duration_seconds' => null,
                    'published_at' => $publishedAt,
                    'sort_order' => $item['sort_order'],
                ]
            );
        }
    }
}
