<?php

use App\Http\Controllers\Admin\BusinessHourController;
use App\Http\Controllers\Admin\ShopSettingController;
use App\Http\Controllers\Admin\SpecialClosureController;
use Illuminate\Support\Facades\Route;

Route::middleware('auth')->prefix('admin')->name('admin.')->group(function () {
    Route::inertia('/', 'admin/Dashboard')->name('dashboard');

    Route::get('shop', [ShopSettingController::class, 'edit'])->name('shop.edit');
    Route::put('shop', [ShopSettingController::class, 'update'])->name('shop.update');
    Route::put('shop/hours', [BusinessHourController::class, 'update'])->name('shop.hours.update');
    Route::post('shop/closures', [SpecialClosureController::class, 'store'])->name('shop.closures.store');
    Route::delete('shop/closures/{specialClosure}', [SpecialClosureController::class, 'destroy'])->name('shop.closures.destroy');
});
