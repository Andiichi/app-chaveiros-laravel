<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;

// Public routes
Route::inertia('/', 'Welcome')->name('home');
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'store'])->name('login.store');
Route::get('/register', [AuthController::class, 'showRegisterForm'])->name('register');
Route::post('/register', [AuthController::class, 'register'])->name('register.store');

// Protected routes
Route::middleware('auth')->group(function () {
    Route::inertia('/criar', 'Criar')->name('criar');
    Route::post('/logout', [AuthController::class, 'destroy'])->name('logout');
});
