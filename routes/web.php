<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\BibliographyController;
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

Route::get(
    '/bibliografi',
    [BibliographyController::class, 'index']
) -> name('bibliography.index');