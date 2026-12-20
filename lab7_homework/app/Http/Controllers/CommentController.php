<?php

namespace App\Http\Controllers;

use App\Models\Article;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class CommentController extends Controller
{
    // Получаем статью и ее комментарии
    public function index(Article $article)
    {
        return view('galery', [
            'article' => $article->load('comments.user')
        ]);
    }

    // Создаем новый комментарий
    public function store(Request $request, Article $article)
    {
        Gate::authorize('create-comment');

        // Проверяем текст комментария
        $data = $request->validate([
            'text' => 'required|string|min:3|max:1000'
        ]);

        // Получаем текущего авторизованного пользователя
        $user = $request->user();

        // Сохраняем информацию об авторе
        $article->comments()->create([
            'user_id' => $user->id,
            'author' => $user->name,
            'text' => $data['text']
        ]);

        return redirect()->route('galery', $article->id)
            ->with('success', 'Комментарий добавлен');
    }

    // Открываем форму редактирования
    public function edit(Article $article, $comment)
    {
        $comment = $article->comments()->findOrFail($comment);

        // Проверяем право управления конкретным комментарием
        Gate::authorize('manage-comments', $comment);

        return view('comments.edit', [
            'article' => $article,
            'comment' => $comment
        ]);
    }

    // Обновляем комментарий
    public function update(Request $request,
                           Article $article,
                           $comment)
    {
        $comment = $article->comments()->findOrFail($comment);

        // Проверяем, является ли пользователь автором
        Gate::authorize('manage-comments', $comment);

        $data = $request->validate([
            'text' => 'required|string|min:3|max:1000'
        ]);

        // Обновляем только текст, не изменяя автора
        $comment->update($data);

        return redirect()->route('galery', $article->id)
            ->with('success', 'Комментарий обновлен');
    }

    // Удаляем комментарий
    public function destroy(Article $article, $comment)
    {
        $comment = $article->comments()->findOrFail($comment);

        // Проверяем право удаления конкретного комментария
        Gate::authorize('manage-comments', $comment);

        $comment->delete();

        return redirect()->route('galery', $article->id)
            ->with('success', 'Комментарий удален');
    }
}