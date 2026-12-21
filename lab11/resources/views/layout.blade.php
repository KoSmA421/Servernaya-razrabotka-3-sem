<!DOCTYPE html>
<html lang="ru">

<head>
    <meta charset="UTF-8">
    <title>@yield('title')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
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

        /* Оформление формы регистрации */
        form {
            max-width: 400px;
            margin: 20px auto;
        }

        /* Названия полей */
        form label {
            display: block;
            margin-bottom: 5px;
        }

        /* Поля ввода */
        form input {
            width: 100%;
            padding: 10px;
            margin-bottom: 20px;
            border: 1px solid #cccccc;
            border-radius: 5px;
            box-sizing: border-box;
        }

        /* Кнопка регистрации */
        form button {
            background-color: #333333;
            color: white;
            padding: 12px 20px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }

        form button:hover {
            background-color: #555555;
        }

        /* Блок с ошибками валидации */
        .errors {
            background-color: #ffe5e5;
            color: #b00020;
            padding: 10px;
            border-radius: 5px;
            margin-bottom: 20px;
        }

        /* Кнопки управления новостями */
        .btn {
            display: inline-block;
            background-color: #333333;
            color: white;
            text-decoration: none;
            padding: 10px 15px;
            border-radius: 5px;
        }

        .btn:hover {
            background-color: #555555;
        }

        /* Расположение кнопок в строку */
        .article-actions {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 10px;
        }

        /* Форма удаления */
        .delete-form {
            margin: 0;
            padding: 0;
            max-width: none;
        }

        .delete-form .delete-btn {
            background-color: #b83232;
            color: white;
            padding: 10px 15px;
        }

        .delete-form .delete-btn:hover {
            background-color: #922222;
        }

        /* Дополнительные поля формы */
        form textarea,
        form select {
            display: block;
            width: 100%;
            padding: 10px;
            margin-bottom: 20px;
            border: 1px solid #cccccc;
            border-radius: 5px;
            box-sizing: border-box;
            font-family: inherit;
        }

        /* Сообщение об успешной операции */
        .success {
            background-color: #e0f2e0;
            color: #267326;
            padding: 12px;
            margin-bottom: 20px;
            border-radius: 5px;
        }

        /* Оформление пагинации */
        .pagination {
            display: flex;
            justify-content: center;
            gap: 10px;
            margin-top: 30px;
        }

        .pagination a {
            padding: 8px 12px;
            border: 1px solid #cccccc;
            border-radius: 4px;
            color: #333333;
            text-decoration: none;
        }

        .pagination .active {
            background-color: #333333;
            color: white;
        }

        /* Оформление блока комментария */
        .comment {
            background-color: #f5f5f5;
            padding: 20px;
            margin-bottom: 15px;
            border-radius: 5px;
        }

        /* Имя автора комментария */
        .comment strong {
            font-size: 18px;
        }

        /* Перенос длинного текста */
        .comment p {
            overflow-wrap: anywhere;
        }

        /* Имя авторизованного пользователя */
        .user-name {
            color: white;
            margin-right: 15px;
        }

        /* Кнопка выхода в меню */
        .logout-form {
            display: inline-block;
            margin: 0;
            padding: 0;
        }

        .logout-form button {
            background-color: #b83232;
            padding: 8px 12px;
        }

        /* Страница ошибки доступа */
        .access-error {
            text-align: center;
            padding: 40px;
        }

        .access-error h1 {
            color: #b83232;
        }

        /* Предупреждение об ошибке отправки письма */
        .warning {
            background-color: #fff3cd;
            color: #856404;
            padding: 12px;
            margin-bottom: 20px;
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
            {{-- Показываем ссылку только при наличии права создания --}}
            @can('create', \App\Models\Article::class)

                <a href="{{ route('articles.create') }}">
                    Создать новость
                </a>
                {{-- Показываем вкладку только модератору --}}
                @can('moderate-comments')

                    <a href="{{ route('moderation.comments.index') }}">
                        Модерация
                    </a>

                @endcan

            @endcan


            @guest('web')

                <a href="{{ route('signin') }}">Регистрация</a>
                <a href="{{ route('login') }}">Войти</a>

            @endguest


            @auth('web')

                    <span class="user-name">

                        {{ Auth::guard('web')->user()->name }}

                        ({{ Auth::guard('web')->user()->hasRole('moderator')
                ? 'Модератор'
                : 'Читатель' }})

                    </span>


                    <form class="logout-form" action="{{ route('logout') }}" method="POST">

                        @csrf

                        <button type="submit">Выйти</button>

                    </form>

            @endauth
        </nav>
    </header>

    <main>
        @yield('content')
    </main>

    <footer>
        Косматов Анатолий Юрьевич, группа 251-321
    </footer>
    <!-- Контейнер для онлайн-уведомлений Vue -->
    <div id="app"></div>

</body>

</html>