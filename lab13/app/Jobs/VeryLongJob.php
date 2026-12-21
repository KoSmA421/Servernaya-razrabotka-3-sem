<?php

namespace App\Jobs;

use App\Models\Article;
use App\Mail\ArticleCreatedMail;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Mail;

class VeryLongJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    // Храним статью и электронную почту получателя
    protected Article $article;
    protected string $email;

    // Получаем необходимые данные при создании задания
    public function __construct(Article $article, string $email)
    {
        $this->article = $article;
        $this->email = $email;
    }

    // Метод выполняется при обработке задания из очереди
    public function handle(): void
    {
        // Отправляем письмо модератору о новой статье
        Mail::to($this->email)
            ->send(new ArticleCreatedMail($this->article));
    }
}