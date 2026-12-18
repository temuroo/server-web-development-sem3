@extends('layouts.layout')

@section('title', 'Галерея')

@section('content')
    <h1>{{ $article['name'] }}</h1>
    <img class="full-image" src="{{ asset($article['full_image']) }}" alt="{{ $article['name'] }}">
    <p><a href="{{ route('json-news') }}">Вернуться к новостям</a></p>
@endsection
