<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class ArticleFactory extends Factory
{
    // Генерируем случайные данные для новости
    public function definition(): array
    {
        // Случайно выбираем пару изображений
        $number = $this->faker->numberBetween(1, 2);

        if ($number == 1) {
            $preview = 'preview.jpg';
            $full = 'full.jpeg';
        } else {
            $preview = 'preview_2.jpg';
            $full = 'full_2.jpeg';
        }

        // Формируем данные новости с помощью Faker
        return [
            'name' => $this->faker->sentence(5),
            'date' => $this->faker->date(),
            'preview_image' => $preview,
            'full_image' => $full,
            'shortDesc' => $this->faker->sentence(15),
            'desc' => $this->faker->paragraph(6)
        ];
    }
}