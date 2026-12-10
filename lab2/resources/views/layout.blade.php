<!DOCTYPE html>
<html lang="ru">

<head>
    <meta charset="UTF-8">
    <title>@yield('title')</title>

    <style>
        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        header {
            background-color: #333;
            padding: 20px;
        }

        nav a {
            color: white;
            text-decoration: none;
            margin-right: 20px;
        }

        main {
            background-color: white;
            max-width: 900px;
            width: calc(100% - 60px);
            box-sizing: border-box;
            margin: 30px auto;
            padding: 30px;
            flex: 1;
        }

        footer {
            background-color: #333;
            color: white;
            text-align: center;
            padding: 20px;
        }

        /* Оформление блока новости */
        .article {
            padding: 20px 0;
            border-bottom: 1px solid #dddddd;
        }

        /* Убираем линию у последней новости */
        .article:last-child {
            border-bottom: none;
        }

        .article h2 {
            margin-top: 0;
        }

        /* Оформление даты */
        .date {
            color: #777777;
            font-size: 14px;
        }

        /* Размер изображения на главной странице */
        .preview-image {
            width: 300px;
            max-width: 100%;
            border-radius: 5px;
        }

        /* Изменение прозрачности при наведении */
        .preview-image:hover {
            opacity: 0.8;
        }

        /* Полноразмерное изображение в галерее */
        .full-image {
            max-width: 100%;
            height: auto;
            border-radius: 5px;
        }
    </style>
</head>

<body>

    <header>
        <nav>
            <a href="{{ route('home') }}">Главная</a>
            <a href="{{ route('about') }}">О нас</a>
            <a href="{{ route('contacts') }}">Контакты</a>
        </nav>
    </header>

    <main>
        @yield('content')
    </main>

    <footer>
        Косматов Анатолий Юрьевич, группа 251-321
    </footer>

</body>

</html>