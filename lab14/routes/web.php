<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ArticleController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CommentController;
use App\Http\Controllers\NotificationController;

// Главная страница со списком новостей
Route::get('/', [ArticleController::class, 'index'])
    ->name('home');

// Просмотр выбранной новости
Route::get('/galery/{article}', [ArticleController::class, 'show'])
    ->name('galery')->middleware('track.article.view');

// Страница «О нас»
Route::get('/about', function () {
    return view('about');
})->name('about');

// Страница контактов
Route::get('/contacts', function () {
    $contacts = [
        'Телефон' => '+7 (900) 123-45-67',
        'Email' => 'info@example.com',
        'Адрес' => 'г. Москва'
    ];

    return view('contacts', ['contacts' => $contacts]);
})->name('contacts');

// Просмотр комментариев доступен всем
Route::get(
    '/articles/{article}/comments',
    [CommentController::class, 'index']
)
    ->name('articles.comments.index');

// Регистрация и авторизация
Route::middleware('guest:web')->group(function () {

    // Страница регистрации
    Route::get('/signin', [AuthController::class, 'create'])
        ->name('signin');

    // Обработка регистрации
    Route::post('/signin', [AuthController::class, 'registration'])
        ->name('registration');

    // Страница авторизации
    Route::get('/login', [AuthController::class, 'login'])
        ->name('login');

    // Обработка авторизации
    Route::post('/login', [AuthController::class, 'authenticate'])
        ->middleware('throttle:10,1')
        ->name('login.authenticate');
});

// Защищённые маршруты
Route::middleware('auth:sanctum')->group(function () {

    Route::resource('articles', ArticleController::class)
        ->except(['index', 'show']);

    Route::resource('articles.comments', CommentController::class)
        ->only(['store', 'edit', 'update', 'destroy']);
});

// Выход из аккаунта
Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth:web')
    ->name('logout');
// Маршруты для модерации комментариев
Route::middleware(['auth:sanctum', 'can:moderate-comments'])
    ->group(function () {

        // Страница со списком непроверенных комментариев
        Route::get(
            '/moderation/comments',
            [CommentController::class, 'moderation']
        )
            ->name('moderation.comments.index');

        // Одобрение комментария
        Route::patch(
            '/moderation/comments/{comment}',
            [CommentController::class, 'approve']
        )
            ->name('moderation.comments.approve');

        // Отклонение комментария
        Route::delete(
            '/moderation/comments/{comment}',
            [CommentController::class, 'reject']
        )
            ->name('moderation.comments.reject');

    });
// Маршрут для прочтения персонального уведомления
Route::post(
    '/notifications/{notification}/read',
    [NotificationController::class, 'read']
)
    ->middleware('auth:sanctum')
    ->name('notifications.read');