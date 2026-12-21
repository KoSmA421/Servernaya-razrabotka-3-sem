<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Article extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'date',
        'preview_image',
        'full_image',
        'shortDesc',
        'desc'
    ];

    // Одна статья может иметь много комментариев
    public function comments()
    {
        return $this->hasMany(Comment::class);
    }
}