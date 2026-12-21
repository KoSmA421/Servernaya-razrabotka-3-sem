<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use App\Models\Role;
use App\Models\User;

class ModeratorSeeder extends Seeder
{
    public function run(): void
    {
        // Получаем роль модератора
        $role = Role::where('name', 'moderator')->firstOrFail();

        // Проверяем, существует ли учетная запись
        $user = User::where('email', 'moderator@example.com')->first();

        if ($user) {
            if (!$user->hasRole('moderator')) {
                throw new \RuntimeException(
                    'Email модератора уже занят другим пользователем'
                );
            }

            return;
        }

        // Генерируем пароль для нового модератора
        $password = Str::random(20);

        User::create([
            'name' => 'Модератор',
            'email' => 'moderator@example.com',
            'password' => Hash::make($password),
            'role_id' => $role->id
        ]);

        // Показываем пароль при первом создании аккаунта
        $this->command->info('Пароль модератора: ' . $password);
    }
}