<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PageController;
use App\Http\Controllers\MainController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ArticleController;
use App\Http\Controllers\CommentController;
use App\Http\Controllers\NotificationController;

//лаба 1
Route::get('/about', [PageController::class, 'about'])->name('about');
Route::get('/contacts', [PageController::class, 'contacts'])->name('contacts');

//лаба 2 (гл)
Route::get('/', [MainController::class, 'index'])->name('home');
Route::get('/galery/{image}', [MainController::class, 'gallery'])->name('gallery');

//лаба 3 (рег)
Route::get('/signin', [AuthController::class, 'create'])->name('signin');
Route::post('/signin', [AuthController::class, 'registration'])->name('signin.post');

//лаба 6 (вход)
Route::get('/login', [AuthController::class, 'login'])->name('login');
Route::post('/login', [AuthController::class, 'authenticate'])->name('login.post');

//лаба 6: только для авторизованных пользователей
Route::middleware('auth:sanctum')->group(function () {
    //лаба 4-5 (создание, редактирование, удаление статей)
    Route::resource('articles', ArticleController::class)->except(['index', 'show']);

    //лаба 9: модерация комментариев (стоит выше resource)
    Route::get('/comments/moderation', [CommentController::class, 'moderation'])->name('comments.moderation');
    Route::patch('/comments/{comment}/approve', [CommentController::class, 'approve'])->name('comments.approve');
    Route::delete('/comments/{comment}/reject', [CommentController::class, 'reject'])->name('comments.reject');

    //лаб 6 (коммы)
    Route::resource('comments', CommentController::class)->except(['show']);

    //лаба 12: открыть статью из уведомления и отметить его прочитанным
    Route::get('/notifications/{id}', [NotificationController::class, 'read'])->name('notifications.read');

    //лаба 6 (выход)
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
});

//лаба 4-5 (просмотр статей доступен всем)
//стоит после группы, чтобы /articles/create не попадал в /articles/{article}
Route::resource('articles', ArticleController::class)->only(['index']);
//лаба 14: открытие статьи идёт через посредника count.view (сохраняет url просмотра)
Route::get('/articles/{article}', [ArticleController::class, 'show'])->name('articles.show')->middleware('count.view');
