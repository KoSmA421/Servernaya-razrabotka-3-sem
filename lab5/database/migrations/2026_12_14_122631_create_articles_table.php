<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    // Создаем таблицу новостей
    public function up(): void
    {
        Schema::create('articles', function (Blueprint $table) {

            $table->id();

            // Поля для хранения информации о новости
            $table->string('name');
            $table->date('date');
            $table->string('preview_image');
            $table->string('full_image');
            $table->text('shortDesc');
            $table->text('desc');

            // Дата создания и обновления записи
            $table->timestamps();
        });
    }

    // Удаляем таблицу при откате миграции
    public function down(): void
    {
        Schema::dropIfExists('articles');
    }
};