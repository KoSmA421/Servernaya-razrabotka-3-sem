<?php

namespace App\Http\Middleware;

use App\Models\ArticleView;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class TrackArticleView
{
    public function handle(
        Request $request,
        Closure $next
    ): Response
    {
        // Передаём запрос дальше для обработки
        $response = $next($request);

        // Записываем только успешные GET-запросы
        if (
            $request->isMethod('GET') &&
            $response->getStatusCode() === 200
        ) {

            // Сохраняем URL просмотренной статьи
            ArticleView::create([
                'url' => $request->url(),
            ]);

        }

        // Возвращаем ответ пользователю
        return $response;
    }
}