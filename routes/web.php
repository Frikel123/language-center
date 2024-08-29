<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\LoginController;

// Route to homepage (all users including guests)
Route::get('/', function () {
    return view('welcome');
})->middleware('guest');
Route::get('/dashh', function () {
    return view('auth.dash');
})->middleware('auth');




Route::get('login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('login', [LoginController::class, 'login']);
// Route::get('dash', function () {
//     return view('dashboard'); // Assurez-vous de créer cette vue
// })->middleware('auth');

