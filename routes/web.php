<?php

use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Auth\RegisteredUserController;
use App\Http\Controllers\ChirpController;
use Illuminate\Support\Facades\Route;

Route::get('home', [ChirpController::class, 'index'])->name('home');

Route::middleware('guest')->group(function (): void {
    Route::get('register', [RegisteredUserController::class, 'create'])->name('register');
    Route::post('register', [RegisteredUserController::class, 'store'])->name('register.store');

    Route::get('login', [AuthenticatedSessionController::class, 'create'])->name('login');
    Route::post('login', [AuthenticatedSessionController::class, 'store'])->name('login.store');
});

Route::middleware('auth')->group(function (): void {
    Route::post('logout', [AuthenticatedSessionController::class, 'destroy'])->name('logout');

    Route::resource('chirps', ChirpController::class)
        ->only(['create', 'store', 'edit', 'update', 'destroy']);
    Route::post('chirps/{chirp}/like', [ChirpController::class, 'like'])->name('chirps.like');
});

Route::resource('chirps', ChirpController::class)->only(['index', 'show']);
