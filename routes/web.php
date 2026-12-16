<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('home');
})->name('home');

Route::get('/about', function () {
    return view('about');
})->name('about');

// Передаём массив контактов в представление.
Route::get('/contacts', function () {
    $contacts = [
        ['name' => 'Электронная почта', 'value' => 'info@example.com'],
        ['name' => 'Город', 'value' => 'Москва'],
    ];

    return view('contacts', ['contacts' => $contacts]);
})->name('contacts');
