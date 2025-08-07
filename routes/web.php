<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\EventController;
use Illuminate\Support\Facades\Auth;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Pengaturan routing untuk aplikasi Event Planner:
| - Halaman utama redirect ke halaman login.
| - Setelah login, user diarahkan ke halaman /events (Dashboard).
| - Semua fitur Event hanya bisa diakses setelah login (auth middleware).
|
*/

// Halaman utama langsung redirect ke halaman login
Route::get('/', function () {
    return redirect('/login');
});

// Autentikasi menggunakan Auth bawaan Laravel
Auth::routes();

// Setelah login, redirect ke halaman /events
Route::get('/home', function () {
    return redirect()->route('events.index');
})->middleware('auth');

// Group route yang hanya bisa diakses setelah login
Route::middleware(['auth'])->group(function () {
    Route::resource('events', EventController::class);
});
