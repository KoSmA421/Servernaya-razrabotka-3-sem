<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ArticleController;
use App\Http\Controllers\AuthController;


// Главная страница со списком новостей
Route::get('/', [ArticleController::class, 'index'])
    ->name('home');

// Просмотр выбранной новости
Route::get('/galery/{article}', [ArticleController::class, 'show'])
    ->name('galery');

// Маршруты для управления новостями
Route::resource('articles', ArticleController::class)
    ->except(['index', 'show']);

Route::get('/about', function () {
    return view('about');
})->name('about');

Route::get('/contacts', function () {
    $contacts = [
        'Телефон' => '+7 (900) 123-45-67',
        'Email' => 'info@example.com',
        'Адрес' => 'г. Москва'
    ];

    return view('contacts', ['contacts' => $contacts]);
})->name('contacts');
// Отображение страницы регистрации
Route::get('/signin', [AuthController::class, 'create'])
    ->name('signin');

// Обработка данных формы регистрации
Route::post('/signin', [AuthController::class, 'registration'])
    ->name('registration');