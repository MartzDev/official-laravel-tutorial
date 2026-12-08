<?php

use App\Http\Controllers\ChirpController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('home', [ChirpController::class, 'index'])->name('home');

Route::resource('chirps', ChirpController::class);
Route::post('chirps/{chirp}/like', [ChirpController::class, 'like'])->name('chirps.like');
