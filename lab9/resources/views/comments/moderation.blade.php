@extends('layout')

@section('title', 'Модерация комментариев')

@section('content')

    <h1>Модерация комментариев</h1>

    {{-- Перебираем комментарии, ожидающие проверки --}}
    @forelse($comments as $comment)

        <div style="border-bottom: 1px solid #ccc; padding: 20px 0;">

            <p>
                <strong>Статья:</strong>
                {{ $comment->article->name }}
            </p>

            <p>
                <strong>Автор:</strong>
                {{ $comment->author }}
            </p>

            <p>
                <strong>Комментарий:</strong>
                {{ $comment->text }}
            </p>

            <p style="color: orange;">
                Ожидает модерации
            </p>

            <div style="display: flex; gap: 10px;">

                {{-- Форма одобрения комментария --}}
                <form method="POST"
                      action="{{ route('moderation.comments.approve', $comment) }}">

                    @csrf
                    @method('PATCH')

                    <button type="submit"
                            style="background: #218838; color: white; padding: 10px; border: 0;">
                        Принять
                    </button>

                </form>

                {{-- Форма удаления комментария --}}
                <form method="POST"
                      action="{{ route('moderation.comments.reject', $comment) }}">

                    @csrf
                    @method('DELETE')

                    <button type="submit"
                            style="background: #c82333; color: white; padding: 10px; border: 0;">
                        Отклонить
                    </button>

                </form>

            </div>

        </div>

    @empty

        {{-- Если непроверенных комментариев нет --}}
        <p>Нет комментариев, ожидающих модерации.</p>

    @endforelse

@endsection