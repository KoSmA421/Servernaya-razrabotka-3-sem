<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Article;
use App\Models\Comment;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Создаем роли и модератора
        $this->call([
            RoleSeeder::class,
            ModeratorSeeder::class
        ]);

        // Создаем тестовые новости и комментарии
        Article::factory()
            ->count(10)
            ->has(Comment::factory()->count(2), 'comments')
            ->create();
    }
}