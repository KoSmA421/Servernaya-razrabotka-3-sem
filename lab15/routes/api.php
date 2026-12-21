<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\API\AuthController;
use App\Http\Controllers\API\ArticleController;

Route::name('api.')->group(function () {

    // Регистрация пользователя
    Route::post('/signin', [
        AuthController::class,
        'registration'
    ]);

    // Авторизация пользователя
    Route::post('/login', [
        AuthController::class,
        'login'
    ])->middleware('throttle:10,1');

    // Получение списка статей
    Route::get('/articles', [
        ArticleController::class,
        'index'
    ])->name('articles.index');

    // Просмотр отдельной статьи
    Route::get('/articles/{article}', [
        ArticleController::class,
        'show'
    ])
        ->middleware('track.article.view')
        ->name('articles.show');

    // Маршруты для авторизованных пользователей
    Route::middleware('auth:sanctum')
        ->group(function () {

            // Получение данных пользователя
            Route::get('/user', [
                AuthController::class,
                'user'
            ]);

            // Выход из аккаунта
            Route::post('/logout', [
                AuthController::class,
                'logout'
            ]);

            // Создание, редактирование и удаление статей
            Route::apiResource(
                'articles',
                ArticleController::class
            )->only([
                'store',
                'update',
                'destroy',
            ]);

        });
});