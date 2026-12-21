<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('comments', function (Blueprint $table) {

            // Поле отвечает за статус модерации комментария
            // false - ожидает проверки
            // true - одобрен модератором
            $table->boolean('is_approved')->default(false);

        });
    }

    public function down(): void
    {
        Schema::table('comments', function (Blueprint $table) {

            // Удаляем поле при откате миграции
            $table->dropColumn('is_approved');

        });
    }
};