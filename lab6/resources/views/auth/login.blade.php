@extends('layout')

@section('title', 'Авторизация')

@section('content')

    <h1>Авторизация</h1>

    @if (session('success'))
        <div class="success">
            {{ session('success') }}
        </div>
    @endif

    @if ($errors->any())
        <div class="errors">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('login.authenticate') }}"
          method="POST">

        @csrf

        <label for="email">Email:</label>
        <input type="email"
               id="email"
               name="email"
               value="{{ old('email') }}">

        <label for="password">Пароль:</label>
        <input type="password"
               id="password"
               name="password">

        <button type="submit">Войти</button>

        <p>
            Нет аккаунта?
            <a href="{{ route('signin') }}">
                Зарегистрироваться
            </a>
        </p>

    </form>

@endsection