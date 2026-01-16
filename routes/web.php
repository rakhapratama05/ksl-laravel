<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController; // <--- PENTING: Panggil Controller di sini

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Di sini kita mendaftarkan route untuk aplikasi.
| Route '/' adalah halaman utama website.
|
*/

// Ketika orang membuka halaman utama ('/'), panggil HomeController fungsi index
Route::get('/', [HomeController::class, 'index'])->name('home');