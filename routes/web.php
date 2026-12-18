<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MainController;
use App\Http\Controllers\ArticleController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CommentController;
use App\Http\Controllers\NotificationController;

Route::get('/', [ArticleController::class, 'index'])->name('home');

// ЛР 2: исходный список из JSON и галерея сохранены.
Route::get('/json-news', [MainController::class, 'index'])->name('json-news');
Route::get('/galery/{id}', [MainController::class, 'galery'])
    ->whereNumber('id')->name('galery');

Route::get('/about', function () {
    return view('about');
})->name('about');

Route::get('/contacts', function () {
    $contacts = [
        ['name' => 'Электронная почта', 'value' => 'info@example.com'],
        ['name' => 'Город', 'value' => 'Москва'],
    ];

    return view('contacts', ['contacts' => $contacts]);
})->name('contacts');

Route::middleware('guest')->group(function () {
    Route::get('/signin', [AuthController::class, 'create'])->name('signin');
    Route::post('/signin', [AuthController::class, 'registration'])->name('registration');
    Route::get('/login', [AuthController::class, 'login'])->name('login');
    Route::post('/login', [AuthController::class, 'authenticate'])
        ->middleware('throttle:10,1')->name('authenticate');
});

// Гости читают новости; политики разрешают управление только модератору.
Route::middleware('auth:sanctum')->group(function () {
    Route::get('/notifications/{id}', [NotificationController::class, 'show'])->name('notifications.show');
    Route::get('/article/create', [ArticleController::class, 'create'])->name('articles.create');
    Route::post('/article', [ArticleController::class, 'store'])->name('articles.store');
    Route::get('/article/{article}/edit', [ArticleController::class, 'edit'])->name('articles.edit');
    Route::put('/article/{article}', [ArticleController::class, 'update'])->name('articles.update');
    Route::delete('/article/{article}', [ArticleController::class, 'destroy'])->name('articles.destroy');
    Route::post('/article/{article}/comments', [CommentController::class, 'store'])->name('comments.store');
    Route::get('/comments/moderation', [CommentController::class, 'index'])->name('comments.index');
    Route::patch('/comments/{comment}', [CommentController::class, 'approve'])->name('comments.approve');
    Route::delete('/comments/{comment}', [CommentController::class, 'destroy'])->name('comments.destroy');
});
Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

Route::get('/article/{article}', [ArticleController::class, 'show'])->middleware('article.view')->name('articles.show');
