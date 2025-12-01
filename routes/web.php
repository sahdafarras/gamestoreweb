<?php

use App\Http\Controllers\Admin\GameController as AdminGameController;
use App\Http\Controllers\GameUserController;
use Illuminate\Support\Facades\Route;

// Public Routes
Route::get('/', function () {
    return view('welcome');
});

// Auth Routes (Breeze)
require __DIR__.'/auth.php';

// Admin Routes
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::resource('games', AdminGameController::class);
});

// Dashboard untuk semua user
Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth'])->name('dashboard');


// ===============================
// PUBLIC GAME ROUTES (USER BROWSER)
// ===============================

// ✔ PUBLIC BROWSE GAME LIST
Route::get('/games', [GameUserController::class, 'index'])->name('games.index');

// ✔ PUBLIC GAME DETAIL
Route::get('/games/{game}', [GameUserController::class, 'show'])->name('games.show');


// ===============================
// USER AUTHENTICATED ROUTES
// ===============================
Route::middleware(['auth'])->group(function () {

    // ✔ User Library
    Route::get('/library', [GameUserController::class, 'library'])->name('games.library');

    // ✔ User actions
    Route::post('/games/{game}/download', [GameUserController::class, 'download'])->name('games.download');
    Route::post('/games/{game}/payment', [GameUserController::class, 'payment'])->name('games.payment');
    Route::post('/games/{game}/rate', [GameUserController::class, 'rate'])->name('games.rate');
});
