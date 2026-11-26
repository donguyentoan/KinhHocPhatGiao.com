<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        $exists = DB::table('utilities')->where('name', 'Bài giảng')->exists();

        if ($exists) {
            DB::table('utilities')
                ->where('name', 'Bài giảng')
                ->update([
                    'link_url' => '/bai-giang',
                    'is_active' => true,
                ]);

            return;
        }

        $maxSort = (int) DB::table('utilities')->max('sort_order');

        DB::table('utilities')->insert([
            'name' => 'Bài giảng',
            'icon_url' => 'https://images.unsplash.com/photo-1478737270263-4f10a5d6739e?w=128&q=80',
            'link_url' => '/bai-giang',
            'sort_order' => $maxSort + 1,
            'is_active' => true,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    public function down(): void
    {
        DB::table('utilities')->where('name', 'Bài giảng')->delete();
    }
};
