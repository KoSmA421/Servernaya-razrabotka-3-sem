<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Notifications\NewArticleNotification;
use Illuminate\Http\Request;

class NotificationController extends Controller
{
    // Открываем статью и отмечаем уведомление прочитанным
    public function read(Request $request, string $notification)
    {
        // Получаем пользователя текущей сессии
        $user = $request->user();

        // Ищем уведомление только среди уведомлений
        // текущего пользователя
        $notification = $user->notifications()
            ->where('type', NewArticleNotification::class)
            ->findOrFail($notification);

        // Получаем статью по ID из данных уведомления
        $article = Article::find(
            $notification->data['article_id']
        );

        // Отмечаем уведомление прочитанным
        $notification->markAsRead();

        // Проверяем, существует ли статья
        if (!$article) {

            return redirect()
                ->route('home')
                ->with('warning', 'Статья была удалена');
        }

        // Перенаправляем пользователя на страницу статьи
        return redirect()->route('galery', $article);
    }
}
