<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\API\AuthController;
use App\Http\Controllers\API\ArticleController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

// лаба 15: все адреса этого файла начинаются с /api, имена маршрутов — с api.
Route::name('api.')->group(function () {
    // регистрация и вход
    Route::post('/signin', [AuthController::class, 'registration'])->name('signin');
    Route::post('/login', [AuthController::class, 'authenticate'])->name('login');

    // только для пользователей с токеном (заголовок Authorization: Bearer ТОКЕН)
    Route::middleware('auth:sanctum')->group(function () {
        // текущий пользователь
        Route::get('/user', function (Request $request) {
            return $request->user();
        })->name('user');

        // создание, изменение, удаление статей
        Route::apiResource('articles', ArticleController::class)->except(['index', 'show']);

        // выход
        Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    });

    // просмотр статей доступен всем
    Route::apiResource('articles', ArticleController::class)->only(['index', 'show']);
});
