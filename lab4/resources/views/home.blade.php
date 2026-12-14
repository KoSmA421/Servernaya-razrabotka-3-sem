{{-- Подключаем общий шаблон сайта --}}
@extends('layout')

@section('title', 'Главная')

@section('content')

    <h1>Новости</h1>

    {{-- Перебираем новости из базы данных --}}
    @foreach ($articles as $article)

        <div class="article">

            {{-- Название и дата новости --}}
            <h2>{{ $article->name }}</h2>

            <p class="date">{{ $article->date }}</p>

            {{-- Переход в галерею по ID новости --}}
            <a href="{{ route('galery', $article->id) }}">
                <img
                    src="{{ asset($article->preview_image) }}"
                    alt="{{ $article->name }}"
                    class="preview-image"
                >
            </a>

            {{-- Краткое описание новости --}}
            <p>{{ $article->shortDesc }}</p>

        </div>

    @endforeach

@endsection