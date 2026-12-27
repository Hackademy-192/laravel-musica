<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SongController;
use App\Http\Controllers\ArticleController;

Route::get('/', [SongController::class, 'index'])->name('songs.index');
Route::get('/carica', [SongController::class, 'create'])->name('songs.create');
Route::post('/carica', [SongController::class, 'store'])->name('songs.store');

Route::get('/articoli', [ArticleController::class, 'index'])->name('articles.index');
Route::get('/articoli/crea', [ArticleController::class, 'create'])->name('articles.create');
Route::post('/articoli', [ArticleController::class, 'store'])->name('articles.store');