<?php

namespace App\Providers;

use App\Models\Article;
use App\Models\User;
use App\Models\Comment;
use App\Policies\ArticlePolicy;
use Illuminate\Auth\Access\Response;
use Illuminate\Support\Facades\Gate;
use Illuminate\Foundation\Support\Providers\AuthServiceProvider
as ServiceProvider;

class AuthServiceProvider extends ServiceProvider
{
    protected $policies = [
        Article::class => ArticlePolicy::class
    ];

    public function boot(): void
    {
        // Модератор может выполнять любые действия
        Gate::before(function (User $user, string $ability) {

            if ($user->hasRole('moderator')) {
                return true;
            }

            return null;
        });

        // Читатели могут добавлять комментарии
        Gate::define('create-comment', function (User $user) {

            return $user->hasRole('reader')
                ? Response::allow()
                : Response::deny(
                    'У вас нет права добавлять комментарии.'
                );
        });

        // Проверяем, принадлежит ли комментарий пользователю
        Gate::define(
            'manage-comments',
            function (User $user, Comment $comment) {

                if (
                    $user->hasRole('reader')
                    && $user->id === $comment->user_id
                ) {

                    return Response::allow();
                }

                return Response::deny(
                    'Вы можете управлять только своими комментариями.'
                );
            }
        );
        // Проверяем право доступа к модерации комментариев
        Gate::define('moderate-comments', function (User $user) {

            return $user->role?->name === 'moderator';

        });
    }

}