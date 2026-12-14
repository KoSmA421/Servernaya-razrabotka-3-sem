{{-- Подключаем общий шаблон сайта --}}
@extends('layout')

@section('title', 'Галерея')

@section('content')

    {{-- Название и дата выбранной новости --}}
    <h1>{{ $article->name }}</h1>

    <p class="date">{{ $article->date }}</p>

    {{-- Вывод полноразмерного изображения --}}
    <img
        src="{{ asset($article->full_image) }}"
        alt="{{ $article->name }}"
        class="full-image"
    >

    {{-- Полное описание новости --}}
    <p>{{ $article->desc }}</p>

    {{-- Возвращаемся к списку новостей --}}
    <a href="{{ route('home') }}">
        Вернуться к новостям
    </a>

@endsection