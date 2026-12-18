@extends('layouts.layout')

@section('title', 'Создание статьи')

@section('content')
    <h1>Создание статьи</h1>
    <form method="POST" action="{{ route('articles.store') }}">
        @csrf
        @include('articles.fields')
        <button type="submit">Создать</button>
    </form>
    <p><a href="{{ route('home') }}">Отмена</a></p>
@endsection
