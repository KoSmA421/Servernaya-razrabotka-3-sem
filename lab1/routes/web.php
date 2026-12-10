<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('home');
})->name('home');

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