<?php

use App\Http\Controllers\AccountController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\MenuController;
use Illuminate\Support\Facades\Route;

// Fallback before the first save or without the storage symlink.
Route::get('storage/menu-version.txt', fn () => response(\App\MenuVersion::current(), 200, [
    'Content-Type' => 'text/plain', 'Cache-Control' => 'no-store',
]));

// Hosts without symlinks can serve the public image directories through Laravel.
Route::get('storage/{folder}/{file}', \App\PublicUploads::class)
    ->whereIn('folder', ['icons', 'menu', 'logos', 'banners'])
    ->where('file', '[A-Za-z0-9_-]+\.(?:jpg|jpeg|png|webp|svg)');

foreach (['menu' => '/', 'about' => '/about'] as $name => $path) {
    Route::get($path, [MenuController::class, 'page'])->name($name);
}
Route::post('api/order', [MenuController::class, 'order'])->middleware('throttle:15,1');

Route::middleware('guest')->controller(AccountController::class)->group(function () {
    Route::view('login', 'auth.login')->name('login');
    Route::post('login', 'login');
    Route::view('forgot-password', 'auth.forgot-password')->name('password.request');
    Route::post('forgot-password', 'forgot')->middleware('throttle:4,1');
    Route::get('reset-password/{token}', fn () => view('auth.reset-password'))->name('password.reset');
    Route::post('reset-password', 'reset')->middleware('throttle:5,1');
});
Route::middleware('auth')->group(function () {
    Route::post('logout', [AccountController::class, 'logout']);
    Route::view('profile', 'profile')->name('profile');
    Route::post('profile', [AccountController::class, 'profile']);
    Route::prefix('admin')->controller(AdminController::class)->group(function () {
        Route::get('/', 'dashboard')->name('admin');
        Route::middleware('role:content_admin')->group(function () {
            Route::get('settings', 'settings');
            Route::post('settings', 'saveSettings');
            Route::get('{section}/{id?}', 'catalog')->whereIn('section', array_keys(AdminController::MODELS))->where('id','new|[0-9]+');
            Route::post('{section}/{id?}', 'save')->whereIn('section', array_keys(AdminController::MODELS))->whereNumber('id');
            Route::delete('{section}/{id}', 'delete')->whereIn('section', array_keys(AdminController::MODELS))->whereNumber('id');
        });
        Route::middleware('role:ops_admin')->group(function () {
            Route::get('{box}/{record?}', 'inbox')->whereIn('box', ['orders', 'messages'])->whereNumber('record');
            Route::post('{box}/{record}', 'status')->whereIn('box', ['orders', 'messages'])->whereNumber('record');
        });
    });
});
