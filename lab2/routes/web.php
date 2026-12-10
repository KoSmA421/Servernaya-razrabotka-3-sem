<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MainController;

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