<?php

namespace App\Events;

use App\Models\Article;
use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class NewArticleEvent implements ShouldBroadcast
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    // Храним информацию о созданной статье
    public Article $article;

    // Получаем статью при создании события
    public function __construct(Article $article)
    {
        $this->article = $article;
    }

    // Указываем публичный канал вещания
    public function broadcastOn(): array
    {
        return [
            new Channel('test'),
        ];
    }

    // Определяем данные, передаваемые клиенту
    public function broadcastWith(): array
    {
        return [
            'article' => [
                'id' => $this->article->id,
                'name' => $this->article->name,

                // Формируем ссылку на страницу статьи
                'url' => route('galery', $this->article, false),
            ],
        ];
    }
}