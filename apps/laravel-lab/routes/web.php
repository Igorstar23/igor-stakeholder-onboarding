<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Training\InfoController;
use App\Http\Controllers\Training\OrganizationStakeholderController;
use App\Http\Controllers\Training\StakeholderController;
use App\Http\Controllers\Training\StakeholderCrudController;
use App\Http\Controllers\Training\StakeholderQueryController;

Route::pattern('stakeholder', '[0-9]+');

Route::get('/', function () {
    return view('welcome');
});

Route::get('/health', function () {
    return response()->json([
        'status' => 'ok'
    ]);
});

Route::get('/training/info', [InfoController::class, 'info']);

Route::get('/training/stakeholders', [StakeholderController::class, 'index'])
    ->name('training.stakeholders.index');
Route::get('/training/stakeholders/{stakeholder}', [StakeholderController::class, 'show'])
    ->whereNumber('stakeholder')
    ->name('training.stakeholders.show');

Route::post('/training/stakeholders/validate', [StakeholderController::class, 'validateStore'])
    ->name('training.stakeholders.validate.store');
Route::put('/training/stakeholders/{stakeholder}/validate', [StakeholderController::class, 'validateUpdate'])  
    ->name('training.stakeholders.validate.update');

Route::get('/training/stakeholders/query', [StakeholderQueryController::class, 'query'])
    ->name('training.stakeholders.query');

Route::middleware('auth')->group(function() {
    Route::post('/training/organizations/{organization}/stakeholders', [OrganizationStakeholderController::class, 'store'])
        ->name('training.organizations.stakeholders.store');
    Route::get('/training/organizations/stakeholders', [OrganizationStakeholderController::class, 'index'])
        ->name('training.organizations.stakeholders.index');
});

Route::middleware('auth')->group(function() {
    Route::apiResource('/training/stakeholders', StakeholderCrudController::class);
});