<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Training\InfoController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/health', function () {
    return response()->json([
        'status' => 'ok,'
    ]);
});


Route::get('/training/info', [InfoController::class, 'info']);