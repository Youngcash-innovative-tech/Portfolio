<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\FrontendController;
use App\Http\Controllers\AppointmentController;

// Show appointment form page
Route::get('/appointments', [FrontendController::class, 'storeAppointments'])
    ->name('appointments.index');

// Save appointment
Route::post('/appointments', [AppointmentController::class, 'store'])
    ->name('appointments.store');

Route::get('/', [FrontendController::class, 'home'])->name('home');
Route::get('/portfolio', [FrontendController::class, 'hero'])->name('hero');
Route::get('/contact', [FrontendController::class, 'contact'])->name('contact');

Route::view('dashboard', 'dashboard')
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

require __DIR__.'/settings.php';