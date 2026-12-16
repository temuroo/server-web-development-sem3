<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MainController;
use App\Http\Controllers\AuthController;

Route::get('/', [MainController::class, 'index'])->name('home');
Route::get('/galery/{id}', [MainController::class, 'galery'])
    ->whereNumber('id')->name('galery');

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

Route::get('/signin', [AuthController::class, 'create'])->name('signin');
Route::post('/signin', [AuthController::class, 'registration'])->name('registration');
