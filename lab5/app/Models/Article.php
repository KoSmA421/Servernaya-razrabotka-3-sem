<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Article extends Model
{
    // Подключаем возможность использования фабрики
    use HasFactory;

    // Поля, разрешенные для массового заполнения
    protected $fillable = [
        'name',
        'date',
        'preview_image',
        'full_image',
        'shortDesc',
        'desc'
    ];
}