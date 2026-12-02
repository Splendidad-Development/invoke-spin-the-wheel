<?php

use App\Http\Controllers\GameController;
use App\Http\Controllers\PlayerController;
use App\Http\Controllers\SpinController;
use App\Http\Middleware\EnsureGameBelongsToDevice;
use Illuminate\Support\Facades\Route;

Route::get('/', [GameController::class, 'welcome'])->name('game.welcome');
Route::post('/play', [GameController::class, 'start'])->name('game.start');

// Restart stays outside the guard: on another device's game it simply goes back to the first page.
Route::post('/games/{game}/restart', [GameController::class, 'restart'])->name('game.restart');

Route::middleware(EnsureGameBelongsToDevice::class)->group(function () {
    Route::get('/games/{game}', [GameController::class, 'show'])->name('game.show');
    Route::post('/games/{game}/spins', [SpinController::class, 'store'])->name('spins.store');
    Route::put('/games/{game}/players', [PlayerController::class, 'update'])->name('players.update');
});
