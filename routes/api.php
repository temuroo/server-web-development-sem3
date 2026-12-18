<?php

use App\Http\Controllers\API\AuthController;
use App\Http\Controllers\API\ArticleController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::post('/signin', [AuthController::class, 'registration']);
Route::post('/login', [AuthController::class, 'authenticate'])->middleware('throttle:10,1');

Route::get('/article', [ArticleController::class, 'index']);
Route::get('/article/{article}', [ArticleController::class, 'show'])->middleware('article.view');

Route::middleware('auth:sanctum')->group(function () {
    Route::get('/user', fn (Request $request) => $request->user());
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::post('/article', [ArticleController::class, 'store']);
    Route::match(['put', 'patch'], '/article/{article}', [ArticleController::class, 'update']);
    Route::delete('/article/{article}', [ArticleController::class, 'destroy']);
});
