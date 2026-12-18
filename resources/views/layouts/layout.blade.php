<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title')</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    <header>
        <nav aria-label="Основное меню">
            <a href="{{ route('home') }}">Главная</a>
            <a href="{{ route('about') }}">О нас</a>
            <a href="{{ route('contacts') }}">Контакты</a>
            <a href="{{ route('json-news') }}">Новости из JSON</a>
            @can('create', \App\Models\Article::class)
                <a href="{{ route('articles.create') }}">Создать новость</a>
            @endcan
            @can('moderate-comments')
                <a href="{{ route('comments.index') }}">Модерация комментариев</a>
            @endcan
            @guest
                <a href="{{ route('signin') }}">Регистрация</a>
                <a href="{{ route('login') }}">Вход</a>
            @else
                <span>{{ auth()->user()->name }}</span>
                @php($notifications = auth()->user()->unreadNotifications()->get())
                <details>
                    <summary>Уведомления ({{ $notifications->count() }})</summary>
                    @forelse ($notifications as $notification)
                        <p><a href="{{ route('notifications.show', $notification->id) }}">{{ $notification->data['name'] }}</a></p>
                    @empty
                        <p>Нет новых уведомлений.</p>
                    @endforelse
                </details>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit">Выход</button>
                </form>
            @endguest
        </nav>
    </header>

    <main>
        <div id="app"></div>
        @if (session('success'))
            <p class="success">{{ session('success') }}</p>
        @endif
        @yield('content')
    </main>

    <footer>Логунов Тимур Андреевич, группа 251-3210</footer>
</body>
</html>
