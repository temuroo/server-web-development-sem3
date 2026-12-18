@extends('layouts.layout')

@section('title', 'Редактирование статьи')

@section('content')
    <h1>Редактирование статьи</h1>
    <form method="POST" action="{{ route('articles.update', $article) }}">
        @csrf
        @method('PUT')
        @include('articles.fields')
        <button type="submit">Сохранить</button>
    </form>
    <p><a href="{{ route('articles.show', $article) }}">Отмена</a></p>
@endsection
