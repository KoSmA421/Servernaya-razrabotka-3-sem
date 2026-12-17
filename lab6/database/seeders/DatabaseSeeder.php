<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Article;
use App\Models\Comment;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        Article::factory()
            ->count(10)
            ->has(Comment::factory()->count(2), 'comments')
            ->create();
    }
}