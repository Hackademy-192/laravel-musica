<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SongController;

Route::get('/', [SongController::class, 'index'])->name('songs.index');
Route::get('/carica', [SongController::class, 'create'])->name('songs.create');
Route::post('/carica', [SongController::class, 'store'])->name('songs.store');