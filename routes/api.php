<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MusicaController;

Route::get('/musicas', [MusicaController::class, 'index']);

Route::post('/musicas', [MusicaController::class, 'store']);

Route::get('/musicas/{id}', [MusicaController::class, 'show']);

Route::put('/musicas/{id}', [MusicaController::class, 'update']);

Route::delete('/musicas/{id}', [MusicaController::class, 'destroy']);