<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ParticipantController;
use App\Http\Controllers\PrizeController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => redirect()->route('dashboard'));

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'login'])->name('login');
    Route::post('/login', [AuthController::class, 'authenticate'])
        ->middleware('throttle:10,1')
        ->name('login.authenticate');
});

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', DashboardController::class)->name('dashboard');
    Route::get('/participants/{participant}/comprobante', [ParticipantController::class, 'receipt'])
        ->name('participants.receipt');
    Route::resource('participants', ParticipantController::class)->except('show');
    Route::resource('prizes', PrizeController::class)->except('show');
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
});
