<?php

use App\Http\Controllers\AccountController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\MenuController;
use Illuminate\Support\Facades\Route;

foreach (['menu' => '/', 'contact' => '/contact', 'about' => '/about'] as $name => $path) {
    Route::get($path, [MenuController::class, 'page'])->name($name);
}
Route::post('api/order', [MenuController::class, 'order'])->middleware('throttle:15,1');
Route::post('api/contact', [MenuController::class, 'contact'])->middleware('throttle:5,1');
Route::middleware('guest')->controller(AccountController::class)->group(function () {
    Route::view('login', 'account')->name('login');
    Route::post('login', 'login');
    Route::view('forgot-password', 'account')->name('password.request');
    Route::post('forgot-password', 'forgot')->middleware('throttle:4,1');
    Route::get('reset-password/{token}', fn () => view('account'))->name('password.reset');
    Route::post('reset-password', 'reset')->middleware('throttle:5,1');
});
Route::middleware('auth')->group(function () {
    Route::post('logout', [AccountController::class, 'logout']);
    Route::view('profile', 'account')->name('profile');
    Route::post('profile', [AccountController::class, 'profile']);
    Route::prefix('admin')->controller(AdminController::class)->group(function () {
        Route::get('/', 'dashboard')->name('admin');
        Route::middleware('role:content_admin')->group(function () {
            Route::get('settings', 'settings');
            Route::post('settings', 'saveSettings');
            Route::get('{section}/{id?}', 'catalog')->whereIn('section', array_keys(AdminController::MODELS))->whereNumber('id');
            Route::post('{section}/{id?}', 'save')->whereIn('section', array_keys(AdminController::MODELS))->whereNumber('id');
            Route::delete('{section}/{id}', 'delete')->whereIn('section', array_keys(AdminController::MODELS))->whereNumber('id');
        });
        Route::middleware('role:ops_admin')->group(function () {
            Route::get('{box}/{record?}', 'inbox')->whereIn('box', ['orders', 'messages'])->whereNumber('record');
            Route::post('{box}/{record}', 'status')->whereIn('box', ['orders', 'messages'])->whereNumber('record');
        });
    });
});
