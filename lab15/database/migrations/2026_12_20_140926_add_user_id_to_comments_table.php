<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // Добавляем связь комментария с пользователем
        DB::statement(
            'ALTER TABLE comments ADD COLUMN user_id INTEGER
            REFERENCES users(id) ON DELETE SET NULL'
        );
    }

    public function down(): void
    {
        // Удаляем поле автора при откате миграции
        DB::statement(
            'ALTER TABLE comments DROP COLUMN user_id'
        );
    }
};