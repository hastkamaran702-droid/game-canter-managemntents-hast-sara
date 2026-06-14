<?php

use App\Livewire\Analytics\AnalyticsDashboard;
use App\Livewire\Consoles\ConsoleManagement;
use App\Livewire\Dashboard;
use App\Livewire\Games\GameCategoryManagement;
use App\Livewire\Games\GameManagement;
use App\Livewire\Products\ProductCategoryManagement;
use App\Livewire\Products\ProductManagement;
use App\Livewire\Purchases\PurchaseManagement;
use App\Livewire\Seats\SeatManagement;
use App\Livewire\Sessions\SessionManagement;
use App\Livewire\Settings\SettingManagement;
use Illuminate\Support\Facades\Route;

Route::get('/', Dashboard::class)
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

Route::get('/dashboard', function () {
    return redirect()->route('dashboard');
});

Route::get('/seats', SeatManagement::class)
    ->middleware(['auth', 'verified'])
    ->name('seats');

Route::get('/sessions', SessionManagement::class)
    ->middleware(['auth', 'verified'])
    ->name('sessions');

Route::get('/products', ProductManagement::class)
    ->middleware(['auth', 'verified'])
    ->name('products');

Route::get('/product-categories', ProductCategoryManagement::class)
    ->middleware(['auth', 'verified'])
    ->name('product-categories');

Route::get('/purchases', PurchaseManagement::class)
    ->middleware(['auth', 'verified'])
    ->name('purchases');

Route::get('/games', GameManagement::class)
    ->middleware(['auth', 'verified'])
    ->name('games');

Route::get('/game-categories', GameCategoryManagement::class)
    ->middleware(['auth', 'verified'])
    ->name('game-categories');

Route::get('/consoles', ConsoleManagement::class)
    ->middleware(['auth', 'verified'])
    ->name('consoles');

Route::get('/settings', SettingManagement::class)
    ->middleware(['auth', 'verified'])
    ->name('settings');

Route::get('/analytics', AnalyticsDashboard::class)
    ->middleware(['auth', 'verified'])
    ->name('analytics');

Route::view('profile', 'profile')
    ->middleware(['auth'])
    ->name('profile');

require __DIR__.'/auth.php';
