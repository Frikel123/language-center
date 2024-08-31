<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\ProfesseurController;
use App\Http\Controllers\CoursController;

Route::get('/', [HomeController::class, 'home'])->name('home');






Route::post('/logout', [LoginController::class, 'logout'])->name('logout');
Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login']);

<<<<<<< HEAD
   

Route::middleware(['auth', 'admin'])->group(function () {
=======

>>>>>>> c54f5921f01ca9d7d27a22902b18107d81ccd118
    Route::get('/dashboard', function () {
        return view('admin.dashboard');
    });
    Route::resource('professeurs', ProfesseurController::class);
<<<<<<< HEAD
    Route::resource('admin', AdminController::class);
});
=======
    Route::resource('cours', CoursController::class);


// Route::middleware(['auth', 'admin'])->group(function () {
//     Route::get('/dashboard', function () {
//         return view('admin.dashboard');
//     })->name('dashboard');
//     Route::resource('professeurs', ProfesseurController::class);
// });
>>>>>>> c54f5921f01ca9d7d27a22902b18107d81ccd118
