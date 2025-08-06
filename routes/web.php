<?php

use App\Http\Controllers\CorrespondenceLetterController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\FinancialTransactionController;
use App\Http\Controllers\ResidentController;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

Route::get('/health-check', function () {
    return response()->json([
        'status' => 'ok',
        'timestamp' => now()->toISOString(),
    ]);
})->name('health-check');

Route::get('/', function () {
    return Inertia::render('welcome');
})->name('home');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('dashboard', [DashboardController::class, 'index'])->name('dashboard');
    
    // Resident Management Routes
    Route::resource('residents', ResidentController::class);
    
    // Financial Management Routes
    Route::resource('financial', FinancialTransactionController::class);
    
    // Correspondence Management Routes
    Route::resource('correspondence', CorrespondenceLetterController::class);
});

require __DIR__.'/settings.php';
require __DIR__.'/auth.php';
