@extends('layouts.layout')

@section('title', 'Главная')

@section('content')
    <h1>Новости</h1>
    @foreach ($articles as $article)
        <article class="article">
            <a href="{{ route('galery', ['id' => $loop->iteration]) }}">
                <img class="preview" src="{{ asset($article['preview_image']) }}" alt="{{ $article['name'] }}">
            </a>
            <div>
                <time>{{ $article['date'] }}</time>
                <h2>{{ $article['name'] }}</h2>
                <p>{{ $article['shortDesc'] ?? \Illuminate\Support\Str::limit($article['desc'], 150) }}</p>
            </div>
        </article>
    @endforeach
@endsection
