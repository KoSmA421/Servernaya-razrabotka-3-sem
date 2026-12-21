<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ArticleView extends Model
{
    use HasFactory;

    // Указываем таблицу для хранения просмотров
    protected $table = 'article_views';

    // Разрешаем массовое заполнение поля url
    protected $fillable = [
        'url',
    ];
}