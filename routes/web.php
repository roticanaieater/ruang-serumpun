<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\BibliographyController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('home');
})->name('home');

// navbar redirect
Route::get('/sejarah', function () {
    return view('pages.history');
});

Route::get('/budaya', function () {
    return view('pages.culture');
});

Route::get('/bahasa', function () {
    return view('pages.linguistics');
});

Route::get('/peta', function () {
    return view('pages.mapping');
});

Route::get('/bangsapedia', function () {
    return view('pages.bangsapedia');
});

Route::get('/tokoh', function () {
    return view('pages.tokoh');
});

Route::get('/about', function () {
    return view('pages.about');
});

Route::get(
    '/bibliografi',
    [BibliographyController::class, 'index']
) -> name('bibliography.index');

Route::get('/daftar', fn () => view('auth.auth', ['mode' => 'register']))->name('register');
Route::get('/masuk', fn () => view('auth.auth', ['mode' => 'login']))->name('login');
Route::post('/daftar', [AuthController::class, 'register'])->name('register.store');