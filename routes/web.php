<?php

use App\Livewire\Admin\CafeSettingsManager;
use App\Livewire\Admin\CategoryManager;
use App\Livewire\Admin\MenuManager;
use App\Livewire\Admin\OrderManager;
use App\Livewire\Admin\QrCodeGenerator;
use App\Livewire\Admin\TableManager;
use App\Livewire\Admin\UserManager;
use App\Livewire\OrderDetail;
use App\Livewire\PublicMenu;
use Illuminate\Support\Facades\Route;

Route::get('/', PublicMenu::class)->name('home');
Route::get('/menu', PublicMenu::class)->name('public.menu');
Route::get('/detail', OrderDetail::class)->name('public.detail');

Route::middleware([
    'auth:sanctum',
    config('jetstream.auth_session'),
    'verified',
])->group(function () {
    Route::get('/dashboard', function () {
        $view = auth()->user()->isAdmin()
            ? 'pages.admin.dashboard'
            : 'pages.staff.dashboard';

        return view($view);
    })->name('dashboard');

    // Dapat diakses Admin/Owner & Kasir/Staf
    Route::get('/admin/menus', MenuManager::class)->name('admin.menus');
    Route::get('/admin/orders', OrderManager::class)->name('admin.orders');

    // Khusus Admin/Owner
    Route::middleware('admin')->prefix('admin')->name('admin.')->group(function () {
        Route::get('/categories', CategoryManager::class)->name('categories');
        Route::get('/tables', TableManager::class)->name('tables');
        Route::get('/qr-code', QrCodeGenerator::class)->name('qr-code');
        Route::get('/settings', CafeSettingsManager::class)->name('settings');
        Route::get('/users', UserManager::class)->name('users');
    });
});
