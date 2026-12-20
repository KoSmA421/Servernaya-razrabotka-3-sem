<!DOCTYPE html>
<html lang="ru">

<head>
    <meta charset="UTF-8">
    <title>Новая статья</title>
</head>

<body style="font-family: Arial, sans-serif;
             background-color: #f2f2f2;
             padding: 20px;">

    <div style="max-width: 600px;
                background-color: white;
                padding: 25px;
                margin: 0 auto;">

        <h1>Новая статья на сайте</h1>

        <p>Здравствуйте, модератор!</p>

        <p>На сайте была опубликована новая статья.</p>

        <hr>

        {{-- Выводим данные полученной статьи --}}
        <h2>{{ $article->name }}</h2>

        <p>
            <strong>Дата публикации:</strong>
            {{ $article->date }}
        </p>

        <p>{{ $article->shortDesc }}</p>

        <p>
            <a href="{{ route('galery', $article->id) }}"
               style="background-color: #333333;
                      color: white;
                      padding: 12px 20px;
                      text-decoration: none;
                      border-radius: 5px;
                      display: inline-block;">

                Посмотреть статью

            </a>
        </p>

        <hr>

        <p>С уважением, администрация новостного сайта.</p>

        <p style="color: gray; font-size: 12px;">
            Это автоматическое уведомление.
        </p>

    </div>

</body>
</html>