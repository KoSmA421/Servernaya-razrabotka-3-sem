@extends('layout')

@section('title', 'Регистрация')

@section('content')

    <h1>Регистрация</h1>

    @if ($errors->any())
        <div class="errors">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('registration') }}" method="POST">

        @csrf

        <label for="name">Имя:</label>
        <input type="text"
               id="name"
               name="name"
               value="{{ old('name') }}">

        <label for="email">Email:</label>
        <input type="email"
               id="email"
               name="email"
               value="{{ old('email') }}">

        <label for="password">Пароль:</label>
        <input type="password"
               id="password"
               name="password">

        <button type="submit">Зарегистрироваться</button>

        <p>
            Уже есть аккаунт?
            <a href="{{ route('login') }}">Войти</a>
        </p>

    </form>

@endsection