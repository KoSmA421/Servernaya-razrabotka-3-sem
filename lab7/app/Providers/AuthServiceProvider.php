<?php

namespace App\Providers;

use App\Models\Article;
use App\Models\User;
use App\Policies\ArticlePolicy;
use Illuminate\Auth\Access\Response;
use Illuminate\Support\Facades\Gate;
use Illuminate\Foundation\Support\Providers\AuthServiceProvider
    as ServiceProvider;

class AuthServiceProvider extends ServiceProvider
{
    // Связываем модель Article с ее политикой
    protected $policies = [
        Article::class => ArticlePolicy::class
    ];

    public function boot(): void
    {
        // Модератор проходит проверку раньше остальных шлюзов
        Gate::before(function (User $user, string $ability) {

            if ($user->hasRole('moderator')) {
                return true;
            }

            // Продолжаем стандартную проверку прав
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

        // Управление комментариями доступно только модератору
        Gate::define('manage-comments', function (User $user) {

            return Response::deny(
                'Редактировать и удалять комментарии может только модератор.'
            );
        });
    }
}