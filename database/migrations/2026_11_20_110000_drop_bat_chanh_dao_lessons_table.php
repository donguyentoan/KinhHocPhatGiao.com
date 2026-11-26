<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Gỡ bỏ hoàn toàn tính năng "Bát Chánh Đạo" / "Sách Pháp học":
     * - 2 section trên trang chủ (carousel 3D + card sách)
     * - Trang đọc sách /bat-chanh-dao
     * - Model BatChanhDaoLesson, Livewire BatChanhDaoPage, BatChanhDaoCarousel
     */
    public function up(): void
    {
        Schema::dropIfExists('bat_chanh_dao_lessons');
    }

    public function down(): void
    {
        Schema::create('bat_chanh_dao_lessons', function (Blueprint $table) {
            $table->id();
            $table->integer('lesson_number')->unique();
            $table->string('title');
            $table->text('description')->nullable();
            $table->integer('page_start')->nullable();
            $table->integer('page_end')->nullable();
            $table->string('image_url')->nullable();
            $table->text('excerpt')->nullable();
            $table->timestamps();
        });
    }
};
