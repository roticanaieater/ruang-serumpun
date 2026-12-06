<?php

use App\Http\Controllers\AuthController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('home');
})->name('home');

Route::get('/tentang-kami', function () {
    return view('pages.about');
});

Route::get('/daftar', fn () => view('auth.auth', ['mode' => 'register']))->name('register');
Route::get('/masuk', fn () => view('auth.auth', ['mode' => 'login']))->name('login');
Route::post('/daftar', [AuthController::class, 'register'])->name('register.store');