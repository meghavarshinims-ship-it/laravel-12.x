<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\VoterController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\HomeController;

// Public welcome page
Route::get('/', function () {
    return view('welcome');
});

// Authentication routes (login, register, email verification enabled)
Auth::routes(['verify' => true]);

// User dashboard (after login)
Route::get('/home', [HomeController::class, 'index'])->name('home');

// Voter module routes (protected by auth + verified email)
Route::middleware(['auth', 'verified'])->group(function () {
    Route::resource('voters', VoterController::class);
});

// Voter reports (with Excel export) - only requires authentication
Route::middleware(['auth'])->group(function () {
    Route::get('/reports/voters', [ReportController::class, 'index'])->name('reports.voters');
    Route::get('/reports/voters/export', [ReportController::class, 'export'])->name('reports.voters.export');
});
