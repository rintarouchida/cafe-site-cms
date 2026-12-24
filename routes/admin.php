<?php

use App\Http\Controllers\Admin\BusinessHourController;
use App\Http\Controllers\Admin\ContactController;
use App\Http\Controllers\Admin\ContactReplyController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\GalleryPhotoController;
use App\Http\Controllers\Admin\MediaController;
use App\Http\Controllers\Admin\MenuCategoryController;
use App\Http\Controllers\Admin\MenuItemController;
use App\Http\Controllers\Admin\PostController;
use App\Http\Controllers\Admin\ShopSettingController;
use App\Http\Controllers\Admin\SpecialClosureController;
use App\Http\Controllers\Admin\UserController;
use Illuminate\Support\Facades\Route;

// auth.session:パスワードが変わったら、ほかの端末をログアウトさせる
Route::middleware(['auth', 'auth.session'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', DashboardController::class)->name('dashboard');

    Route::resource('contacts', ContactController::class)->only(['index', 'show', 'update', 'destroy']);
    Route::controller(ContactReplyController::class)->prefix('contacts/{contact}/replies')->name('contacts.replies.')
        ->scopeBindings()->group(function () {
            Route::post('/', 'store')->name('store');
            Route::post('{reply}/resend', 'resend')->name('resend');
        });

    Route::resource('posts', PostController::class)->except('show');

    Route::get('media/picker', [MediaController::class, 'picker'])->name('media.picker');
    Route::resource('media', MediaController::class)->only(['index', 'store', 'update', 'destroy'])
        ->parameters(['media' => 'media']);

    Route::get('menu', [MenuItemController::class, 'index'])->name('menu.index');
    Route::resource('menu/categories', MenuCategoryController::class)->only(['store', 'update', 'destroy'])
        ->names('menu.categories')->parameters(['categories' => 'menuCategory']);
    Route::resource('menu/items', MenuItemController::class)->except(['index', 'show'])
        ->names('menu.items')->parameters(['items' => 'menuItem']);

    Route::resource('gallery', GalleryPhotoController::class)->only(['index', 'store', 'update', 'destroy'])
        ->parameters(['gallery' => 'galleryPhoto']);

    Route::resource('users', UserController::class)->except('show');

    Route::get('shop', [ShopSettingController::class, 'edit'])->name('shop.edit');
    Route::put('shop', [ShopSettingController::class, 'update'])->name('shop.update');
    Route::put('shop/hours', [BusinessHourController::class, 'update'])->name('shop.hours.update');
    Route::post('shop/closures', [SpecialClosureController::class, 'store'])->name('shop.closures.store');
    Route::delete('shop/closures/{specialClosure}', [SpecialClosureController::class, 'destroy'])->name('shop.closures.destroy');
});
