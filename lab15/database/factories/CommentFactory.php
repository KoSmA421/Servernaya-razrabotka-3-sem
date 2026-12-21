<?php

namespace Database\Factories;

use App\Models\Article;
use Illuminate\Database\Eloquent\Factories\Factory;

class CommentFactory extends Factory
{
    // Генерируем случайный комментарий
    public function definition(): array
    {
        return [

            // Статья, к которой относится комментарий
            'article_id' => Article::factory(),

            // Случайное имя пользователя
            'author' => $this->faker->name(),

            // Случайный текст комментария
            'text' => $this->faker->paragraph(2)

        ];
    }
}