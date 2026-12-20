<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Role;
use App\Models\User;

class RoleSeeder extends Seeder
{
    public function run(): void
    {
        // Создаем роль модератора
        Role::firstOrCreate([
            'name' => 'moderator'
        ]);

        // Создаем роль читателя
        $reader = Role::firstOrCreate([
            'name' => 'reader'
        ]);

        // Назначаем роль читателя существующим пользователям
        User::whereNull('role_id')->update([
            'role_id' => $reader->id
        ]);
    }
}