<?php

use App\Http\Controllers\CommentController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\IdeaController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\VoteController;
use Illuminate\Support\Facades\Route;

// Главная страница
Route::get('/', function () {
    return view('home');
})->name('home');

// Маршруты аутентификации обрабатываются в auth.php

Route::middleware('auth')->group(function () {
    // Личный кабинет
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Профиль пользователя
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Управление идеями
    Route::resource('ideas', IdeaController::class);

    // Комментарии
    Route::post('/ideas/{idea}/comments', [CommentController::class, 'store'])->name('ideas.comments.store');
    Route::delete('/comments/{comment}', [CommentController::class, 'destroy'])->name('comments.destroy');

    // Голосование
    Route::post('/ideas/{idea}/vote', [VoteController::class, 'vote'])->name('ideas.vote');
});

// Административная панель
Route::middleware(['auth'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [\App\Http\Controllers\Admin\DashboardController::class, 'index'])->name('dashboard');

    Route::resource('users', \App\Http\Controllers\Admin\UserController::class);
    Route::put('users/{user}/role', [\App\Http\Controllers\Admin\UserController::class, 'update'])->name('users.updateRole');

    Route::resource('ideas', \App\Http\Controllers\Admin\IdeaController::class);
    Route::put('ideas/{idea}/status', [\App\Http\Controllers\Admin\IdeaController::class, 'updateStatus'])->name('ideas.updateStatus');

    Route::resource('comments', \App\Http\Controllers\Admin\CommentController::class);
});

require __DIR__.'/auth.php';