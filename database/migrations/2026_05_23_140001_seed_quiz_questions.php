<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Tính năng trắc nghiệm Phật giáo đã được gỡ bỏ (QuizQuestion + QuizQuestionSeeder
     * đã bị xoá khỏi mã nguồn). Migration này được giữ lại để các bản deploy cũ
     * không bị lỗi "class not found" khi chạy lại toàn bộ chuỗi migration.
     */
    public function up(): void
    {
        if (Schema::hasTable('quiz_questions')) {
            DB::table('quiz_questions')->truncate();
        }
    }

    public function down(): void
    {
        // Không khôi phục — tính năng đã gỡ bỏ.
    }
};
