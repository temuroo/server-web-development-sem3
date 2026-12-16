@extends('layouts.layout')

@section('title', 'Регистрация')

@section('content')
    <h1>Регистрация</h1>

    <form method="POST" action="{{ route('registration') }}">
        @csrf

        <label for="name">Имя</label>
        <input id="name" name="name" type="text" value="{{ old('name') }}" autocomplete="name" maxlength="255" required>
        @error('name')
            <p class="error">{{ $message }}</p>
        @enderror

        <label for="email">Email</label>
        <input id="email" name="email" type="email" value="{{ old('email') }}" autocomplete="email" maxlength="255" required>
        @error('email')
            <p class="error">{{ $message }}</p>
        @enderror

        <label for="password">Пароль</label>
        <input id="password" name="password" type="password" autocomplete="new-password" minlength="8" maxlength="72" required>
        @error('password')
            <p class="error">{{ $message }}</p>
        @enderror

        <button type="submit">Зарегистрироваться</button>
    </form>
@endsection
