<?php

use App\Http\Controllers\ContactController;
use App\Http\Controllers\DemoLoginController;
use App\Http\Controllers\GalleryController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\MenuController;
use App\Http\Controllers\NewsController;
use App\Http\Controllers\PrivacyController;
use App\Http\Controllers\ShopController;
use App\Http\Controllers\WorksController;
use Illuminate\Support\Facades\Route;

Route::get('/', HomeController::class)->name('home');
Route::get('/menu', MenuController::class)->name('menu');
Route::get('/gallery', GalleryController::class)->name('gallery');
Route::get('/news', [NewsController::class, 'index'])->name('news.index');
Route::get('/news/{slug}', [NewsController::class, 'show'])->name('news.show');
Route::get('/shop', ShopController::class)->name('shop');
Route::get('/privacy', PrivacyController::class)->name('privacy');

Route::get('/works', WorksController::class)->name('works');
Route::post('/demo/login/{role}', DemoLoginController::class)->middleware('throttle:20,1')->name('demo.login');

Route::controller(ContactController::class)->prefix('contact')->name('contact.')->group(function () {
    Route::get('/', 'create')->name('create');
    Route::post('confirm', 'check')->name('check');
    Route::get('confirm', 'confirm')->name('confirm');
    Route::post('/', 'store')->middleware('throttle:contact')->name('store');
    Route::get('complete', 'complete')->name('complete');
});

require __DIR__.'/admin.php';
