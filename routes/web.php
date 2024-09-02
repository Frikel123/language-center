<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\ProfesseurController;
use App\Http\Controllers\CoursController;
use App\Http\Controllers\GroupController;
use App\Http\Controllers\EtudiantController;

Route::get('/', [HomeController::class, 'home'])->name('home');

Route::post('/logout', [LoginController::class, 'logout'])->name('logout');
Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login']);

   

Route::middleware(['auth', 'admin'])->group(function () {
    Route::get('/dashboard', function () {
        return view('admin.dashboard');
    })->name('dashboard');
    Route::resource('professeurs', ProfesseurController::class);
    Route::resource('admins', AdminController::class);
    Route::resource('cours', CoursController::class);
    Route::resource('groups', GroupController::class);
    Route::resource('etudiants', EtudiantController::class);
});
