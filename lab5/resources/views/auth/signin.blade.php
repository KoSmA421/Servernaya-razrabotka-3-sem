{{-- Подключаем общий шаблон сайта --}}
@extends('layout')

@section('title', 'Регистрация')

@section('content')

    <h1>Регистрация</h1>

    {{-- Выводим ошибки при неправильном заполнении формы --}}
    @if ($errors->any())
        <div class="errors">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- Отправляем данные формы методом POST --}}
    <form action="{{ route('registration') }}" method="POST">

        {{-- Добавляем токен для защиты формы --}}
        @csrf

        <label for="name">Имя:</label>
        <input
            type="text"
            id="name"
            name="name"
            value="{{ old('name') }}"
        >

        <label for="email">Email:</label>
        <input
            type="email"
            id="email"
            name="email"
            value="{{ old('email') }}"
        >

        <label for="password">Пароль:</label>
        <input
            type="password"
            id="password"
            name="password"
        >

        {{-- Кнопка отправки формы --}}
        <button type="submit">Зарегистрироваться</button>

    </form>

@endsection