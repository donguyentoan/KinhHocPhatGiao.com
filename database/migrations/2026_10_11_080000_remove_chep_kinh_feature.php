<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        DB::table('utilities')
            ->where('link_url', '/chep-kinh')
            ->orWhere('link_url', '/tien-ich/chep-kinh')
            ->orWhere('name', 'Chép kinh')
            ->delete();

        Schema::dropIfExists('practice_typings');

        // Xóa 3 bài kinh demo do ChepKinhDemoSeeder tạo trước đây.
        if (Schema::hasTable('scriptures')) {
            DB::table('scriptures')
                ->whereIn('title', [
                    'Kinh Bát Nhã Tâm Kinh (Bản ngắn)',
                    'Lời Nguyện Đầu Ngày',
                    'Bài Kinh Về Hơi Thở (Anapanasati)',
                ])
                ->delete();
        }
    }

    public function down(): void
    {
        // Không khôi phục — tính năng đã gỡ bỏ.
    }
};
