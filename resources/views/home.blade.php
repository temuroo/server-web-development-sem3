@extends('layouts.layout')

@section('title', 'Главная')

@section('content')
    <h1>Новости</h1>
    @auth
        <p><a href="{{ route('articles.create') }}">Создать статью</a></p>
    @endauth

    @forelse ($articles as $article)
        <article class="article">
            <a href="{{ route('articles.show', $article) }}">
                <img class="preview" src="{{ asset($article->preview_image) }}" alt="{{ $article->name }}">
            </a>
            <div>
                <time>{{ $article->date->format('d.m.Y') }}</time>
                <h2><a href="{{ route('articles.show', $article) }}">{{ $article->name }}</a></h2>
                <p>{{ $article->shortDesc }}</p>
            </div>
        </article>
    @empty
        <p>Статей пока нет.</p>
    @endforelse

    {{ $articles->links('articles.pagination') }}
@endsection
