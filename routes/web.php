<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\CoursController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\ProfesseurController;
<<<<<<< HEAD
use App\Http\Controllers\CoursController;
use App\Http\Controllers\GroupController;
=======
>>>>>>> daschbord

Route::get('/', [HomeController::class, 'home'])->name('home');

Route::post('/logout', [LoginController::class, 'logout'])->name('logout');
Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login']);

   

Route::middleware(['auth', 'admin'])->group(function () {
<<<<<<< HEAD
    Route::get('/dashboard', function () {
        return view('admin.dashboard');
    })->name('dashboard');
=======
    Route::get('/dashboard',[DashboardController::class,'index'])->name('dashboard'); 
    
>>>>>>> daschbord
    Route::resource('professeurs', ProfesseurController::class);
    Route::resource('admin', AdminController::class);
});
