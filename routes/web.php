<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\CoursController;
use App\Http\Controllers\GroupController;
use App\Http\Controllers\MessageController;
use App\Http\Controllers\EtudiantController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\NewsLetterController;
use App\Http\Controllers\PDFController;
use App\Http\Controllers\ProfesseurController;
use App\Http\Controllers\SearchController;

Route::get('/', [HomeController::class, 'home'])->name('home');

Route::post('/logout', [LoginController::class, 'logout'])->name('logout');
Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login']);

Route::middleware(['auth', 'admin'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::resource('professeurs', ProfesseurController::class);
    Route::get('/professeurs/groups/{group}/etudiants', [ProfesseurController::class, 'listEtudiants']);
    Route::get('/professeurs/groups/{group}/etudiants/pdf', [PDFController::class, 'generateEtudiantsPDF']);
    Route::post('/professeurs/groups/etudiants/mail', [ProfesseurController::class, 'sendMailToEtudiants']);

    Route::resource('admins', AdminController::class);
    Route::resource('cours', CoursController::class);
    Route::resource('groups', GroupController::class);
    Route::resource('etudiants', EtudiantController::class);
    Route::post('/search', SearchController::class);
});

Route::post('/contact', [MessageController::class, 'store'])->name('contact.store');
Route::resource('/admin/Messages', MessageController::class);
Route::post('/admin/messages/replay', [MessageController::class, 'sendReplay']);
Route::post('/admin/messages/message/replay', [MessageController::class, 'sendReplayToSpecificContact']);
Route::get('/messages/markAsRead/{id}', [MessageController::class, 'markAsRead'])->name('messages.markAsRead');



// newsLetter
Route::get('/newsLetters', [NewsLetterController::class, 'index'])->name('newsLetter.index');
Route::post('/newsLetters', [NewsLetterController::class, 'sendEmailsToNewsLetter']);
Route::delete('/newsLetters', [NewsLetterController::class, 'destroy'])->name('newsLetter.destroy');
