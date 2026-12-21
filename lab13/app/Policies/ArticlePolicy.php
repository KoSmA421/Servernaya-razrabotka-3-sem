<?php

namespace App\Policies;

use App\Models\Article;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class ArticlePolicy
{
    // Проверяем право создания новости
    public function create(User $user): Response
    {
        return $user->hasRole('moderator')
            ? Response::allow()
            : Response::deny(
                'Создавать новости может только модератор.'
            );
    }

    // Проверяем право редактирования новости
    public function update(User $user, Article $article): Response
    {
        return $user->hasRole('moderator')
            ? Response::allow()
            : Response::deny(
                'Редактировать новости может только модератор.'
            );
    }

    // Проверяем право удаления новости
    public function delete(User $user, Article $article): Response
    {
        return $user->hasRole('moderator')
            ? Response::allow()
            : Response::deny(
                'Удалять новости может только модератор.'
            );
    }
}