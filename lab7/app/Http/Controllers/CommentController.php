<?php

namespace App\Http\Controllers;

use App\Models\Article;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class CommentController extends Controller
{
    // Получаем статью вместе с комментариями
    public function index(Article $article)
    {
        return view('galery', [
            'article' => $article->load('comments')
        ]);
    }

    // Создаем новый комментарий
    public function store(Request $request, Article $article)
    {
        // Проверяем право добавления комментария
        Gate::authorize('create-comment');

        $data = $request->validate([
            'author' => 'required|string|min:2|max:100',
            'text' => 'required|string|min:3|max:1000'
        ]);

        $article->comments()->create($data);

        return redirect()->route('galery', $article->id)
            ->with('success', 'Комментарий добавлен');
    }

    // Открываем форму редактирования комментария
    public function edit(Article $article, $comment)
    {
        // Ищем комментарий только в выбранной статье
        $comment = $article->comments()->findOrFail($comment);

        return view('comments.edit', [
            'article' => $article,
            'comment' => $comment
        ]);
    }

    // Обновляем комментарий
    public function update(Request $request, Article $article, $comment)
    {
        $comment = $article->comments()->findOrFail($comment);

        // Проверяем введенные данные
        $data = $request->validate([
            'author' => 'required|string|min:2|max:100',
            'text' => 'required|string|min:3|max:1000'
        ]);

        $comment->update($data);

        return redirect()->route('galery', $article->id)
            ->with('success', 'Комментарий обновлен');
    }

    // Удаляем выбранный комментарий
    public function destroy(Article $article, $comment)
    {
        $comment = $article->comments()->findOrFail($comment);

        $comment->delete();

        return redirect()->route('galery', $article->id)
            ->with('success', 'Комментарий удален');
    }
}