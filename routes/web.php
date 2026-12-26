<?php
use Illuminate\Support\Facades\{Route, Auth};
use App\Http\Controllers\{TopicController, ReplyController};

Route::get('/', [TopicController::class, 'index'])->name('home');
Route::view('/rules','rules')->name('rules');
Auth::routes(['reset'=>false,'verify'=>false,'confirm'=>false]);
Route::get('/topics/{topic}', [TopicController::class, 'show'])->whereNumber('topic')->name('topics.show');

Route::middleware('auth')->group(function () {
    Route::get('/account', [TopicController::class, 'account'])->name('account');
    Route::get('/bookmarks', [TopicController::class, 'bookmarks'])->name('bookmarks');
    Route::get('/topics/create', [TopicController::class, 'create'])->name('topics.create');
    Route::post('/topics', [TopicController::class, 'store'])->middleware('throttle:10,1')->name('topics.store');
    Route::get('/topics/{topic}/edit', [TopicController::class, 'edit'])->name('topics.edit');
    Route::put('/topics/{topic}', [TopicController::class, 'update'])->name('topics.update');
    Route::post('/topics/{topic}/bookmark', [TopicController::class, 'bookmark'])->name('bookmark');
    Route::post('/topics/{topic}/replies', [ReplyController::class, 'store'])->middleware('throttle:20,1')->name('reply');
    Route::post('/replies/{reply}/like', [ReplyController::class, 'like'])->name('like');
});
