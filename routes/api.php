<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

// Защищённый маршрут для проверки Sanctum.
Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});
