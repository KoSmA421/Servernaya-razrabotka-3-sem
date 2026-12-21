<?php

namespace App\Http\Controllers;

class MainController extends Controller
{
    // Метод для отображения главной страницы
    public function index()
    {
        // Читаем данные из JSON-файла
        $json = file_get_contents(public_path('articles.json'));

        // Преобразуем JSON в массив PHP
        $articles = json_decode($json, true);

        // Передаем массив новостей в шаблон главной страницы
        return view('home', ['articles' => $articles]);
    }

    // Метод для просмотра выбранной новости
    public function galery($id)
    {
        // Получаем данные из файла
        $json = file_get_contents(public_path('articles.json'));
        $articles = json_decode($json, true);

        // Проверяем, существует ли новость с таким индексом
        if (!isset($articles[$id])) {
            abort(404);
        }

        // Передаем выбранную новость на страницу галереи
        return view('galery', ['article' => $articles[$id]]);
    }
}