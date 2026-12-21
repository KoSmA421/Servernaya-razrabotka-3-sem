<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Article;
use App\Models\User;
use App\Jobs\VeryLongJob;
use App\Events\NewArticleEvent;
use App\Notifications\NewArticleNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Notification;
use Illuminate\Pagination\Paginator;

class ArticleController extends Controller
{
    // Получение списка статей
    public function index(Request $request)
    {
        // Определяем текущую страницу пагинации
        $page = Paginator::resolveCurrentPage();

        // Формируем ключ кэша
        $cacheKey = 'articles_page_' . $page;

        // Получаем статьи из кэша или базы данных
        $articles = Cache::remember(
            $cacheKey,
            600,
            function () use ($page) {

                return Article::orderBy('id', 'desc')
                    ->paginate(5, ['*'], 'page', $page)
                    ->withPath(route('home'));

            }
        );

        // Сохраняем ключи страниц для дальнейшей очистки
        $keys = Cache::get('article_page_keys', []);

        if (!in_array($cacheKey, $keys)) {

            $keys[] = $cacheKey;

            Cache::forever('article_page_keys', $keys);
        }

        // Формируем ссылки пагинации для API
        $articles->withPath($request->url());

        // Возвращаем список статей в формате JSON
        return response()->json($articles, 200);
    }

    // Просмотр отдельной статьи
    public function show(Article $article)
    {
        // Получаем статью и её комментарии из кэша
        $article = Cache::rememberForever(
            'article_' . $article->id,
            function () use ($article) {

                return $article->load('comments');

            }
        );

        // Показываем только одобренные комментарии
        $article->setRelation(
            'comments',
            $article->comments
                ->where('is_approved', true)
                ->values()
        );

        return response()->json([
            'article' => $article,
        ], 200);
    }

    // Создание новой статьи
    public function store(Request $request)
    {
        // Проверяем права пользователя
        Gate::authorize('create', Article::class);

        // Проверяем входные данные
        $validated = $this->validateArticle($request);

        // Сохраняем статью
        $article = Article::create($validated);

        // Очищаем кэш всех страниц пагинации
        $keys = Cache::get('article_page_keys', []);

        foreach ($keys as $key) {

            Cache::forget($key);
        }

        Cache::forget('article_page_keys');

        // Отправляем онлайн-уведомление
        NewArticleEvent::dispatch($article);

        // Получаем всех читателей
        $readers = User::whereHas('role', function ($query) {

            $query->where('name', 'reader');

        })
            ->where('id', '!=', $request->user()->id)
            ->get();

        // Отправляем персональные уведомления
        Notification::send(
            $readers,
            new NewArticleNotification($article)
        );

        // Получаем модератора для отправки письма
        $moderator = User::whereHas('role', function ($query) {

            $query->where('name', 'moderator');

        })->first();

        // Добавляем отправку письма в очередь
        if ($moderator) {

            VeryLongJob::dispatch(
                $article,
                $moderator->email
            );
        }

        // Возвращаем созданную статью
        return response()->json([
            'message' => 'Новость успешно создана',
            'article' => $article,
        ], 201);
    }

    // Редактирование статьи
    public function update(
        Request $request,
        Article $article
    )
    {
        // Проверяем права пользователя
        Gate::authorize('update', $article);

        // Проверяем полученные данные
        $validated = $this->validateArticle($request);

        // Обновляем статью
        $article->update($validated);

        // Очищаем кэш
        Cache::flush();

        return response()->json([
            'message' => 'Новость успешно обновлена',
            'article' => $article,
        ], 200);
    }

    // Удаление статьи
    public function destroy(Article $article)
    {
        // Проверяем права пользователя
        Gate::authorize('delete', $article);

        // Удаляем статью из базы данных
        $article->delete();

        // Очищаем кэш
        Cache::flush();

        return response()->json([
            'message' => 'Новость успешно удалена',
        ], 200);
    }

    // Общий метод валидации статей
    private function validateArticle(Request $request): array
    {
        // Для PATCH разрешаем частичное обновление
        $required = $request->isMethod('PATCH')
            ? 'sometimes|required'
            : 'required';

        return $request->validate([
            'name' => $required . '|string|max:255',
            'date' => $required . '|date',
            'preview_image' => $required . '|string|max:255',
            'full_image' => $required . '|string|max:255',
            'shortDesc' => $required . '|string',
            'desc' => $required . '|string',
        ]);
    }
}