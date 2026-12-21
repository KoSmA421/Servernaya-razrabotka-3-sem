<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('article_views', function (Blueprint $table) {

            $table->id();

            // Храним URL просмотренной статьи
            $table->text('url');

            // Храним дату и время просмотра
            $table->timestamps();

            // Ускоряем поиск записей по дате
            $table->index('created_at');

        });
    }

    public function down(): void
    {
        // Удаляем таблицу при откате миграции
        Schema::dropIfExists('article_views');
    }
};