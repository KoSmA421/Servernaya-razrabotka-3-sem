@extends('layout')

@section('title', 'Контакты')

@section('content')
    <h1>Контакты</h1>

    <p>Наши контактные данные:</p>

    <ul>
        @foreach ($contacts as $name => $value)
            <li>{{ $name }}: {{ $value }}</li>
        @endforeach
    </ul>
@endsection