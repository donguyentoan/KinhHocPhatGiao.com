<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::table('utilities')->where('name', 'Thả Hoa Đăng Cầu An')->delete();
    }

    public function down(): void
    {
        $exists = DB::table('utilities')->where('name', 'Thả Hoa Đăng Cầu An')->exists();

        if ($exists) {
            return;
        }

        DB::table('utilities')->insert([
            'name' => 'Thả Hoa Đăng Cầu An',
            'icon_url' => 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcQK3vqaAlAVrF3ICG82_XpZPi4ebsNR1HEd-Q&s',
            'link_url' => '/tien-ich/tha-hoa-dang-cau-an',
            'is_active' => true,
            'sort_order' => 99,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }
};
