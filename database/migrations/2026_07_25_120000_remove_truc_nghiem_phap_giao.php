<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        DB::table('utilities')
            ->where('link_url', '/tien-ich/truc-nghiem-phat-giao')
            ->orWhere('name', 'Trắc nghiệm Phật giáo')
            ->delete();

        Schema::dropIfExists('quiz_questions');
    }

    public function down(): void
    {
        // Không khôi phục — tính năng đã gỡ bỏ.
    }
};
