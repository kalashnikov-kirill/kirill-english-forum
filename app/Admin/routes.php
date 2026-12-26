<?php

use App\Admin\Controllers\{AuthController, DatabaseController, HomeController, ReplyController, TopicController};
use Illuminate\Support\Facades\Route;

// Разрешаем только нужные форуму страницы панели и действия с записями.
Route::prefix(config('admin.route.prefix'))->middleware(config('admin.route.middleware'))->name('admin.')->group(function () {
    Route::get('auth/login', [AuthController::class, 'getLogin'])->name('login');
    Route::post('auth/login', [AuthController::class, 'postLogin'])->middleware('throttle:10,1');
    Route::get('auth/logout', [AuthController::class, 'getLogout'])->name('logout');
    Route::get('auth/setting', [AuthController::class, 'getSetting'])->name('setting');
    Route::put('auth/setting', [AuthController::class, 'putSetting']);
    Route::get('/', [HomeController::class, 'index'])->name('home');
    Route::get('database', [DatabaseController::class, 'index'])->name('database');
    Route::resource('topics', TopicController::class);
    Route::resource('replies', ReplyController::class);
});
