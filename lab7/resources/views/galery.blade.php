{{-- Подключаем общий шаблон --}}
@extends('layout')

@section('title', 'Галерея')

@section('content')

    {{-- Информация о новости --}}
    <h1>{{ $article->name }}</h1>

    <p class="date">{{ $article->date }}</p>

    <img
        src="{{ asset($article->full_image) }}"
        alt="{{ $article->name }}"
        class="full-image"
    >

    <p>{{ $article->desc }}</p>

    <a href="{{ route('home') }}">
        Вернуться к новостям
    </a>

    <hr>

    <h2>Комментарии ({{ $article->comments->count() }})</h2>

    {{-- Сообщение об успешной операции --}}
    @if (session('success'))
        <div class="success">
            {{ session('success') }}
        </div>
    @endif

    {{-- Вывод ошибок валидации --}}
    @if ($errors->any())
        <div class="errors">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- Перебираем комментарии выбранной статьи --}}
    @forelse ($article->comments as $comment)

        <div class="comment">

            <strong>{{ $comment->author }}</strong>

            <p class="date">
                {{ $comment->created_at->format('d.m.Y H:i') }}
            </p>

            <p>{{ $comment->text }}</p>

            {{-- Управление комментариями только для модератора --}}
            @can('manage-comments')

                <div class="article-actions">

                    {{-- Редактирование комментария --}}
                    <a class="btn"
                       href="{{ route('articles.comments.edit', [$article->id, $comment->id]) }}">
                        Редактировать
                    </a>

                    {{-- Удаление комментария --}}
                    <form class="delete-form"
                          method="POST"
                          action="{{ route('articles.comments.destroy', [$article->id, $comment->id]) }}"
                          onsubmit="return confirm('Удалить комментарий?')">

                        @csrf
                        @method('DELETE')

                        <button class="delete-btn" type="submit">
                            Удалить
                        </button>

                    </form>

                </div>

            @endcan

        </div>

    @empty

        <p>Пока нет комментариев.</p>

    @endforelse

    {{-- Добавление комментария для пользователей с соответствующим правом --}}
    @can('create-comment')

        <h2>Оставить комментарий</h2>

        <form action="{{ route('articles.comments.store', $article->id) }}"
              method="POST">

            @csrf

            <label for="author">Ваше имя:</label>
            <input type="text"
                   id="author"
                   name="author"
                   value="{{ old('author') }}">

            <label for="text">Комментарий:</label>
            <textarea id="text"
                      name="text"
                      rows="4">{{ old('text') }}</textarea>

            <button type="submit">Отправить</button>

        </form>

    @endcan

    {{-- Предлагаем гостю войти в аккаунт --}}
    @guest('web')

        <p>
            Чтобы оставить комментарий,
            <a href="{{ route('login') }}">войдите в аккаунт</a>.
        </p>

    @endguest

@endsection