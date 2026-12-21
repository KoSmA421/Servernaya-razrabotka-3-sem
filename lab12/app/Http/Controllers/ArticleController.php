<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\User;
use App\Jobs\VeryLongJob;
use App\Events\NewArticleEvent;
use App\Notifications\NewArticleNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Notification;

class ArticleController extends Controller
{
    // Список статей
    public function index()
    {
        $articles = Article::orderBy('id', 'desc')->paginate(5);

        return view('home', ['articles' => $articles]);
    }

    // Просмотр статьи
    public function show(Article $article)
    {
        return view('galery', [
            'article' => $article->load('comments.user')
        ]);
    }

    // Форма создания статьи
    public function create()
    {
        Gate::authorize('create', Article::class);

        return view('articles.form', [
            'article' => new Article()
        ]);
    }

    // Создание статьи
    public function store(Request $request)
    {
        Gate::authorize('create', Article::class);

        $data = $this->validateArticle($request);
        $article = Article::create($data);

        // Онлайн-уведомление
        event(new NewArticleEvent($article));

        // Уведомления читателям
        $readers = User::whereHas('role', function ($query) {
            $query->where('name', 'reader');
        })
            ->where('id', '!=', $request->user()->id)
            ->get();

        Notification::send(
            $readers,
            new NewArticleNotification($article)
        );

        // Отправка письма модератору
        $moderator = User::whereHas('role', function ($query) {
            $query->where('name', 'moderator');
        })->first();

        if (!$moderator) {
            return redirect()->route('home')
                ->with('success', 'Новость успешно создана')
                ->with('warning', 'Модератор не найден');
        }

        VeryLongJob::dispatch($article, $moderator->email);

        return redirect()->route('home')
            ->with('success', 'Новость успешно создана');
    }

    // Форма редактирования статьи
    public function edit(Article $article)
    {
        Gate::authorize('update', $article);

        return view('articles.form', [
            'article' => $article
        ]);
    }

    // Обновление статьи
    public function update(Request $request, Article $article)
    {
        Gate::authorize('update', $article);

        $data = $this->validateArticle($request);

        $article->update($data);

        return redirect()->route('home')
            ->with('success', 'Новость успешно обновлена');
    }

    // Удаление статьи
    public function destroy(Article $article)
    {
        Gate::authorize('delete', $article);

        $article->delete();

        return redirect()->route('home')
            ->with('success', 'Новость успешно удалена');
    }

    // Валидация данных
    private function validateArticle(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|min:3|max:255',
            'date' => 'required|date',
            'shortDesc' => 'required|string|max:500',
            'desc' => 'required|string',
            'preview_image' => 'required|in:preview.jpg,preview_2.jpg'
        ]);

        if ($data['preview_image'] == 'preview.jpg') {
            $data['full_image'] = 'full.jpeg';
        } else {
            $data['full_image'] = 'full_2.jpeg';
        }

        return $data;
    }
}