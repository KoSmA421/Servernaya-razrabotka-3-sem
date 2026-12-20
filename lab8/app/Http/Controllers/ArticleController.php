<?php

namespace App\Http\Controllers;

use App\Models\Article;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use App\Models\User;
use App\Mail\ArticleCreatedMail;
use Illuminate\Support\Facades\Mail;
use Symfony\Component\Mailer\Exception\TransportExceptionInterface;
class ArticleController extends Controller
{
    // Выводим по 5 новостей на каждой странице
    public function index()
    {
        $articles = Article::orderBy('id', 'desc')->paginate(5);

        return view('home', ['articles' => $articles]);
    }

    // Отображаем статью вместе с комментариями и авторами
    public function show(Article $article)
    {
        return view('galery', [
            'article' => $article->load('comments.user')
        ]);
    }

    // Открываем форму создания новости
    public function create()
    {
        Gate::authorize('create', Article::class);

        return view('articles.form', [
            'article' => new Article()
        ]);
    }

    // Создаем новую статью
    public function store(Request $request)
    {
        // Проверяем право создания новости
        Gate::authorize('create', Article::class);

        // Проверяем введенные данные
        $data = $this->validateArticle($request);

        // Сохраняем новость в базе данных
        $article = Article::create($data);

        // Получаем пользователя с ролью модератора
        $moderator = User::whereHas('role', function ($query) {
            $query->where('name', 'moderator');
        })->first();

        // Проверяем наличие модератора
        if (!$moderator) {

            return redirect()->route('home')
                ->with('success', 'Новость успешно создана')
                ->with('warning', 'Модератор не найден');
        }

        try {

            // Отправляем письмо после сохранения статьи
            Mail::to($moderator->email)
                ->send(new ArticleCreatedMail($article));

        } catch (TransportExceptionInterface $error) {

            // Записываем ошибку отправки в журнал Laravel
            report($error);

            return redirect()->route('home')
                ->with('success', 'Новость успешно создана')
                ->with('warning', 'Не удалось отправить письмо');
        }

        return redirect()->route('home')
            ->with('success', 'Новость создана, уведомление отправлено');
    }

    // Открываем форму редактирования новости
    public function edit(Article $article)
    {
        Gate::authorize('update', $article);

        return view('articles.form', [
            'article' => $article
        ]);
    }

    // Обновляем данные выбранной новости
    public function update(Request $request, Article $article)
    {
        Gate::authorize('update', $article);

        $data = $this->validateArticle($request);

        $article->update($data);

        return redirect()->route('home')
            ->with('success', 'Новость успешно обновлена');
    }

    // Удаляем новость из базы данных
    public function destroy(Article $article)
    {
        Gate::authorize('delete', $article);

        $article->delete();

        return redirect()->route('home')
            ->with('success', 'Новость успешно удалена');
    }

    // Общая проверка данных при создании и редактировании
    private function validateArticle(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|min:3|max:255',
            'date' => 'required|date',
            'shortDesc' => 'required|string|max:500',
            'desc' => 'required|string',
            'preview_image' => 'required|in:preview.jpg,preview_2.jpg'
        ]);

        // Подбираем большое изображение к маленькому
        if ($data['preview_image'] == 'preview.jpg') {
            $data['full_image'] = 'full.jpeg';
        } else {
            $data['full_image'] = 'full_2.jpeg';
        }

        return $data;
    }
}