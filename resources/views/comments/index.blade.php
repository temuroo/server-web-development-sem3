@extends('layouts.layout')

@section('title', 'Модерация комментариев')

@section('content')
    <h1>Модерация комментариев</h1>
    @forelse ($comments as $comment)
        <article class="article">
            <div>
                <a href="{{ route('articles.show', $comment->article) }}">{{ $comment->article->name }}</a>
                <p><strong>{{ $comment->user->name }}</strong>: {{ $comment->text }}</p>
                <form method="POST" action="{{ route('comments.approve', $comment) }}">
                    @csrf
                    @method('PATCH')
                    <button type="submit">Принять</button>
                </form>
                <form method="POST" action="{{ route('comments.destroy', $comment) }}">
                    @csrf
                    @method('DELETE')
                    <button type="submit">Отклонить</button>
                </form>
            </div>
        </article>
    @empty
        <p>Нет комментариев для модерации.</p>
    @endforelse
@endsection
