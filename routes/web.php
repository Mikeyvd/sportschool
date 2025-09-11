<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\RoosterController;
use App\Http\Controllers\LessenController;
use App\Http\Controllers\ReserveringController;
use App\Http\Controllers\admin\UserController;
use App\Http\Middleware\AdminMiddleware;
use Illuminate\Support\Facades\Route;

// Homepage
Route::get('/', function () {
    return view('welcome');
});

// Dashboard
Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

// Routes voor ingelogde gebruikers
Route::middleware('auth')->group(function () {
    // Reserveringen
    Route::get('/reserveringen', [ReserveringController::class, 'index'])->name('reserveringen.index');
    Route::delete('/reserveringen/{reservering}', [ReserveringController::class, 'destroy'])->name('reserveringen.destroy');
    Route::post('/reserveringen', [ReserveringController::class, 'store'])->name('reserveringen.store');

    // Roosters
    Route::get('/roosters', [RoosterController::class, 'index'])->name('roosters.index');

    // Profiel
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// Routes alleen voor admins
Route::middleware(['auth', AdminMiddleware::class])->group(function () {
   Route::get('/admin/users', [UserController::class, 'index'])->name('admin.users');
   Route::get('/users/{user}/edit', [UserController::class, 'edit'])->name('users.edit');
   Route::patch('/users/{user}', [UserController::class, 'update'])->name('users.update');

    // Lessen aanmaken/bewerken door admins
    Route::get('/lessen/create', [LessenController::class, 'create'])->name('lessen.create');
    Route::post('/lessen', [LessenController::class, 'store'])->name('lessen.store');
});

// Resource route voor lessen (alleen bekijken/bewerken door ingelogde gebruikers)
Route::resource('lessen', LessenController::class)->except(['create', 'store'])->middleware('auth');

require __DIR__.'/auth.php';
