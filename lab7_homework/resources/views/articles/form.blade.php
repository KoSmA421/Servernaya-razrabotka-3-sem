{{-- Подключаем общий шаблон --}}
@extends('layout')

@section('title', 'Управление новостью')

@section('content')

    {{-- Проверяем, создаем новость или редактируем --}}
    <h1>
        {{ $article->exists ? 'Редактирование новости' : 'Добавление новости' }}
    </h1>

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

    {{-- Выбираем маршрут в зависимости от операции --}}
    <form action="{{ $article->exists
        ? route('articles.update', $article->id)
        : route('articles.store') }}"
        method="POST">

        @csrf

        {{-- При редактировании используем метод PUT --}}
        @if ($article->exists)
            @method('PUT')
        @endif

        <label for="name">Заголовок:</label>
        <input type="text"
               id="name"
               name="name"
               value="{{ old('name', $article->name) }}">

        <label for="date">Дата публикации:</label>
        <input type="date"
               id="date"
               name="date"
               value="{{ old('date', $article->date) }}">

        <label for="shortDesc">Краткое описание:</label>
        <textarea id="shortDesc"
                  name="shortDesc"
                  rows="3">{{ old('shortDesc', $article->shortDesc) }}</textarea>

        <label for="desc">Полное описание:</label>
        <textarea id="desc"
                  name="desc"
                  rows="6">{{ old('desc', $article->desc) }}</textarea>

        {{-- Выбираем изображение из существующих файлов --}}
        <label for="preview_image">Изображение:</label>

        <select id="preview_image" name="preview_image">

            <option value="preview.jpg"
                @selected(old('preview_image', $article->preview_image) == 'preview.jpg')>
                Тигры
            </option>

            <option value="preview_2.jpg"
                @selected(old('preview_image', $article->preview_image) == 'preview_2.jpg')>
                Автомобиль
            </option>

        </select>

        <button type="submit">Сохранить</button>

        <a href="{{ route('home') }}">Отмена</a>

    </form>

@endsection