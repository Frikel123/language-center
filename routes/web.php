<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\ProfesseurController;

Route::get('/', function () {
    return view('welcome');
});






Route::post('/logout', [LoginController::class, 'logout'])->name('logout');
Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login']);

    Route::get('/dashboard', function () {
        return view('admin.dashboard');
});

Route::resource('professeurs', ProfesseurController::class);



// Route::middleware(['auth', 'admin'])->group(function () {
//     Route::get('/dashboard', function () {
//         return view('admin.dashboard');
//     })->name('dashboard');
// });