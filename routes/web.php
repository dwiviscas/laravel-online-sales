<?php

use App\Http\Controllers\AuthController;
use Illuminate\Support\Facades\Route;

// Route sementara, diganti di M4 dan M7
Route::get('/', fn () => view('layouts.app'))->name('shop.index');
Route::get('/admin', fn () => 'Dashboard admin')
    ->middleware(['auth', 'role:admin'])->name('admin.dashboard');

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.store');
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.store');
});

Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');