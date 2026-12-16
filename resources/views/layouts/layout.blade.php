<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title')</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>
    <header>
        <nav aria-label="Основное меню">
            <a href="{{ route('home') }}">Главная</a>
            <a href="{{ route('about') }}">О нас</a>
            <a href="{{ route('contacts') }}">Контакты</a>
            <a href="{{ route('signin') }}">Регистрация</a>
        </nav>
    </header>

    <main>
        @yield('content')
    </main>

    <footer>Логунов Тимур Андреевич, группа 251-3210</footer>
</body>
</html>
