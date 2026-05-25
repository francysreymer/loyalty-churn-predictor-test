<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\RetentionOfferController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/dashboard');

Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard.index');
Route::post('/dashboard/members/{member}/retention-offer', [RetentionOfferController::class, 'store'])
    ->name('dashboard.retention-offer');
