<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Comment extends Model
{
    use HasFactory;

    protected $fillable = [
        'article_id',
        'user_id',
        'author',
        'text'
    ];

    // Комментарий принадлежит статье
    public function article()
    {
        return $this->belongsTo(Article::class);
    }

    // Комментарий принадлежит пользователю
    public function user()
    {
        return $this->belongsTo(User::class);
    }
    // Преобразуем статус модерации в логический тип
    protected $casts = [
        'is_approved' => 'boolean',
    ];
}