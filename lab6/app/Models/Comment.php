<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Comment extends Model
{
    use HasFactory;

    // Поля, разрешенные для массового заполнения
    protected $fillable = [
        'article_id',
        'author',
        'text'
    ];

    // Каждый комментарий относится к одной статье
    public function article()
    {
        return $this->belongsTo(Article::class);
    }
}