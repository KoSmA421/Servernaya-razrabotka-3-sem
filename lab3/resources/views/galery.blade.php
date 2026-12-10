{{-- Подключаем общий шаблон сайта --}}
@extends('layout')

@section('title', 'Галерея')

@section('content')

    {{-- Выводим название и дату выбранной новости --}}
    <h1>{{ $article['name'] }}</h1>

    <p class="date">{{ $article['date'] }}</p>

    {{-- Выводим изображение в полном размере --}}
    <img
        src="{{ asset($article['full_image']) }}"
        alt="{{ $article['name'] }}"
        class="full-image"
    >

    {{-- Полное описание новости --}}
    <p>{{ $article['desc'] }}</p>

    {{-- Ссылка для возврата на главную страницу --}}
    <a href="{{ route('home') }}">
        Вернуться к новостям
    </a>

@endsection