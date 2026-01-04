<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('app');
});
Route::fallback(function () {
    return view('app');
});

Route::prefix('api')->group(function () {
    Route::get('configuration/details', [\App\Http\Controllers\ConfigurationController::class, 'getDetails']);

    Route::prefix('movies')->group(function () {
        Route::get('/genres', [\App\Http\Controllers\MoviesController::class, 'getGenres']);
        Route::get('/top5', [\App\Http\Controllers\MoviesController::class, 'top5']);
        Route::get('{id}', [\App\Http\Controllers\MoviesController::class, 'show']);
    });

    Route::prefix('tv')->group(function () {
        Route::get('/genres', [\App\Http\Controllers\TvController::class, 'getGenres']);
        Route::get('/top5', [\App\Http\Controllers\TvController::class, 'top5']);
        Route::get('{id}', [\App\Http\Controllers\TvController::class, 'show']);

    });
});
