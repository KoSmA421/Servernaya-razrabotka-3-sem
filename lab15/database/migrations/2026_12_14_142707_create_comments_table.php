<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    // Создаем таблицу комментариев
    public function up(): void
    {
        Schema::create('comments', function (Blueprint $table) {

            $table->id();

            // Связь комментария со статьей
            // При удалении статьи удаляются ее комментарии
            $table->foreignId('article_id')
                ->constrained('articles')
                ->cascadeOnDelete();

            // Имя автора и текст комментария
            $table->string('author');
            $table->text('text');

            $table->timestamps();
        });
    }

    // Удаляем таблицу при откате миграции
    public function down(): void
    {
        Schema::dropIfExists('comments');
    }
};