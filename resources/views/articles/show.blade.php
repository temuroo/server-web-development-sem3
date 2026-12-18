@extends('layouts.layout')

@section('title', $article->name)

@section('content')
    <h1>{{ $article->name }}</h1>
    <p><time>{{ $article->date->format('d.m.Y') }}</time></p>
    <img class="full-image" src="{{ asset($article->full_image) }}" alt="{{ $article->name }}">
    <p class="article-text">{{ $article->desc }}</p>
    @can('update', $article)
        <p><a href="{{ route('articles.edit', $article) }}">Редактировать</a></p>
        <form method="POST" action="{{ route('articles.destroy', $article) }}" onsubmit="return confirm('Удалить статью?')">
            @csrf
            @method('DELETE')
            <button type="submit">Удалить</button>
        </form>
    @endcan
    <h2>Комментарии</h2>
    @forelse ($article->approvedComments as $comment)
        <p><strong>{{ $comment->user->name }}</strong>: {{ $comment->text }}</p>
        @can('moderate-comments')
            <form method="POST" action="{{ route('comments.destroy', $comment) }}">
                @csrf
                @method('DELETE')
                <button type="submit">Удалить комментарий</button>
            </form>
        @endcan
    @empty
        <p>Комментариев пока нет.</p>
    @endforelse
    @auth
        <form method="POST" action="{{ route('comments.store', $article) }}">
            @csrf
            <label for="text">Комментарий</label>
            <textarea name="text" id="text" required maxlength="2000">{{ old('text') }}</textarea>
            @error('text') <p class="error">{{ $message }}</p> @enderror
            <button type="submit">Добавить комментарий</button>
        </form>
    @else
        <p><a href="{{ route('login') }}">Войдите</a>, чтобы добавить комментарий.</p>
    @endauth
    <p><a href="{{ route('home') }}">К списку новостей</a></p>
@endsection
