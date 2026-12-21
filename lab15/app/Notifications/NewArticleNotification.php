<?php

namespace App\Notifications;

use App\Models\Article;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class NewArticleNotification extends Notification
{
    use Queueable;

    // Храним информацию о новой статье
    protected Article $article;

    // Получаем статью при создании уведомления
    public function __construct(Article $article)
    {
        $this->article = $article;
    }

    // Определяем канал доставки уведомления
    public function via(object $notifiable): array
    {
        // Уведомление будет сохраняться в базе данных
        return ['database'];
    }

    // Определяем данные для сохранения в БД
    public function toDatabase(object $notifiable): array
    {
        return [
            'article_id' => $this->article->id,
            'article_name' => $this->article->name,
            'message' => 'Добавлена новая статья',
        ];
    }
}