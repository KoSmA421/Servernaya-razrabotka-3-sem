<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MainController;
use App\Http\Controllers\AuthController;

// Главная страница со списком новостей
Route::get('/', [MainController::class, 'index'])->name('home');

// Страница галереи с передачей индекса новости
Route::get('/galery/{id}', [MainController::class, 'galery'])->name('galery');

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