@extends('layouts.layout')

@section('title', 'Вход')

@section('content')
    <h1>Вход</h1>
    <form method="POST" action="{{ route('authenticate') }}">
        @csrf
        <label for="email">Email</label>
        <input id="email" name="email" type="email" autocomplete="email" value="{{ old('email') }}" required>
        @error('email') <p class="error">{{ $message }}</p> @enderror

        <label for="password">Пароль</label>
        <input id="password" name="password" type="password" autocomplete="current-password" required>
        @error('password') <p class="error">{{ $message }}</p> @enderror

        <button type="submit">Войти</button>
    </form>
@endsection
