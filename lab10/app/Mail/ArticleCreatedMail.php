<?php

namespace App\Mail;

use App\Models\Article;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class ArticleCreatedMail extends Mailable
{
    use Queueable, SerializesModels;

    // Храним данные созданной статьи
    public Article $article;

    // Получаем статью при создании письма
    public function __construct(Article $article)
    {
        $this->article = $article;
    }

    // Формируем почтовое сообщение
    public function build()
    {
        return $this
            ->subject('На сайте опубликована новая статья')
            ->view('emails.article-created');
    }
}