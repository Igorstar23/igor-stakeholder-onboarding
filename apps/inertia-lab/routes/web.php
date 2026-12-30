<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Training\StakeholderPageController;

Route::inertia('/', 'welcome')->name('home');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::inertia('dashboard', 'dashboard')->name('dashboard');
});

Route::middleware(['auth'])->group(function () {
    Route::get('/training/stakeholders', [StakeholderPageController::class, 'index'])
        ->name('training.stakeholders.index');

    Route::get('/training/stakeholders/{stakeholder}', [StakeholderPageController::class, 'show'])
        ->name('training.stakeholders.show');
});

require __DIR__.'/settings.php';
