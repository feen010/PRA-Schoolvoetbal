<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TournamentController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/toernooien', [TournamentController::class, 'index'])
    ->name('tournaments.index');

Route::get('/toernooien/aanmaken', [TournamentController::class, 'create'])
    ->name('tournaments.create');

Route::post('/toernooien', [TournamentController::class, 'store'])
    ->name('tournaments.store');