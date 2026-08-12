<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PublicController;

Route::get('/', [PublicController::class, 'home'])->name('home');

Route::get('/utente', [PublicController::class, 'utente'])->name('utente')->middleware('auth');

