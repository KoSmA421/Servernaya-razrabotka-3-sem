{{-- Подключаем общий шаблон сайта --}}
@extends('layout')

@section('title', 'Главная')

@section('content')

    <h1>Новости</h1>

    {{-- Перебираем массив новостей --}}
    @foreach ($articles as $id => $article)

        <div class="article">

            {{-- Название и дата новости --}}
            <h2>{{ $article['name'] }}</h2>

            <p class="date">{{ $article['date'] }}</p>

            {{-- При нажатии на картинку переходим в галерею --}}
            <a href="{{ route('galery', $id) }}">
                <img
                    src="{{ asset($article['preview_image']) }}"
                    alt="{{ $article['name'] }}"
                    class="preview-image"
                >
            </a>

            {{-- Если краткого описания нет, выводим полное --}}
            <p>
                {{ $article['shortDesc'] ?? $article['desc'] }}
            </p>

        </div>

    @endforeach

@endsection