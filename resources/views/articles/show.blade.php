@extends('layouts.layout')

@section('title', $article->name)

@section('content')
    <h1>{{ $article->name }}</h1>
    <p><time>{{ $article->date->format('d.m.Y') }}</time></p>
    <img class="full-image" src="{{ asset($article->full_image) }}" alt="{{ $article->name }}">
    <p class="article-text">{{ $article->desc }}</p>
    @auth
        <p><a href="{{ route('articles.edit', $article) }}">Редактировать</a></p>
        <form method="POST" action="{{ route('articles.destroy', $article) }}" onsubmit="return confirm('Удалить статью?')">
            @csrf
            @method('DELETE')
            <button type="submit">Удалить</button>
        </form>
    @endauth
    <p><a href="{{ route('home') }}">К списку новостей</a></p>
@endsection
