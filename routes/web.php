
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AplikasiController;

// Halaman utama untuk pengunjung
Route::get('/', function () {
    return view('public.index');
})->name('home');

// Login dan logout admin
Route::get('/admin/login', [AuthController::class, 'showLogin'])
    ->name('login');

Route::post('/admin/login', [AuthController::class, 'login'])
    ->name('login.process');

Route::post('/admin/logout', [AuthController::class, 'logout'])
    ->name('logout');

// Halaman CRUD hanya bisa diakses setelah login
Route::middleware('auth')->group(function () {
    Route::resource('aplikasi', AplikasiController::class);
});
