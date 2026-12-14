<?php

namespace App\Http\Controllers;

use App\Models\Article;

class ArticleController extends Controller
{
    // Получаем все новости из базы данных
    public function index()
    {
        $articles = Article::all();

        // Передаем новости на главную страницу
        return view('home', ['articles' => $articles]);
    }

    // Получаем выбранную новость по ее ID
    public function galery($id)
    {
        // Ищем новость в базе данных
        // Если новость не найдена, возвращаем ошибку 404
        $article = Article::findOrFail($id);

        // Передаем данные на страницу галереи
        return view('galery', ['article' => $article]);
    }
}