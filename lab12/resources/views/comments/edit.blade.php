{{-- Подключаем общий шаблон --}}
@extends('layout')

@section('title', 'Редактирование комментария')

@section('content')

    <h1>Редактирование комментария</h1>

    {{-- Отображаем ошибки валидации --}}
    @if ($errors->any())
        <div class="errors">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('articles.comments.update', [$article->id, $comment->id]) }}"
          method="POST">

        @csrf
        @method('PUT')

        {{-- Автор комментария не изменяется --}}
        <p>
            Автор: {{ $comment->user?->name ?? $comment->author }}
        </p>

        <label for="text">Комментарий:</label>

        <textarea id="text"
                  name="text"
                  rows="5">{{ old('text', $comment->text) }}</textarea>

        <button type="submit">Сохранить</button>

        <a href="{{ route('galery', $article->id) }}">
            Отмена
        </a>

    </form>

@endsection