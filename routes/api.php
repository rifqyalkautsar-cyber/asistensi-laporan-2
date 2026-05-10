<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

use App\Http\Controllers\GenreController;
use App\Http\Controllers\BookController;

Route::apiResource('genres', GenreController::class);
Route::apiResource('books', BookController::class);