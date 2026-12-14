{{-- Подключаем общий шаблон сайта --}}
@extends('layout')

@section('title', 'Главная')

@section('content')

    <h1>Новости</h1>

    {{-- Сообщение об успешном выполнении операции --}}
    @if (session('success'))
        <div class="success">
            {{ session('success') }}
        </div>
    @endif

    {{-- Переход к форме создания новости --}}
    <a class="btn" href="{{ route('articles.create') }}">
        Добавить новость
    </a>

    {{-- Выводим новости из базы данных --}}
    @forelse ($articles as $article)

        <div class="article">

            <h2>{{ $article->name }}</h2>

            <p class="date">{{ $article->date }}</p>

            <a href="{{ route('galery', $article->id) }}">
                <img
                    src="{{ asset($article->preview_image) }}"
                    alt="{{ $article->name }}"
                    class="preview-image"
                >
            </a>

            <p>{{ $article->shortDesc }}</p>

            {{-- Кнопки управления новостью --}}
            <div class="article-actions">

                <a class="btn"
                   href="{{ route('galery', $article->id) }}">
                    Подробнее
                </a>

                <a class="btn"
                   href="{{ route('articles.edit', $article->id) }}">
                    Редактировать
                </a>

                {{-- Форма удаления новости --}}
                <form class="delete-form"
                      action="{{ route('articles.destroy', $article->id) }}"
                      method="POST"
                      onsubmit="return confirm('Удалить новость?')">

                    @csrf
                    @method('DELETE')

                    <button class="delete-btn" type="submit">
                        Удалить
                    </button>

                </form>

            </div>

        </div>

    @empty

        <p>Новостей пока нет.</p>

    @endforelse

    {{-- Пагинация --}}
    @if ($articles->hasPages())

        <div class="pagination">

            @if (!$articles->onFirstPage())
                <a href="{{ $articles->previousPageUrl() }}">
                    Назад
                </a>
            @endif

            @for ($page = 1; $page <= $articles->lastPage(); $page++)

                <a href="{{ $articles->url($page) }}"
                   class="{{ $page == $articles->currentPage() ? 'active' : '' }}">

                    {{ $page }}

                </a>

            @endfor

            @if ($articles->hasMorePages())
                <a href="{{ $articles->nextPageUrl() }}">
                    Далее
                </a>
            @endif

        </div>

    @endif

@endsection