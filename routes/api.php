<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\VideoPostController;
use App\Http\Controllers\NewsController;
use App\Http\Controllers\CommentController;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

// Контент
Route::post('/news', [NewsController::class, 'store']);
Route::get('/news/{id}', [NewsController::class, 'show']);
Route::post('/videos', [VideoPostController::class, 'store']);
Route::get('/videos/{id}', [VideoPostController::class, 'show']);

// Комментарии
Route::apiResource('comments', CommentController::class)->only(['store', 'update', 'destroy']);
