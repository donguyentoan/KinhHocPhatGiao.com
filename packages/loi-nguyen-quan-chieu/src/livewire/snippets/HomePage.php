<?php

/**
 * Ghép vào App\Livewire\HomePage
 */

use App\Models\DailyWish;

// render():
$dailyWishes = DailyWish::query()->active()->ordered()->get();

return view('livewire.home-page', [
    // ...
    'dailyWishes' => $dailyWishes,
]);
