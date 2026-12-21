{{-- Подключаем общий шаблон сайта --}}
@extends('layout')

@section('title', 'Доступ запрещен')

@section('content')

    <div class="access-error">

        <h1>403 — Доступ запрещен</h1>

        {{-- Выводим сообщение из шлюза или политики --}}
        <p>
            {{ $exception->getMessage()
                ?: 'У вас недостаточно прав для выполнения действия.' }}
        </p>

        <a class="btn" href="{{ route('home') }}">
            Вернуться на главную
        </a>

    </div>

@endsection