<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // Создаем таблицу ролей
        Schema::create('roles', function (Blueprint $table) {
            $table->id();
            $table->string('name')->unique();
            $table->timestamps();
        });

        // Добавляем внешний ключ роли в таблицу пользователей
        DB::statement(
            'ALTER TABLE users ADD COLUMN role_id INTEGER REFERENCES roles(id)'
        );
    }

    public function down(): void
    {
        // Удаляем связь пользователя с ролью
        DB::statement(
            'ALTER TABLE users DROP COLUMN role_id'
        );

        Schema::dropIfExists('roles');
    }
};