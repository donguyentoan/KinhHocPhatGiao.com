<?php

/**
 * Ghép vào App\Livewire\DashboardPage
 */

use App\Models\DailyWish;
use Illuminate\Validation\Rule;

// Properties:
public bool $showDailyWishModal = false;

public array $dailyWishForm = [
    'text' => '',
    'icon' => 'lotus',
    'sort_order' => 0,
    'is_active' => true,
];

public ?int $editingDailyWishId = null;

// Methods:
public function openDailyWishModal(?int $id = null): void
{
    $this->resetErrorBag();
    if ($id) {
        $wish = DailyWish::query()->findOrFail($id);
        $this->editingDailyWishId = $id;
        $this->dailyWishForm = [
            'text' => $wish->text,
            'icon' => $wish->icon,
            'sort_order' => $wish->sort_order,
            'is_active' => $wish->is_active,
        ];
    } else {
        $this->resetDailyWishForm();
    }
    $this->showDailyWishModal = true;
}

public function closeDailyWishModal(): void
{
    $this->showDailyWishModal = false;
    $this->resetDailyWishForm();
}

public function saveDailyWish(): void
{
    $validated = $this->validate([
        'dailyWishForm.text' => ['required', 'string', 'max:5000'],
        'dailyWishForm.icon' => ['required', Rule::in(['lotus', 'light', 'meditation'])],
        'dailyWishForm.sort_order' => ['required', 'integer', 'min:0', 'max:65535'],
        'dailyWishForm.is_active' => ['required', 'boolean'],
    ]);

    if ($this->editingDailyWishId) {
        DailyWish::query()->whereKey($this->editingDailyWishId)->update($validated['dailyWishForm']);
    } else {
        DailyWish::query()->create($validated['dailyWishForm']);
    }

    $this->closeDailyWishModal();
}

public function deleteDailyWish(int $id): void
{
    DailyWish::query()->whereKey($id)->delete();
    if ($this->editingDailyWishId === $id) {
        $this->resetDailyWishForm();
    }
}

public function toggleDailyWish(int $id): void
{
    $wish = DailyWish::query()->findOrFail($id);
    $wish->update([
        'is_active' => ! $wish->is_active,
    ]);
}

public function resetDailyWishForm(): void
{
    $this->editingDailyWishId = null;
    $this->dailyWishForm = [
        'text' => '',
        'icon' => 'lotus',
        'sort_order' => (int) DailyWish::query()->max('sort_order') + 1,
        'is_active' => true,
    ];
}

// render() — thêm vào mảng truyền view:
'dailyWishes' => DailyWish::query()->ordered()->paginate(15, ['*'], 'dailyWishesPage'),
