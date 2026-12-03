<?php

use App\Http\Controllers\HomeController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Halaman publik
|--------------------------------------------------------------------------
|
| Beranda EncoreYou dapat diakses oleh guest maupun pengguna yang sudah
| login. Autentikasi hanya diterapkan pada route yang memang membutuhkan akun.
|
*/
Route::get('/', [HomeController::class, 'index'])->name('home');

// Pertahankan URL lama agar redirect /home dari fitur autentikasi tetap bekerja.
Route::get('/home', fn () => redirect()->route('home'))->name('home.legacy');

/*
|--------------------------------------------------------------------------
| Authentication Routes
|--------------------------------------------------------------------------
*/
Auth::routes();
