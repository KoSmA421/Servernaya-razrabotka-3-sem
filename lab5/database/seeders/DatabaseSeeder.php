<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Article;

class DatabaseSeeder extends Seeder
{
    // Наполняем базу данных тестовыми данными
    public function run(): void
    {
        // Создаем 10 случайных новостей
        Article::factory()->count(10)->create();
    }
}